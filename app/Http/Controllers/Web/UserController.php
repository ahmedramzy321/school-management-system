<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index() { return view('users.index'); }
    public function create() { return view('users.create'); }
    public function store(Request $r) { return redirect()->route('users.index'); }
    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('users.show', compact('user'));
    }
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }
    public function update(Request $r, $id) { return redirect()->route('users.index'); }
    public function destroy($id) { return redirect()->route('users.index'); }
}
