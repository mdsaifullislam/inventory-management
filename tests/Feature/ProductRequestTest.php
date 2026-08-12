<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Product;
use App\Models\ProductRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_request_unlisted_product(): void
    {
        $employeeUser = User::factory()->create(['role' => 'employee']);
        $employee = Employee::create([
            'employee_id' => 'EMP-001',
            'name' => $employeeUser->name,
            'email' => $employeeUser->email,
            'department' => 'Engineering',
        ]);

        $response = $this->actingAs($employeeUser)
            ->post(route('products.request-custom'), [
                'requested_product_name' => 'Blue Pen',
                'requested_product_description' => 'Ballpoint blue pen, pack of 5',
                'requested_quantity' => 2,
                'notes' => 'Need this for client meetings',
            ]);

        $response->assertRedirect(route('products.my-requests'));
        $this->assertDatabaseHas('product_requests', [
            'user_id' => $employeeUser->id,
            'product_id' => null,
            'requested_product_name' => 'Blue Pen',
            'requested_product_description' => 'Ballpoint blue pen, pack of 5',
            'requested_quantity' => 2,
            'notes' => 'Need this for client meetings',
            'status' => 'Pending',
        ]);
    }

    public function test_admin_can_approve_unlisted_product_request(): void
    {
        $adminUser = User::factory()->create(['role' => 'admin']);
        $employeeUser = User::factory()->create(['role' => 'employee']);
        
        $request = ProductRequest::create([
            'product_id' => null,
            'user_id' => $employeeUser->id,
            'status' => 'Pending',
            'requested_product_name' => 'Blue Pen',
            'requested_product_description' => 'Ballpoint blue pen, pack of 5',
            'requested_quantity' => 2,
            'notes' => 'Need this for client meetings',
        ]);

        $response = $this->actingAs($adminUser)
            ->patch(route('requests.approve', $request), [
                'notes' => 'Approved, items will be ordered.',
            ]);

        $response->assertRedirect(route('requests.index'));
        $this->assertDatabaseHas('product_requests', [
            'id' => $request->id,
            'status' => 'Approved',
            'notes' => 'Approved, items will be ordered.',
        ]);
    }

    public function test_admin_can_reject_unlisted_product_request(): void
    {
        $adminUser = User::factory()->create(['role' => 'admin']);
        $employeeUser = User::factory()->create(['role' => 'employee']);
        
        $request = ProductRequest::create([
            'product_id' => null,
            'user_id' => $employeeUser->id,
            'status' => 'Pending',
            'requested_product_name' => 'Blue Pen',
            'requested_product_description' => 'Ballpoint blue pen, pack of 5',
            'requested_quantity' => 2,
            'notes' => 'Need this for client meetings',
        ]);

        $response = $this->actingAs($adminUser)
            ->patch(route('requests.reject', $request), [
                'notes' => 'We currently have enough pens in stock.',
            ]);

        $response->assertRedirect(route('requests.index'));
        $this->assertDatabaseHas('product_requests', [
            'id' => $request->id,
            'status' => 'Rejected',
            'notes' => 'We currently have enough pens in stock.',
        ]);
    }
}
