<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index() { return view('settings.index'); }
    public function create() { return view('settings.create'); }
    public function store(Request $r) { return redirect()->route('settings.index'); }
    public function show($id)
    {
        $setting = Setting::findOrFail($id);
        return view('settings.show', compact('setting'));
    }
    public function edit($id)
    {
        $setting = Setting::findOrFail($id);
        return view('settings.edit', compact('setting'));
    }
    public function update(Request $r, $id) { return redirect()->route('settings.index'); }
    public function destroy($id) { return redirect()->route('settings.index'); }
}
