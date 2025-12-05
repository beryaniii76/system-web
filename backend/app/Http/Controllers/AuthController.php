<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    /**
     * STUDENT LOGIN
     * Only users with role "student" can log in here.
     */
    public function studentLogin(Request $request) 
    {
        $user = User::where('school_id', $request->schoolid)
                    ->where('role', 'student')
                    ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Student login successful',
                'user' => $user
            ]);
        }

        return response()->json(['message' => 'Invalid student login'], 401);
    }

    /**
     * ORGANIZATION LOGIN
     * All NON-students can login here:
     * - lnu_admin
     * - lnu_employee
     * - student_org
     * - school_org
     */
    public function organizationLogin(Request $request) 
    {
        $user = User::where('school_id', $request->schoolid)
                    ->whereIn('role', ['lnu_admin', 'lnu_employee', 'student_org', 'school_org'])
                    ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Organization login successful',
                'user' => $user
            ]);
        }

        return response()->json(['message' => 'Invalid organization login'], 401);
    }
}
