<?php

namespace App\Http\Controllers;

use App\Http\Requests\Employee\EmployeeStoreRequest;
use App\Http\Requests\Employee\EmployeeUpdateRequest;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Skill;
use App\Repositories\EmployeeRepository;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function __construct(protected EmployeeRepository $employeeRepository)
    {

    }
    public function index(Request $request)
    {
        $departments = $this->employeeRepository->departments();

        $employees = $this->employeeRepository->list($request);

        // For AJAX Request
        if ($request->ajax()) {
            return view('employees.partials.table', compact('employees'));
        }

        // For Normal request
        return view('employees.index', compact('employees', 'departments'));
    }

    public function create()
    {
        $departments = $this->employeeRepository->departments();
        $skills = $this->employeeRepository->skills();

        return view('employees.create', compact('departments', 'skills'));
    }

    public function store(EmployeeStoreRequest $request)
    {
        $this->employeeRepository->store($request);

        return redirect()->route('employees.index');
    }

    public function show(Employee $employee)
    {
        $employee->load(['department', 'skills']);

        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $departments = $this->employeeRepository->departments();
        $skills = $this->employeeRepository->skills();

        return view('employees.edit', compact('employee', 'departments', 'skills'));
    }

    public function update(EmployeeUpdateRequest $request, Employee $employee)
    {
        $this->employeeRepository->update($request, $employee);
        return redirect()->route('employees.index');
    }

    public function destroy(Employee $employee)
    {
        $this->employeeRepository->delete($employee);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }

    public function checkEmail(Request $request)
    {
        $exists = $this->employeeRepository->checkEmail($request);

        return response()->json([
            'available' => !$exists
        ]);
    }

}
