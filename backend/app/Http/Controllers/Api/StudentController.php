<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with(['user', 'organization'])->get();
        
        return response()->json($students);
    }

    public function store(Request $request)
    {
        $request->validate([
            'school_id' => 'required|string|unique:users,school_id',
            'password' => 'required|string|min:6',
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'program' => 'required|string',
            'year_level' => 'required|integer',
            'organization_id' => 'nullable|exists:organizations,id',
        ]);

        DB::beginTransaction();
        try {
            // Create user
            $user = User::create([
                'school_id' => $request->school_id,
                'role' => 'student',
                'password' => Hash::make($request->password),
            ]);

            // Create student
            $student = Student::create([
                'user_id' => $user->id,
                'school_id' => $request->school_id,
                'first_name' => $request->first_name,
                'middle_name' => $request->middle_name,
                'last_name' => $request->last_name,
                'program' => $request->program,
                'organization_id' => $request->organization_id,
                'year_level' => $request->year_level,
                'section' => $request->section,
                'status' => 'active',
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Student created successfully',
                'student' => $student->load(['user', 'organization'])
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to create student',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $student = Student::with(['user', 'organization', 'userClearances'])->findOrFail($id);
        
        return response()->json($student);
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'first_name' => 'sometimes|string',
            'last_name' => 'sometimes|string',
            'program' => 'sometimes|string',
            'year_level' => 'sometimes|integer',
            'organization_id' => 'nullable|exists:organizations,id',
            'status' => 'sometimes|in:active,inactive',
        ]);

        $student->update($request->all());

        return response()->json([
            'message' => 'Student updated successfully',
            'student' => $student->load(['user', 'organization'])
        ]);
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->user->delete(); // This will cascade delete student

        return response()->json([
            'message' => 'Student deleted successfully'
        ]);
    }
}