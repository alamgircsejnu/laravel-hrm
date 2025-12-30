@extends('layouts.app')

@section('content')
    <div class="bg-white p-6 rounded shadow w-full md:w-1/2 mx-auto">
        <h2 class="text-xl font-semibold mb-4">Employee Details</h2>

        <p><strong>Name:</strong> {{ $employee->first_name }} {{ $employee->last_name }}</p>
        <p><strong>Email:</strong> {{ $employee->email }}</p>
        <p><strong>Department:</strong> {{ $employee->department->name }}</p>

        <p class="mt-2">
            <strong>Skills:</strong>
            @foreach($employee->skills as $skill)
                <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-sm mx-1">
                {{ $skill->name }}
            </span>
            @endforeach
        </p>
    </div>
@endsection
