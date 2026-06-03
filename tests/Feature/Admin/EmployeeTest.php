<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Department;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class EmployeeTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // setup roles
        $this->artisan('db:seed', ['--class' => 'Database\Seeders\UserSeeder']);

        // login as admin
        $this->admin = User::where('email', 'admin@attendease.com')->first();
        $this->actingAs($this->admin);
    }

    public function test_admin_can_view_employees(): void
    {
        $response = $this->get(route('admin.employees.index'));
        $response->assertStatus(200);
        $response->assertViewIs('admin.employees.index');
    }

    public function test_employee_cannot_access_employees(): void
    {
        $employee = User::where('email', 'karyawan@attendease.com')->first();
        $this->actingAs($employee);

        $response = $this->get(route('admin.employees.index'));
        $response->assertStatus(403);
    }

    public function test_admin_can_create_employees(): void
    {
        $department = Department::create(['name' => 'Test Department']);

        $data = [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'department_id' => $department->id,
            'role' => 'employee',
        ];
        
        $response = $this->post(route('admin.employees.store'), $data);

        $response->assertRedirect(route('admin.employees.index'));
        $this->assertDatabaseHas('users', ['name' => $data['name']]);
    }

    public function test_admin_cannot_create_employees_with_existing_email(): void
    {
        // Arrange data
        $department = Department::create(['name' => 'Test Department']);
        $existingEmployee = User::factory()->create([
            'department_id' => $department->id,
        ]);

        $response = $this->post(route('admin.employees.store'), [
            'name' => $existingEmployee->name,
            'email' => $existingEmployee->email,
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'department_id' => $department->id,
            'role' => 'employee',
        ]);

        // $response->assertRedirect(route('admin.employees.index'));
        $response->assertSessionHasErrors('email');
    }

    public function test_admin_cannot_create_employees_with_invalid_role(): void
    {
        $department = Department::create(['name' => 'Test Department']);

        $response = $this->post(route('admin.employees.store'), [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'department_id' => $department->id,
            'role' => 'random_role',
        ]);

        $response->assertSessionHasErrors('role');
    }

    public function test_admin_cannot_create_employees_without_name(): void
    {
        $department = Department::create(['name' => 'Test Department']);

        $response = $this->post(route('admin.employees.store'), [
            'email' => $this->faker->unique()->safeEmail(),
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'department_id' => $department->id,
            'role' => 'employee',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_admin_cannot_create_employees_without_email(): void
    {
        $department = Department::create(['name' => 'Test Department']);

        $response = $this->post(route('admin.employees.store'), [
            'name' => $this->faker->name(),
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'department_id' => $department->id,
            'role' => 'employee',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_admin_cannot_create_employees_without_password(): void
    {
        $department = Department::create(['name' => 'Test Department']);

        $response = $this->post(route('admin.employees.store'), [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'department_id' => $department->id,
            'role' => 'employee',
        ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_admin_cannot_create_employees_without_department(): void
    {
        $response = $this->post(route('admin.employees.store'), [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'employee',
        ]);

        $response->assertSessionHasErrors('department_id');
    }

    public function test_admin_can_update_employees(): void
    {
        // Arrange
        $department = Department::create(['name' => 'Test Department']);
        $employee = User::factory()->create(['department_id' => $department->id]);
        
        // Data update
        $data = [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'department_id' => $department->id,
            'role' => 'employee',
        ];

        // Act
        $response = $this->put(route('admin.employees.update', $employee->id), $data);

        // Assert
        $response->assertRedirect(route('admin.employees.index'));
        $this->assertDatabaseHas('users', ['name' => $data['name']]);
    }

    public function test_admin_cannot_update_employees_with_existing_email(): void
    {
        // Arrange
        $department = Department::create(['name' => 'Test Department']);
        $employee = User::factory()->create(['department_id' => $department->id]);
        $otherEmployee = User::factory()->create(['department_id' => $department->id]);
        
        // Data update
        $data = [
            'name' => $this->faker->name(),
            'email' => $otherEmployee->email,
            'department_id' => $department->id,
            'role' => 'employee',
        ];

        // Act
        $response = $this->put(route('admin.employees.update', $employee->id), $data);

        // Assert
        $response->assertSessionHasErrors('email');
    }

    public function test_admin_cannot_update_employees_with_invalid_role(): void
    {
        // Arrange
        $department = Department::create(['name' => 'Test Department']);
        $employee = User::factory()->create(['department_id' => $department->id]);
        
        // Data update
        $data = [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'department_id' => $department->id,
            'role' => 'invalid_role',
        ];

        // Act
        $response = $this->put(route('admin.employees.update', $employee->id), $data);

        // Assert
        $response->assertSessionHasErrors('role');
    }

    public function test_admin_cannot_update_employees_without_name(): void
    {
        // Arrange
        $department = Department::create(['name' => 'Test Department']);
        $employee = User::factory()->create(['department_id' => $department->id]);
        
        // Data update
        $data = [
            'email' => $this->faker->unique()->safeEmail(),
            'department_id' => $department->id,
            'role' => 'employee',
        ];

        // Act
        $response = $this->put(route('admin.employees.update', $employee->id), $data);

        // Assert
        $response->assertSessionHasErrors('name');
    }

    public function test_admin_cannot_update_employees_without_email(): void
    {
        // Arrange
        $department = Department::create(['name' => 'Test Department']);
        $employee = User::factory()->create(['department_id' => $department->id]);
        
        // Data update
        $data = [
            'name' => $this->faker->name(),
            'department_id' => $department->id,
            'role' => 'employee',
        ];

        // Act
        $response = $this->put(route('admin.employees.update', $employee->id), $data);

        // Assert
        $response->assertSessionHasErrors('email');
    }

    public function test_admin_cannot_update_employees_without_department(): void
    {
        // Arrange
        $department = Department::create(['name' => 'Test Department']);
        $employee = User::factory()->create(['department_id' => $department->id]);
        
        // Data update
        $data = [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'role' => 'employee',
        ];

        // Act
        $response = $this->put(route('admin.employees.update', $employee->id), $data);

        // Assert
        $response->assertSessionHasErrors('department_id');
    }

    public function test_admin_can_view_edit_employee_form(): void
    {
        // Arrange
        $department = Department::create(['name' => 'Test Department']);
        $employee = User::factory()->create(['department_id' => $department->id]);

        // Act
        $response = $this->get(route('admin.employees.edit', $employee->id));

        // Assert
        $response->assertStatus(200);
        $response->assertViewIs('admin.employees.edit');
    }

    public function test_admin_can_update_employee_manager(): void
    {
        // Arrange
        $department = Department::create(['name' => 'Test Department']);
        $employee = User::factory()->create(['department_id' => $department->id]);
        
        // Data update
        $data = [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'department_id' => $department->id,
            'role' => 'employee',
        ];

        // Act
        $response = $this->put(route('admin.employees.update', $employee->id), $data);

        // Assert
        $response->assertRedirect(route('admin.employees.index'));
        $this->assertDatabaseHas('users', ['name' => $data['name']]);
    }

    public function test_admin_can_update_employee_role(): void
    {
        // Arrange
        $department = Department::create(['name' => 'Test Department']);
        $employee = User::factory()->create(['department_id' => $department->id]);
        
        // Data update
        $data = [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'department_id' => $department->id,
            'role' => 'hr',
        ];

        // Act
        $response = $this->put(route('admin.employees.update', $employee->id), $data);

        // Assert
        $response->assertRedirect(route('admin.employees.index'));
        $this->assertDatabaseHas('users', ['name' => $data['name']]);
    }

    public function test_admin_can_delete_employee(): void
    {
        // Arrange
        $department = Department::create(['name' => 'Test Department']);
        $employee = User::factory()->create(['department_id' => $department->id]);

        // Act
        $response = $this->delete(route('admin.employees.destroy', $employee->id));

        // Assert
        $response->assertRedirect(route('admin.employees.index'));
        $this->assertDatabaseMissing('users', ['id' => $employee->id]);
    }

    public function test_admin_cannot_delete_non_existent_employee(): void
    {
        // Act
        $response = $this->delete(route('admin.employees.destroy', 0));

        // Assert
        $response->assertStatus(404);
    }
}
