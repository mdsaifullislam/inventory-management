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

    public function test_deleting_employee_does_not_delete_unrelated_account_with_same_email(): void
    {
        $unrelated = User::factory()->create(['email' => 'shared@example.com']);
        $employee = Employee::create([
            'employee_id' => 'EMP-900',
            'name' => 'Unlinked Person',
            'department' => 'IT',
            'designation' => 'Support',
            'email' => 'shared@example.com',
        ]);

        $this->actingAs($this->admin)
            ->delete(route('employees.destroy', $employee))
            ->assertRedirect(route('employees.index'));

        $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
        $this->assertDatabaseHas('users', ['id' => $unrelated->id]);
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
    }
}
