<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    public function index()
    {
        $organizations = Organization::all();
        
        return response()->json($organizations);
    }

    public function show($id)
    {
        $organization = Organization::findOrFail($id);
        
        return response()->json($organization);
    }

    public function getByType($type)
    {
        $organizations = Organization::where('org_type', $type)->get();
        
        return response()->json($organizations);
    }

    public function getByRole($role)
    {
        $organizations = Organization::where('org_role', $role)->get();
        
        return response()->json($organizations);
    }
}