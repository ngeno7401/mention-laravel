<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student ID Card</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @media print {
            body {
                margin: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="no-print absolute top-4 right-4">
        <button onclick="window.print()"
                class="px-4 py-2 bg-blue-600 text-white rounded">
            Print ID Card
        </button>
    </div>

    <!-- ID CARD -->
    <div class="w-[320px] h-[480px] bg-white rounded-xl shadow-lg border overflow-hidden">

        <!-- HEADER -->
        <div class="bg-green-700 text-white text-center py-4">
            <h2 class="text-lg font-bold">BARUCH SCHOOL</h2>
            <p class="text-xs">Student Identification Card</p>
        </div>

        <!-- PHOTO -->
        <div class="flex justify-center mt-4">
            @if($student->photo)
                <img src="{{ asset('storage/' . $student->photo) }}"
                     class="h-28 w-28 rounded-full object-cover border-4 border-green-600">
            @else
                <div class="h-28 w-28 rounded-full bg-gray-200 flex items-center justify-center">
                    <span class="text-gray-500 text-xs">No Photo</span>
                </div>
            @endif
        </div>

        <!-- DETAILS -->
        <div class="px-6 mt-4 text-center">
            <h3 class="text-lg font-bold text-gray-800">
                {{ $student->first_name }} {{ $student->last_name }}
            </h3>

            <p class="text-sm text-gray-600 mt-1">
                Adm No: <span class="font-semibold">{{ $student->admission_number }}</span>
            </p>

            <div class="mt-3 text-sm text-gray-700 space-y-1">
                <p>
    Class:
    <span class="font-semibold">
        {{ $student->stream?->class->name ?? '—' }}
    </span>
</p>

<p>
    Stream:
    <span class="font-semibold">
        {{ $student->stream?->name ?? '—' }}
    </span>
</p>

            </div>
        </div>

        <!-- FOOTER -->
        <div class="absolute bottom-0 w-full bg-gray-100 text-center py-3 text-xs text-gray-500">
            Valid for Academic Year {{ date('Y') }}
        </div>
    </div>

</body>
</html>
