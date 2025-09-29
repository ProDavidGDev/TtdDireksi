<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    public function index()
    {
        $roles = DB::table('roles')->orderBy('name')->get();
        return view('admin.roles.index', compact('roles'));
    }

    public function store(Request $r)
    {
        $r->validate([
            'name' => ['required','alpha_dash','max:50', Rule::unique('roles','name')],
            'display_name' => ['nullable','string','max:100'],
            'description'  => ['nullable','string'],
        ]);

        DB::table('roles')->insert([
            'name' => $r->name,
            'display_name' => $r->display_name,
            'description' => $r->description,
            'created_at' => now(), 'updated_at' => now()
        ]);

        return back()->with('ok','Role baru ditambahkan.');
    }
}
