<?php

namespace Database\Seeders;

use App\Models\V1\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            ['name' => 'Information Technology', 'code' => 'IT', 'cost_center' => 'CC-1001'],
            ['name' => 'Network Operations', 'code' => 'NETOPS', 'parent_department_code' => 'IT', 'cost_center' => 'CC-1002'],
            ['name' => 'Software Development', 'code' => 'DEV', 'parent_department_code' => 'IT', 'cost_center' => 'CC-1003'],
            ['name' => 'Facilities Management', 'code' => 'FAC', 'cost_center' => 'CC-2001'],
            ['name' => 'Procurement', 'code' => 'PROC', 'cost_center' => 'CC-3001'],
            ['name' => 'Finance', 'code' => 'FIN', 'cost_center' => 'CC-4001'],
            ['name' => 'Human Resources', 'code' => 'HR', 'cost_center' => 'CC-5001'],
        ];

        foreach ($departments as $dept) {
            $parent = null;
            if (isset($dept['parent_department_code'])) {
                $parent = Department::where('code', $dept['parent_department_code'])->first();
                unset($dept['parent_department_code']);
            }
            Department::create(array_merge($dept, ['parent_department_id' => $parent?->id]));
        }
    }
}
