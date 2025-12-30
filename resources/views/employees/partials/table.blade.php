<div class="overflow-x-auto">
    @if($employees->count())
    <table class="w-full border border-gray-200 rounded-lg overflow-hidden">
        <thead class="bg-gray-50 text-gray-600 uppercase text-sm">
        <tr>
            <th class="p-3 text-left">SL #</th>
            <th class="p-3 text-left">Employee</th>
            <th class="p-3">Email</th>
            <th class="p-3">Department</th>
            <th class="p-3">Skills</th>
            <th class="p-3 text-right">Actions</th>
        </tr>
        </thead>
        <tbody class="divide-y">
        @foreach($employees as $key => $employee)
            <tr class="hover:bg-gray-50 transition text-center">
                <td class="p-3 font-medium text-start">
                    {{ $key + 1 }}
                </td>
                <td class="p-3 font-medium text-start">
                    {{ $employee->first_name }} {{ $employee->last_name }}
                </td>
                <td class="p-3 text-gray-600">{{ $employee->email }}</td>
                <td class="p-3">
                <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm">
                    {{ $employee->department->name }}
                </span>
                </td>
                <td class="p-3 space-x-1">
                    @foreach($employee->skills as $skill)
                        <span class="bg-emerald-100 text-emerald-700 px-2 py-1 rounded-full text-xs">
                        {{ $skill->name }}
                    </span>
                    @endforeach
                </td>
                <td class="p-3 text-right space-x-2">
                    <a href="{{ route('employees.show',$employee) }}"
                       class="text-indigo-600 hover:underline">View</a>
                    <a href="{{ route('employees.edit',$employee) }}"
                       class="text-amber-600 hover:underline">Edit</a>
                    <form action="{{ route('employees.destroy', $employee) }}"
                          method="POST"
                          class="inline"
                          onsubmit="return confirm('Are you sure you want to delete this employee?')">
                        @csrf
                        @method('DELETE')

                        <button
                            class="text-rose-600 hover:text-rose-700 font-medium">
                            Delete
                        </button>
                    </form>

                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    @else
        <p class="text-gray-500 text-center py-6">
            No employees found.
        </p>
    @endif
</div>
