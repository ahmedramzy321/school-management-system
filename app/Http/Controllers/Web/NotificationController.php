<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index() { return view('notifications.index'); }
    public function create() { return view('notifications.create'); }
    public function store(Request $r) { return redirect()->route('notifications.index'); }
    public function show($id)
    {
        $notification = Notification::with('user')->findOrFail($id);
        return view('notifications.show', compact('notification'));
    }

    public function edit($id)
    {
        $notification = Notification::findOrFail($id);
        return view('notifications.edit', compact('notification'));
    }
    public function update(Request $r, $id) { return redirect()->route('notifications.index'); }
    public function destroy($id) { return redirect()->route('notifications.index'); }
}
