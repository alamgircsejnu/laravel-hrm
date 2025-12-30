<?php

namespace App\Http\Controllers;

use App\Http\Requests\Department\DepartmentStoreRequest;
use App\Models\Department;

class DepartmentController extends Controller
{

    public function index()
    {
        $departments = Department::orderBy('name')->get();

        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(DepartmentStoreRequest $request)
    {
        Department::create($request->validated());

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department created successfully.');
    }

    public function destroy(Department $department)
    {
        if ($department->employees()->exists()) {
            return redirect()
                ->back()
                ->with('error', 'Cannot delete department with employees.');
        }

        $department->delete();

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department deleted successfully.');
    }

}
