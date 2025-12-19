<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">
                Students
            </h2>

            <a href="{{ route('students.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + Add Student
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto">
        <div class="bg-white shadow-sm rounded-lg overflow-hidden">

            <div class="p-4 border-b">
    <form method="GET" action="{{ route('students.index') }}" class="flex gap-2">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search student..."
            class="w-full md:w-1/3 border rounded p-2"
        >

        <button
            type="submit"
            class="bg-blue-600 text-white px-4 rounded hover:bg-blue-700">
            Search
        </button>
    </form>
</div>


            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-4 py-3 text-left">#</th>
                            <th class="px-4 py-3 text-left">Adm No</th>
                            <th class="px-4 py-3 text-left">Name</th>
                            <th class="px-4 py-3 text-left">Gender</th>
                            <th class="px-4 py-3 text-left">Class</th>
                            <th class="px-4 py-3 text-left">Stream</th>

                            <th class="px-4 py-3 text-left">Parent</th>
                            <th class="px-4 py-3 text-left">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        @forelse($students as $student)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3 font-medium">
                                    {{ $student->admission_number }}
                                </td>
                                <td class="px-4 py-3">
                                    {{ $student->first_name }} {{ $student->last_name }}
                                </td>
                                <td class="px-4 py-3">{{ $student->gender }}</td>
                                <td class="px-4 py-3">{{ $student->class_name ?? '—' }}</td>
<td class="px-4 py-3">{{ $student->stream_name ?? '—' }}</td>

                                <td class="px-4 py-3">
                                    {{ $student->parent_name }} <br>
                                    <span class="text-xs text-gray-500">
                                        {{ $student->parent_phone }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-2">
                                        <a href="{{ route('students.show', $student) }}"
   class="text-blue-600 hover:underline text-sm">
    View
</a>

                                        
                                        <form method="POST" action="#" onsubmit="return confirm('Delete student?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-600 hover:underline text-sm">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                    No students found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-4 border-t">
                {{ $students->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
