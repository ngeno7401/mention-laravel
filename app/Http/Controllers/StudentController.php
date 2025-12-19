<?php

// app/Http/Controllers/StudentController.php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use App\Models\SchoolClass;
use App\Models\Stream;


class StudentController extends Controller
{
    public function create()
{
    $classes = SchoolClass::with('streams')->get();
    return view('students.create', compact('classes'));
}

public function idCard(Student $student)
{
    // Eager load the stream and its class
    $student->load('stream.class');

    return view('students.id-card', compact('student'));
}



public function edit(Student $student)
{
    return view('students.edit', [
        'student' => $student,
        'classes' => SchoolClass::all(),
        'streams' => Stream::where('class_id', $student->class_id)->get(),
    ]);
}

// app/Http/Controllers/StudentController.php


public function destroy(Student $student)
{
    // Optional: delete photo from storage
    if ($student->photo) {
        Storage::disk('public')->delete($student->photo);
    }

    $student->delete(); // soft delete

    return redirect()
        ->route('students.index')
        ->with('success', 'Student deleted successfully.');
}


public function update(Request $request, Student $student)
{
   

$request->validate([
    'admission_number' => [
        'required',
        Rule::unique('students')->ignore($student->id),
    ],

    'first_name' => 'required|string|max:255',
    'last_name'  => 'required|string|max:255',
    'gender'     => 'required',

    // OPTIONAL relationships
    'class_id'  => 'nullable|exists:school_classes,id',
    'stream_id' => 'nullable|exists:streams,id',

    // OPTIONAL photo
    'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
]);

    $data = $request->except('photo');

    if ($request->hasFile('photo')) {
        // Delete old photo
        if ($student->photo) {
            Storage::disk('public')->delete($student->photo);
        }

        $data['photo'] = $request->file('photo')
            ->store('students', 'public');
    }

    $student->update($data);

    return redirect()
        ->route('students.show', $student)
        ->with('success', 'Student updated successfully.');
}



public function index(Request $request)
{
    $students = Student::when($request->search, function ($query) use ($request) {
        $query->where('first_name', 'like', "%{$request->search}%")
              ->orWhere('last_name', 'like', "%{$request->search}%")
              ->orWhere('admission_number', 'like', "%{$request->search}%");
    })->paginate(10);

    return view('students.index', compact('students'));
}

// app/Http/Controllers/StudentController.php

public function show(Student $student)
{
    return view('students.show', compact('student'));
}



    public function store(Request $request)
{
    $request->validate([
        'admission_number' => 'required|unique:students',
        'first_name'       => 'required|string|max:255',
        'last_name'        => 'required|string|max:255',
        'gender'           => 'required',
        'stream_id'        => 'required|exists:streams,id',
    ]);

    Student::create([
        'admission_number' => $request->admission_number,
        'first_name'       => $request->first_name,
        'last_name'        => $request->last_name,
        'gender'           => $request->gender,
        'stream_id'        => $request->stream_id,
        'date_of_birth'    => $request->date_of_birth,
        'parent_name'      => $request->parent_name,
        'parent_phone'     => $request->parent_phone,
        'address'          => $request->address,
    ]);

    return redirect()
        ->route('students.index')
        ->with('success', 'Student added successfully.');
}

}

