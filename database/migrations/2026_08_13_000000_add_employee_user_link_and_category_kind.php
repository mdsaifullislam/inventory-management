<?php

use App\Models\Category;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('employees', 'user_id')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->unique()
                    ->constrained()->nullOnDelete();
            });

            // One-time backfill using the old email link. If two employees
            // somehow match the same user, the first wins and the rest stay
            // unlinked (unique index) rather than failing the migration.
            $linkedUserIds = [];
            DB::table('employees')->orderBy('id')->each(function ($employee) use (&$linkedUserIds) {
                $userId = DB::table('users')->where('email', $employee->email)->value('id');

                if ($userId && ! isset($linkedUserIds[$userId])) {
                    DB::table('employees')->where('id', $employee->id)->update(['user_id' => $userId]);
                    $linkedUserIds[$userId] = true;
                }
            });
        }

        if (! Schema::hasColumn('categories', 'kind')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->string('kind')->default('asset')->after('prefix');
            });

            // Preserve current behaviour: derive each existing category's
            // kind from its name once; after this, renames change nothing.
            DB::table('categories')->orderBy('id')->each(function ($category) {
                DB::table('categories')->where('id', $category->id)
                    ->update(['kind' => Category::kindForName((string) $category->name)]);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('employees', 'user_id')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->dropConstrainedForeignId('user_id');
            });
        }

        if (Schema::hasColumn('categories', 'kind')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->dropColumn('kind');
            });
        }
    }
};
