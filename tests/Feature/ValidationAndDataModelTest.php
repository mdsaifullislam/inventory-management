<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Employee;
use App\Models\ItemType;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ValidationAndDataModelTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Warehouse $warehouse;
    private Category $category;
    private ItemType $itemType;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->warehouse = Warehouse::create([
            'code' => 'WH-001',
            'name' => 'Main Warehouse',
            'location' => 'Head Office',
        ]);
        $this->category = Category::create(['name' => 'Hardware', 'prefix' => 'HW']);
        $this->itemType = ItemType::create(['name' => 'Laptop', 'prefix' => 'LT']);
    }

    private function productPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Laptop Pro',
            'brand' => 'Contoso',
            'model' => 'Pro 14',
            'warehouse_id' => $this->warehouse->id,
            'category_id' => $this->category->id,
            'item_type_id' => $this->itemType->id,
            'status' => 'Available',
            'purchase_price' => 1299.99,
        ], $overrides);
    }

    public function test_negative_purchase_price_is_rejected(): void
    {
        $this->actingAs($this->admin)
            ->post(route('products.store'), $this->productPayload(['purchase_price' => -1]))
            ->assertSessionHasErrors('purchase_price');

        $this->assertDatabaseCount('products', 0);
    }

    public function test_oversized_price_and_unbounded_text_are_rejected(): void
    {
        $this->actingAs($this->admin)
            ->post(route('products.store'), $this->productPayload([
                // decimal(10,2) cannot hold this; validation must catch it.
                'purchase_price' => 100000000,
                'description' => str_repeat('a', 5001),
                'safety_stock' => -1,
                'quantity' => 0,
            ]))
            ->assertSessionHasErrors(['purchase_price', 'description', 'safety_stock', 'quantity']);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_zero_purchase_price_is_allowed(): void
    {
        $this->actingAs($this->admin)
            ->post(route('products.store'), $this->productPayload(['purchase_price' => 0]))
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', ['name' => 'Laptop Pro', 'purchase_price' => 0]);
    }

    public function test_requesting_more_than_one_non_consumable_is_rejected(): void
    {
        $employeeUser = User::factory()->create(['role' => 'employee']);
        $product = Product::create($this->productPayload([
            'product_code' => 'LT0001',
            'created_by' => $this->admin->id,
            'is_consumable' => false,
            'quantity' => 1,
        ]));

        $this->actingAs($employeeUser)
            ->post(route('products.request', $product), [
                'requested_quantity' => 5,
                'notes' => str_repeat('a', 1001),
            ])
            ->assertSessionHasErrors(['requested_quantity', 'notes']);

        $this->assertDatabaseCount('product_requests', 0);
    }

    public function test_employee_creation_links_user_by_foreign_key(): void
    {
        $this->actingAs($this->admin)
            ->post(route('employees.store'), [
                'name' => 'Jane Smith',
                'department' => 'HR',
                'designation' => 'Recruiter',
                'email' => 'jane.smith@example.com',
                'password' => 'password',
                'password_confirmation' => 'password',
            ])
            ->assertRedirect(route('employees.index'));

        $employee = Employee::where('email', 'jane.smith@example.com')->firstOrFail();
        $this->assertNotNull($employee->user_id);
        $this->assertSame('jane.smith@example.com', $employee->user->email);
        $this->assertSame($employee->id, $employee->user->employee->id);

        // Renaming the account email does not break the link.
        $employee->user->update(['email' => 'jane.renamed@example.com']);
        $this->assertSame($employee->id, $employee->user->fresh()->employee->id);
    }

    public function test_deleting_unlinked_employee_with_same_email_account_is_blocked_until_relinked(): void
    {
        // The same-email account may be this employee's login that the
        // backfill missed; deleting only the profile would leave a live
        // login behind, so deletion blocks until relinked (or the
        // employee email is changed if the account is unrelated).
        $account = User::factory()->create(['email' => 'shared@example.com', 'role' => 'employee']);
        $employee = Employee::create([
            'employee_id' => 'EMP-900',
            'name' => 'Unlinked Person',
            'department' => 'IT',
            'designation' => 'Support',
            'email' => 'shared@example.com',
        ]);

        $this->actingAs($this->admin)
            ->delete(route('employees.destroy', $employee))
            ->assertRedirect(route('employees.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('employees', ['id' => $employee->id]);
        $this->assertDatabaseHas('users', ['id' => $account->id]);

        // After relinking, deleting removes the login too.
        $this->actingAs($this->admin)
            ->post(route('employees.relink', $employee))
            ->assertRedirect(route('employees.edit', $employee));
        $this->assertSame($account->id, $employee->fresh()->user_id);

        $this->actingAs($this->admin)
            ->delete(route('employees.destroy', $employee))
            ->assertRedirect(route('employees.index'));

        $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
        $this->assertDatabaseMissing('users', ['id' => $account->id]);
    }

    public function test_case_variant_email_employee_can_be_edited_and_relinked(): void
    {
        $account = User::factory()->create(['email' => 'jane@example.com', 'role' => 'employee']);
        $employee = Employee::create([
            'employee_id' => 'EMP-901',
            'name' => 'Jane Case',
            'department' => 'IT',
            'designation' => 'Support',
            'email' => 'Jane@Example.com',
        ]);

        // Keeping the current email must not deadlock against their own
        // unlinked account.
        $this->actingAs($this->admin)
            ->put(route('employees.update', $employee), [
                'employee_id' => 'EMP-901',
                'name' => 'Jane Case Renamed',
                'department' => 'IT',
                'designation' => 'Support',
                'email' => 'Jane@Example.com',
            ])
            ->assertRedirect(route('employees.index'))
            ->assertSessionHasNoErrors();

        // Relink matches case-insensitively.
        $this->actingAs($this->admin)
            ->post(route('employees.relink', $employee))
            ->assertSessionHas('success');
        $this->assertSame($account->id, $employee->fresh()->user_id);
    }

    public function test_profile_update_not_deadlocked_by_unlinked_employee_record(): void
    {
        $account = User::factory()->create(['email' => 'own@example.com', 'role' => 'employee']);
        Employee::create([
            'employee_id' => 'EMP-902',
            'name' => 'Own Record',
            'department' => 'IT',
            'designation' => 'Support',
            'email' => 'own@example.com',
        ]);

        $this->actingAs($account)
            ->patch(route('profile.update'), [
                'name' => 'Own Record Renamed',
                'email' => 'own@example.com',
            ])
            ->assertSessionHasNoErrors();
    }

    public function test_deleting_employee_linked_to_admin_keeps_admin_login(): void
    {
        $otherAdmin = User::factory()->create(['email' => 'boss@example.com', 'role' => 'admin']);
        $employee = Employee::create([
            'employee_id' => 'EMP-903',
            'name' => 'Boss Person',
            'department' => 'IT',
            'designation' => 'Manager',
            'email' => 'boss@example.com',
            'user_id' => $otherAdmin->id,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('employees.destroy', $employee))
            ->assertRedirect(route('employees.index'));

        $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
        $this->assertDatabaseHas('users', ['id' => $otherAdmin->id]);
    }

    public function test_deleting_employee_reassigns_created_products_instead_of_500(): void
    {
        $account = User::factory()->create(['email' => 'creator@example.com', 'role' => 'employee']);
        $employee = Employee::create([
            'employee_id' => 'EMP-904',
            'name' => 'Creator Person',
            'department' => 'IT',
            'designation' => 'Support',
            'email' => 'creator@example.com',
            'user_id' => $account->id,
        ]);
        $product = Product::create($this->productPayload([
            'product_code' => 'LT0009',
            'created_by' => $account->id,
        ]));

        $this->actingAs($this->admin)
            ->delete(route('employees.destroy', $employee))
            ->assertRedirect(route('employees.index'));

        $this->assertDatabaseMissing('users', ['id' => $account->id]);
        $this->assertSame($this->admin->id, $product->fresh()->created_by);
    }

    public function test_product_form_uses_category_kind_not_name(): void
    {
        $renamed = Category::create(['name' => 'Subscriptions', 'prefix' => 'SUB', 'kind' => 'license']);
        $misleading = Category::create(['name' => 'License Accessories', 'prefix' => 'LAC', 'kind' => 'accessory']);

        $this->actingAs($this->admin)
            ->get(route('products.create'))
            ->assertOk()
            ->assertSee('value="' . $renamed->id . '" data-kind="license"', false)
            ->assertSee('value="' . $misleading->id . '" data-kind="accessory"', false);
    }

    public function test_custom_fields_accept_numeric_values(): void
    {
        $this->actingAs($this->admin)
            ->post(route('products.store'), $this->productPayload([
                'custom_fields' => ['seats' => 5],
            ]))
            ->assertRedirect(route('products.index'))
            ->assertSessionHasNoErrors();
    }

    public function test_category_kind_is_derived_once_and_survives_rename(): void
    {
        $licenses = Category::create(['name' => 'Software Licenses', 'prefix' => 'LIC']);
        $this->assertSame('license', $licenses->kind);
        $this->assertTrue($licenses->isLicense());

        $licenses->update(['name' => 'Subscriptions']);
        $this->assertSame('license', $licenses->fresh()->kind);
        $this->assertTrue($licenses->fresh()->isLicense());

        // An explicit kind wins over the name.
        $renamed = Category::create(['name' => 'License Accessories', 'prefix' => 'LAC', 'kind' => 'accessory']);
        $this->assertSame('accessory', $renamed->kind);
        $this->assertFalse($renamed->isLicense());
    }

    public function test_csv_export_neutralises_formula_leading_names(): void
    {
        Product::create($this->productPayload([
            'product_code' => 'LT0002',
            'name' => '=2+2',
            'created_by' => $this->admin->id,
        ]));

        $response = $this->actingAs($this->admin)->get(route('reports.export'));
        $response->assertOk();

        $csv = $response->streamedContent();
        $this->assertStringContainsString("'=2+2", $csv);
        $this->assertStringNotContainsString(',=2+2', $csv);

        // Leading-space formulas are neutralised too (some spreadsheet
        // apps trim, then evaluate).
        Product::create($this->productPayload([
            'product_code' => 'LT0003',
            'name' => ' =2+2',
            'created_by' => $this->admin->id,
        ]));
        $csv = $this->actingAs($this->admin)->get(route('reports.export'))->streamedContent();
        $this->assertStringContainsString("' =2+2", $csv);
    }
}
