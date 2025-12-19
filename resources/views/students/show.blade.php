<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">
                Student Profile
            </h2>

            <a href="{{ route('students.index') }}" class="text-blue-600 hover:underline">
                ← Back to Students
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto">
        <div class="bg-white shadow-sm rounded-lg overflow-hidden">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-700 border-b">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Profile Header -->
            <div class="p-6 border-b bg-gray-50 flex items-center gap-6">

                <!-- Student Photo -->
                <div class="h-20 w-20 rounded-full overflow-hidden border">
                    @if($student->photo)
                        <img src="{{ asset('storage/' . $student->photo) }}"
                             alt="Student Photo"
                             class="h-full w-full object-cover">
                    @else
                        <div class="h-full w-full bg-blue-100 flex items-center justify-center">
                            <span class="text-blue-600 text-xl font-bold">
                                {{ strtoupper(substr($student->first_name, 0, 1)) }}
                                {{ strtoupper(substr($student->last_name, 0, 1)) }}
                            </span>
                        </div>
                    @endif
                </div>

                <!-- Student Info -->
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">
                        {{ $student->full_name }}
                    </h3>
                    <p class="text-sm text-gray-600">
                        Admission No: <span class="font-medium">{{ $student->admission_number }}</span>
                    </p>
                    <p class="text-sm text-gray-600">
                        Class: <span class="font-medium">{{ $student->class_name ?? '—' }}</span>
                    </p>
                    <p class="text-sm text-gray-600">
                        Stream: <span class="font-medium">{{ $student->stream_name ?? '—' }}</span>
                    </p>
                </div>
            </div>

            <!-- Student Details -->
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <p class="text-sm text-gray-500">Gender</p>
                    <p class="font-medium text-gray-900">{{ $student->gender ?? '—' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Date of Birth</p>
                    <p class="font-medium text-gray-900">{{ $student->date_of_birth ?? '—' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Parent / Guardian</p>
                    <p class="font-medium text-gray-900">{{ $student->parent_name ?? '—' }}</p>
                </div>

              <div>
    <p class="text-sm text-gray-500">Parent Phone</p>
    <p class="font-medium text-gray-900">{{ $student->parent_phone ?? '—' }}</p>

    @if($student->parent_phone)
        <div class="mt-2 flex gap-2">
            <!-- Call Button -->
            <a href="tel:{{ $student->parent_phone }}"
               class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700 text-sm">
                📞 Call
            </a>

            <!-- WhatsApp Button with Prefilled Message -->
            @php
                $phone = preg_replace('/\D/', '', $student->parent_phone);
                $message = urlencode("Hello, I am contacting regarding your child {$student->full_name}.");
            @endphp
            <a href="https://wa.me/{{ $phone }}?text={{ $message }}"
               target="_blank"
               class="px-3 py-1 bg-green-500 text-white rounded hover:bg-green-600 text-sm">
                💬 WhatsApp
            </a>
        </div>
    @endif
</div>



                <div class="md:col-span-2">
                    <p class="text-sm text-gray-500">Address</p>
                    <p class="font-medium text-gray-900">{{ $student->address ?? '—' }}</p>
                </div>

            </div>

            <!-- Actions -->
            <div class="p-6 border-t bg-gray-50 flex flex-wrap gap-3">

                <a href="{{ route('students.index') }}"
                   class="px-4 py-2 border rounded hover:bg-gray-100">
                    Back
                </a>

                <a href="{{ route('students.edit', $student) }}"
                   class="inline-block px-4 py-2 bg-yellow-400 text-green-700 border border-yellow-600 rounded hover:bg-yellow-500">
                    Edit Student
                </a>

                <a href="{{ route('students.id-card', $student) }}"
                   class="inline-block px-4 py-2 bg-yellow-400 text-green-700 border border-yellow-600 rounded hover:bg-yellow-500">
                    🪪 View ID Card
                </a>

                <form method="POST"
                      action="{{ route('students.destroy', $student) }}"
                      onsubmit="return confirm('Are you sure you want to delete this student?')">
                    @csrf
                    @method('DELETE')
                    <button class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                        Delete Student
                    </button>
                </form>

            </div>

        </div>
    </div>
</x-app-layout>
