<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index() { return view('activities.index'); }
    public function create() { return view('activities.create'); }
    public function store(Request $r) { return redirect()->route('activities.index'); }
    public function show($id)
    {
        $activity = Activity::findOrFail($id);
        return view('activities.show', compact('activity'));
    }

    public function edit($id)
    {
        $activity = Activity::findOrFail($id);
        return view('activities.edit', compact('activity'));
    }
    public function update(Request $r, $id) { return redirect()->route('activities.index'); }
    public function destroy($id) { return redirect()->route('activities.index'); }
}
