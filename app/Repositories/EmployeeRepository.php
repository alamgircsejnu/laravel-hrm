<?php

namespace App\Repositories;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Skill;

class EmployeeRepository
{
    public function departments()
    {
        return Department::orderBy('name')->get();
    }
    public function skills()
    {
        return Skill::orderBy('name')->get();
    }
    public function list($request) {
        return Employee::with(['department', 'skills'])
            ->when($request->department_id, function ($query) use ($request) {
                $query->where('department_id', $request->department_id);
            })
            ->latest()
            ->get();
    }

    public function store($request)
    {
        $employee = Employee::create($request->validated());
        $employee->skills()->sync($request->skills);
    }

    public function update($request, $employee)
    {
        $employee->update($request->validated());
        $employee->skills()->sync($request->skills ?? []);
    }

    public function delete($employee)
    {
        $employee->skills()->detach();

        $employee->delete();
    }

    public function checkEmail($request)
    {
        $email = $request->email;
        $employeeId = $request->employee_id; // for edit

        return Employee::where('email', $email)
            ->when($employeeId, function ($query) use ($employeeId) {
                $query->where('id', '!=', $employeeId);
            })
            ->exists();
    }
}
