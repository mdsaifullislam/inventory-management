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
     *
     * The backfills deliberately sit OUTSIDE the column-creation guards
     * and only fill rows that are still unset, so re-running after a
     * partial failure (DDL implicit-commits on MySQL, so a crash between
     * column creation and backfill is real) completes the job instead of
     * recording success with employees unlinked / kinds underived.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('employees', 'user_id')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->unique()
                    ->constrained()->nullOnDelete();
            });
        } else {
            // Column pre-created (partial run / manual DDL): make sure the
            // unique index and FK actually exist, or the link is unenforced.
            $hasUnique = collect(Schema::getIndexes('employees'))->contains(
                fn ($index) => ($index['unique'] ?? false) && ($index['columns'] ?? []) === ['user_id']
            );
            if (! $hasUnique) {
                Schema::table('employees', function (Blueprint $table) {
                    $table->unique('user_id');
                });
            }

            // SQLite cannot add an FK to an existing table; on MySQL this
            // restores the constraint. (Fresh installs take the branch
            // above and always get the FK.)
            $hasForeign = collect(Schema::getForeignKeys('employees'))->contains(
                fn ($fk) => ($fk['columns'] ?? []) === ['user_id']
            );
            if (! $hasForeign && DB::connection()->getDriverName() !== 'sqlite') {
                Schema::table('employees', function (Blueprint $table) {
                    $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
                });
            }
        }

        // Backfill using the old email link, case-insensitively (SQLite
        // '=' is case-sensitive, so 'Jane@x' vs 'jane@x' used to be
        // missed). Only unlinked employees are touched; if two employees
        // match the same user, the first wins and the rest stay unlinked
        // (unique index) rather than failing the migration -- the admin
        // relink action on the employee edit page resolves those.
        $linkedUserIds = DB::table('employees')
            ->whereNotNull('user_id')
            ->pluck('user_id')
            ->flip()
            ->all();

        DB::table('employees')->whereNull('user_id')->orderBy('id')->each(function ($employee) use (&$linkedUserIds) {
            $userId = DB::table('users')
                ->whereRaw('LOWER(email) = ?', [strtolower((string) $employee->email)])
                ->orderBy('id')
                ->value('id');

            if ($userId && ! isset($linkedUserIds[$userId])) {
                DB::table('employees')->where('id', $employee->id)->update(['user_id' => $userId]);
                $linkedUserIds[$userId] = true;
            }
        });

        if (! Schema::hasColumn('categories', 'kind')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->string('kind')->default('asset')->after('prefix');
            });
        }

        // Preserve current behaviour: derive each existing category's kind
        // from its name once; after this, renames change nothing. Rows
        // still at the 'asset' default whose name implies another kind
        // are (re)derived so a partial first run recovers; a category
        // deliberately set to 'asset' despite a license-y name would be
        // flipped only if this migration is manually re-run.
        DB::table('categories')->orderBy('id')->each(function ($category) {
            $derived = Category::kindForName((string) $category->name);
            if (empty($category->kind) || ($category->kind === 'asset' && $derived !== 'asset')) {
                DB::table('categories')->where('id', $category->id)
                    ->update(['kind' => $derived]);
            }
        });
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
