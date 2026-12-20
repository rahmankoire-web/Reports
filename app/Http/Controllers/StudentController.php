<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'class' => 'required',
            'marks' => 'required|numeric',
        ]);
        Student::create($data);
        return redirect('/students')->with('success', 'Student added!');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'name' => 'required',
            'class' => 'required',
            'marks' => 'required|numeric',
        ]);
        $student->update($data);
        return redirect('/students')->with('success', 'Updated!');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect('/students')->with('success', 'Deleted!');
    }
}
