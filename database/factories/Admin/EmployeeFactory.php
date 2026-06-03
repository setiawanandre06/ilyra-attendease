<?php

namespace Database\Factories\Admin;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'department_id' => 1,
            'role' => 'employee',
        ];
    }

    public function admin()
    {
        return $this->state([
            'role' => 'admin',
        ]);
    }

    public function manager()
    {
        return $this->state([
            'role' => 'manager',
        ]);
    }

    public function employee()
    {
        return $this->state([
            'role' => 'employee',
        ]);
    }
}
