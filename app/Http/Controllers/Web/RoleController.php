<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index() { return view('roles.index'); }
    public function create() { return view('roles.create'); }
    public function store(Request $r) { return redirect()->route('roles.index'); }
    public function show($id)
    {
        $role = Role::withCount(['users', 'permissions'])->findOrFail($id);
        return view('roles.show', compact('role'));
    }
    public function edit($id)
    {
        $role = Role::findOrFail($id);
        return view('roles.edit', compact('role'));
    }
    public function update(Request $r, $id) { return redirect()->route('roles.index'); }
    public function destroy($id) { return redirect()->route('roles.index'); }
}
