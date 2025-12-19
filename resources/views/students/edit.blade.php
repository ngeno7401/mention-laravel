<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Student
        </h2>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto">
        <div class="bg-white shadow-sm rounded-lg p-6">

            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('students.update', $student) }}"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- STUDENT PHOTO --}}
                <div class="mb-6 flex items-center gap-6">
                    <div>
                        @if($student->photo)
                            <img src="{{ asset('storage/' . $student->photo) }}"
                                 class="h-24 w-24 rounded-full object-cover border">
                        @else
                            <div class="h-24 w-24 rounded-full bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-500 text-sm">No Photo</span>
                            </div>
                        @endif
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Student Photo</label>
                        <input type="file"
                               name="photo"
                               accept="image/*"
                               class="mt-2 block text-sm">
                        <p class="text-xs text-gray-500 mt-1">
                            JPG, PNG (max 2MB)
                        </p>
                    </div>
                </div>

                {{-- FORM FIELDS --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    {{-- Admission Number --}}
                    <div>
                        <label class="block text-sm font-medium">Admission Number</label>
                        <input
                            name="admission_number"
                            value="{{ old('admission_number', $student->admission_number) }}"
                            class="mt-1 w-full border rounded p-2"
                            >
                    </div>

                    {{-- Class --}}
                    <div>
                        <label class="block text-sm font-medium">Class</label>
                        <select name="class_id"
                                class="mt-1 w-full border rounded p-2"
                                >
                            <option value="">Select Class</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}"
                                    @selected(old('class_id', $student->class_id) == $class->id)>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Stream --}}
                    <div>
                        <label class="block text-sm font-medium">Stream</label>
                        <select name="stream_id"
                                class="mt-1 w-full border rounded p-2"
                                >
                            <option value="">Select Stream</option>
                            @foreach($streams as $stream)
                                <option value="{{ $stream->id }}"
                                    @selected(old('stream_id', $student->stream_id) == $stream->id)>
                                    {{ $stream->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- First Name --}}
                    <div>
                        <label class="block text-sm font-medium">First Name</label>
                        <input
                            name="first_name"
                            value="{{ old('first_name', $student->first_name) }}"
                            class="mt-1 w-full border rounded p-2"
                            >
                    </div>

                    {{-- Last Name --}}
                    <div>
                        <label class="block text-sm font-medium">Last Name</label>
                        <input
                            name="last_name"
                            value="{{ old('last_name', $student->last_name) }}"
                            class="mt-1 w-full border rounded p-2"
                            >
                    </div>

                    {{-- Gender --}}
                    <div>
                        <label class="block text-sm font-medium">Gender</label>
                        <select name="gender" class="mt-1 w-full border rounded p-2">
                            @foreach(['Male','Female','Other'] as $gender)
                                <option value="{{ $gender }}"
                                    @selected(old('gender', $student->gender) === $gender)>
                                    {{ $gender }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Date of Birth --}}
                    <div>
                        <label class="block text-sm font-medium">Date of Birth</label>
                        <input
                            type="date"
                            name="date_of_birth"
                            value="{{ old('date_of_birth', $student->date_of_birth) }}"
                            class="mt-1 w-full border rounded p-2">
                    </div>

                    {{-- Parent Name --}}
                    <div>
                        <label class="block text-sm font-medium">Parent Name</label>
                        <input
                            name="parent_name"
                            value="{{ old('parent_name', $student->parent_name) }}"
                            class="mt-1 w-full border rounded p-2">
                    </div>

                    {{-- Parent Phone --}}
                    <div>
                        <label class="block text-sm font-medium">Parent Phone</label>
                        <input
                            name="parent_phone"
                            value="{{ old('parent_phone', $student->parent_phone) }}"
                            class="mt-1 w-full border rounded p-2">
                    </div>

                    {{-- Address --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium">Address</label>
                        <textarea
                            name="address"
                            class="mt-1 w-full border rounded p-2"
                        >{{ old('address', $student->address) }}</textarea>
                    </div>

                </div>

                {{-- ACTIONS --}}
                <div class="mt-6 flex gap-3">
                    <a href="{{ route('students.show', $student) }}"
                       class="px-4 py-2 border rounded hover:bg-gray-100">
                        Cancel
                    </a>

                    <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Update Student
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
