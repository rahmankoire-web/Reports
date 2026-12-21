<?php
namespace App\Http\Controllers;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;

class HeadTeacherController extends Controller
{
    public function dashboard()
    {
        $totalStudents = class_exists(Student::class) ? Student::count() : 0;
        $totalTeachers = User::where('role', 'teacher')->count();
        $totalUsers = User::count();
        return view('headteacher.dashboard', compact('totalStudents','totalTeachers','totalUsers'));
    }
}
