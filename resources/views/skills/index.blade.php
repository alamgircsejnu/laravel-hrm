@extends('layouts.app')

@section('content')
    <div class="bg-white rounded-xl shadow-md p-6 max-w-md mx-auto">
        <h2 class="text-xl font-semibold mb-4">Skills</h2>

        <form method="POST"
              action="{{ route('skills.store') }}"
              class="flex gap-3 mb-5 items-start">
            @csrf

            <!-- Input wrapper -->
            <div class="flex-1">
                <input
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Skill name"
                    class="w-full rounded-lg px-4 py-2 border
                   @error('name') border-rose-500 @else border-gray-300 @enderror
                   focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">

                @error('name')
                <p class="text-rose-600 text-sm mt-1">
                    {{ $message }}
                </p>
                @enderror
            </div>

            <!-- Button (fixed height, no stretch) -->
            <button
                type="submit"
                class="flex-none h-10 px-6 bg-indigo-600 text-white rounded-lg
               hover:bg-indigo-700 transition self-start">
                Add
            </button>
        </form>


        <ul class="divide-y bg-white rounded-xl shadow-md max-w-md">
            @foreach($skills as $skill)
                <li class="flex justify-between items-center px-4 py-3">
                    <span>{{ $skill->name }}</span>

                    <form action="{{ route('skills.destroy', $skill) }}"
                          method="POST"
                          onsubmit="return confirm('Delete this skill?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-rose-600 hover:text-rose-700 text-sm">
                            Delete
                        </button>
                    </form>
                </li>
            @endforeach
        </ul>

    </div>
@endsection
