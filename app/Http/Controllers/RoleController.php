<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function index(): View
    {
        return view('roles.index', [
            'roles' => Role::orderBy('name')->get(),
        ]);
    }
}
