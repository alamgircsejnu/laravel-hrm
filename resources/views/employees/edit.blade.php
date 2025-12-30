@extends('layouts.app')

@section('content')
    <div class="bg-white rounded-xl shadow-md p-6 max-w-xl mx-auto">
        <h2 class="text-xl font-semibold mb-5">Edit Employee</h2>

        <form method="POST" action="{{ route('employees.update', $employee) }}">
            @csrf
            @method('PUT')

            {{-- First Name --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    First Name
                </label>

                <input
                    name="first_name"
                    value="{{ old('first_name', $employee->first_name ?? '') }}"
                    class="w-full rounded-lg px-4 py-2 border
               @error('first_name') border-rose-500 @else border-gray-300 @enderror
               focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">

                @error('first_name')
                <p class="text-rose-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>



            {{-- Last Name --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Last Name
                </label>

                <input
                    name="last_name"
                    value="{{ old('last_name', $employee->last_name ?? '') }}"
                    class="w-full rounded-lg px-4 py-2 border
               @error('last_name') border-rose-500 @else border-gray-300 @enderror
               focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">

                @error('last_name')
                <p class="text-rose-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>


            {{-- Email --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $employee->email ?? '') }}"
                    class="w-full rounded-lg px-4 py-2 border
               @error('email') border-rose-500 @else border-gray-300 @enderror
               focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">

                {{-- Server-side validation --}}
                @error('email')
                <p class="text-rose-600 text-sm mt-1">{{ $message }}</p>
                @enderror

                {{-- AJAX feedback --}}
                <p id="emailFeedback" class="text-sm mt-1 hidden"></p>
            </div>


            {{-- Department --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Department
                </label>

                <select
                    name="department_id"
                    class="w-full rounded-lg px-4 py-2 border
               @error('department_id') border-rose-500 @else border-gray-300 @enderror
               focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">

                    <option value="">Select Department</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}"
                            {{ old('department_id', $employee->department_id ?? '') == $department->id ? 'selected' : '' }}>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>

                @error('department_id')
                <p class="text-rose-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>


            {{-- Skills --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Skills
                </label>

                <select
                    name="skills[]"
                    multiple
                    class="w-full h-32 rounded-lg px-4 py-2 border
               @error('skills') border-rose-500 @else border-gray-300 @enderror
               focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">

                    @foreach($skills as $skill)
                        <option value="{{ $skill->id }}"
                            {{ in_array($skill->id, old('skills', $employee->skills->pluck('id')->toArray() ?? [])) ? 'selected' : '' }}>
                            {{ $skill->name }}
                        </option>
                    @endforeach
                </select>

                @error('skills')
                <p class="text-rose-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>


            {{-- Actions --}}
            <div class="flex justify-end gap-3">
                <a href="{{ route('employees.index') }}"
                   class="px-4 py-2 rounded-lg border text-gray-600 hover:bg-gray-100">
                    Cancel
                </a>

                <button
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg shadow transition">
                    Update Employee
                </button>
            </div>
        </form>
    </div>

    <script>
        $(document).ready(function () {

            let typingTimer;
            const delay = 500;

            function isValidEmail(email) {
                // Email regex
                const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return regex.test(email);
            }

            $('#email').on('keyup', function () {
                clearTimeout(typingTimer);

                let email = $(this).val().trim();
                let employeeId = "{{ $employee->id ?? '' }}";

                // Reset UI
                $('#emailFeedback').addClass('hidden');
                $('button[type="submit"]').prop('disabled', false)
                    .removeClass('opacity-50 cursor-not-allowed');

                // Too short
                if (email.length < 5) {
                    return;
                }

                // Invalid email format
                if (!isValidEmail(email)) {
                    $('#emailFeedback')
                        .removeClass('hidden text-emerald-600')
                        .addClass('text-rose-600')
                        .text('Invalid email format');

                    $('button[type="submit"]').prop('disabled', true)
                        .addClass('opacity-50 cursor-not-allowed');

                    return;
                }

                // Valid format
                typingTimer = setTimeout(function () {
                    $.ajax({
                        url: "{{ route('employees.checkEmail') }}",
                        type: "GET",
                        data: {
                            email: email,
                            employee_id: employeeId
                        },
                        success: function (response) {
                            $('#emailFeedback').removeClass('hidden');

                            if (response.available) {
                                $('#emailFeedback')
                                    .removeClass('text-rose-600')
                                    .addClass('text-emerald-600')
                                    .text('Email is available');

                                $('button[type="submit"]').prop('disabled', false)
                                    .removeClass('opacity-50 cursor-not-allowed');

                            } else {
                                $('#emailFeedback')
                                    .removeClass('text-emerald-600')
                                    .addClass('text-rose-600')
                                    .text('This email has already been taken');

                                $('button[type="submit"]').prop('disabled', true)
                                    .addClass('opacity-50 cursor-not-allowed');
                            }
                        }
                    });
                }, delay);
            });
        });
    </script>
@endsection
