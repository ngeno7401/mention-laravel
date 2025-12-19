<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Add Student
        </h2>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto">
        <div class="bg-white shadow-sm rounded-lg p-6">

            <!-- Back Button -->
            <div class="mb-6">
                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center text-sm text-gray-600 hover:text-blue-600">
                    <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 19l-7-7 7-7" />
                    </svg>
                    Back to Dashboard
                </a>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Validation Errors -->
            @if($errors->any())
                <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Student Form -->
            <form method="POST" action="{{ route('students.store') }}">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <!-- Admission Number -->
                    <div>
                        <label class="block text-sm font-medium">Admission Number</label>
                        <input name="admission_number"
                               value="{{ old('admission_number') }}"
                               class="mt-1 w-full border rounded p-2"
                               required>
                    </div>

                    <!-- Class -->
                    <div>
                        <label class="block text-sm font-medium">Class</label>
                        <select id="classSelect"
                                class="mt-1 w-full border rounded p-2">
                            <option value="">Select Class</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Stream -->
                    <div>
                        <label class="block text-sm font-medium">Stream</label>
                        <select name="stream_id"
                                id="streamSelect"
                                class="mt-1 w-full border rounded p-2"
                                required>
                            <option value="">Select Stream</option>
                        </select>
                    </div>

                    <!-- First Name -->
                    <div>
                        <label class="block text-sm font-medium">First Name</label>
                        <input name="first_name"
                               value="{{ old('first_name') }}"
                               class="mt-1 w-full border rounded p-2"
                               required>
                    </div>

                    <!-- Last Name -->
                    <div>
                        <label class="block text-sm font-medium">Last Name</label>
                        <input name="last_name"
                               value="{{ old('last_name') }}"
                               class="mt-1 w-full border rounded p-2"
                               required>
                    </div>

                    <!-- Gender -->
                    <div>
                        <label class="block text-sm font-medium">Gender</label>
                        <select name="gender"
                                class="mt-1 w-full border rounded p-2">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <!-- Date of Birth -->
                    <div>
                        <label class="block text-sm font-medium">Date of Birth</label>
                        <input type="date"
                               name="date_of_birth"
                               value="{{ old('date_of_birth') }}"
                               class="mt-1 w-full border rounded p-2">
                    </div>

                    <!-- Parent Name -->
                    <div>
                        <label class="block text-sm font-medium">Parent Name</label>
                        <input name="parent_name"
                               value="{{ old('parent_name') }}"
                               class="mt-1 w-full border rounded p-2">
                    </div>

                    <!-- Parent Phone -->
                    <div>
                        <label class="block text-sm font-medium">Parent Phone</label>
                        <input name="parent_phone"
                               value="{{ old('parent_phone') }}"
                               class="mt-1 w-full border rounded p-2">
                    </div>

                    <!-- Address -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium">Address</label>
                        <textarea name="address"
                                  class="mt-1 w-full border rounded p-2"
                                  rows="3">{{ old('address') }}</textarea>
                    </div>

                </div>

                <!-- Submit Button -->
                <div class="mt-6">
                    <button type="submit"
                            class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                        Save Student
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- Dynamic Class → Stream Script -->
    <script>
        const classes = @json($classes);

        const classSelect = document.getElementById('classSelect');
        const streamSelect = document.getElementById('streamSelect');

        classSelect.addEventListener('change', function () {
            streamSelect.innerHTML = '<option value="">Select Stream</option>';

            const selectedClass = classes.find(c => c.id == this.value);
            if (!selectedClass) return;

            selectedClass.streams.forEach(stream => {
                const option = document.createElement('option');
                option.value = stream.id;
                option.textContent = stream.name;
                streamSelect.appendChild(option);
            });
        });
    </script>

</x-app-layout>
