<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{

    public function index()
    {
        //get all students
        //$students = Student::all();                       

        //ORDER BY name
        //$students = Student::orderBy('lastname', 'asc')->get();
        //return response()->json($students);

        //WHERE clause
        //$students = Student::where('status', 'Enrolled')
        //     ->where('course', 'BSIT')
        //     ->whereBetween('id', [10, 20])
        //     ->orderBy('firstname', 'asc')
        //     ->get();


        //LIKE operator
        // $students = Student::where('lastname', 'like', '%a%')
        //     ->orderBy('lastname', 'asc')
        //     ->get();

        //PAGINATION
        //$students = Student::orderBy('lastname', 'asc')->paginate(5);

        //get 10 records
        $students = Student::orderBy('lastname', 'asc')
            ->limit(10)
            ->get();
        return view('students.index', compact('students')); //students.index (students(folder name), index(file name))
        //the students in compact is the 
        // variable used on top $students
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname'  => 'required|string|max:255',
            'course'    => 'required|string|max:255',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')->with('success', 'Student created successfully.');
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname'  => 'required|string|max:255',
            'course'    => 'required|string|max:255',
        ]);

        $student->update($validated);

        return redirect()->route('students.index')->with('success', 'Student record updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student record deleted successfully.');
    }

    public function show($id)
    {
        $student = Student::find($id);

        if ($student) {
            return response()->json($student);
        } else {
            return response()->json('Student not found');
        }
    }
}
