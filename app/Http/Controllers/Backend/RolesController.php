<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RolesController extends Controller
{
    public function index()
    {
        // Logic to display roles
        return view('backend.role.index');
    }
    public function create()
    {
        // Logic to show the form for creating a new role
        return view('backend.role.create');
    }

    public function edit($id)
    {
        return view('backend.role.edit', compact('id'));
    }
}
