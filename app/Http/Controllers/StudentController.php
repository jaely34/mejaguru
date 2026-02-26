<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $students = \App\Models\Student::whereHas('courses', function($query) {
            $query->where('user_id', auth()->id());
        })
        ->when($search, function($query) use ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('nisn', 'like', "%{$search}%");
            });
        })
        ->with('courses')
        ->get();

        return view('user.students.index', compact('students', 'search'));
    }
}
