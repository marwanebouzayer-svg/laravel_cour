<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Liste des étudiants
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    // Détail d’un étudiant (Model Binding)
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    // Ajouter un étudiant
    public function store(Request $request)
    {
        Student::create($request->all());
        return redirect()->route('students.index');
    }

    // Supprimer un étudiant
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index');
    }
}