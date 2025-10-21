<?php

use App\Models\User;
use App\Models\Role;
use App\Models\Division;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        $roleIds = Role::pluck('RoleID')->toArray();
        $divisionIds = Division::pluck('DivisionID')->toArray();

        return [
            'FirstName' => $this->faker->firstName(), // [cite: 45]
            'LastName' => $this->faker->lastName(), // [cite: 45]
            'EmployeeID' => $this->faker->unique()->numerify('TESDA-####'), // [cite: 45]
            'email' => $this->faker->unique()->safeEmail(),
            'DivisionID' => $this->faker->randomElement($divisionIds), // [cite: 45]
            'RoleID' => $this->faker->randomElement($roleIds), // [cite: 45]
        ];
    }
}
