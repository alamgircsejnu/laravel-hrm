@extends('layouts.app')

@section('content')
    <div class="bg-white rounded-xl shadow-md p-6">

        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">Employees</h2>

            <a href="{{ route('employees.create') }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg transition shadow">
                + Add Employee
            </a>
        </div>

        <div class="mb-5 flex items-center gap-3">
            <label class="text-gray-600 font-medium">Filter:</label>
            <select id="departmentFilter"
                    class="border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">All Departments</option>
                @foreach($departments as $department)
                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                @endforeach
            </select>
        </div>

        <div id="employeeTable">
            @include('employees.partials.table')
        </div>
    </div>

    <script>
        $(document).ready(function () {
            $('#departmentFilter').on('change', function () {
                let departmentId = $(this).val();

                $.ajax({
                    url: "{{ route('employees.index') }}",
                    type: "GET",
                    data: { department_id: departmentId },
                    success: function (response) {
                        $('#employeeTable').html(response);
                    }
                });
            });
        });
    </script>

@endsection
