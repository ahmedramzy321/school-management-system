<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ParentModel;
use Illuminate\Http\Request;

class ParentController extends Controller
{
    public function index() { return view('parents.index'); }
    public function create() { return view('parents.create'); }
    public function store(Request $r) { return redirect()->route('parents.index'); }
    public function show($id)
    {
        $parent = ParentModel::with(['user', 'students'])->findOrFail($id);
        return view('parents.show', compact('parent'));
    }
    public function edit($id)
    {
        $parent = ParentModel::findOrFail($id);
        return view('parents.edit', compact('parent'));
    }
    public function update(Request $r, $id) { return redirect()->route('parents.index'); }
    public function destroy($id) { return redirect()->route('parents.index'); }
}
