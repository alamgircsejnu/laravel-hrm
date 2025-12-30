<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HRM System</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body class="bg-gray-100">

<nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
        <div class="flex items-center space-x-2">
            <div class="w-9 h-9 bg-indigo-600 text-white flex items-center justify-center rounded-lg font-bold">
                AH
            </div>
            <span class="text-lg font-semibold text-gray-800">HRM System</span>
        </div>

        <div class="flex items-center space-x-6 text-gray-700 font-medium">
            <a href="{{ route('employees.index') }}" class="hover:text-indigo-600 transition">Employees</a>
            <a href="{{ route('departments.index') }}" class="hover:text-indigo-600 transition">Departments</a>
            <a href="{{ route('skills.index') }}" class="hover:text-indigo-600 transition">Skills</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    class="bg-rose-500 hover:bg-rose-600 text-white px-4 py-1.5 rounded-lg transition">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="max-w-7xl mx-auto mt-6 px-4">
    <div class="max-w-7xl mx-auto mt-4 px-4">
        <x-flash-message type="success" />
        <x-flash-message type="error" />
        <x-flash-message type="warning" />
        <x-flash-message type="info" />
    </div>

    @yield('content')
</div>

</body>
</html>
