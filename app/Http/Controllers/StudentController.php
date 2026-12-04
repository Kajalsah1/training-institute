<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    private function rules(?int $id = null): array
    {
        return [
            'name'          => 'required|string|max:255',
            'email'         => ['required', 'email', 'max:255', Rule::unique('students', 'email')->ignore($id)],
            'phone'         => 'required|string|max:20',
            'address'       => 'required|string|max:500',
            'date_of_birth' => 'required|date|before:today',
        ];
    }

    // Workshop 5: only returns the page, no student query here
    public function index()
    {
        return view('students.index');
    }

    // Workshop 5: search + pagination, returns JSON
    public function data(Request $request)
    {
        // Get the search term
        $search = trim($request->query('search', ''));

        // Get the requested page (at least 1)
        $page = max(1, (int) $request->query('page', 1));
        $perPage = 10;

        // Create the Student query
        $query = Student::query();

        // Apply the search condition if a search term exists
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Work out the last page, e.g. 47 students / 10 per page = 5
        $total    = $query->count();
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page     = min($page, $lastPage);

        // Apply pagination using skip() and take()
        $students = $query->latest()
            ->orderByDesc('id')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        // Return the students and pagination info as JSON
        return response()->json([
            'students'     => $students,
            'current_page' => $page,
            'last_page'    => $lastPage,
        ]);
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        Student::create($data);

        return redirect()->route('students.index')
            ->with('success', 'Student created successfully.');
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
        $data = $request->validate($this->rules($student->id));
        $student->update($data);

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}