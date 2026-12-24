<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    public function index()
    {
        $notices = Notice::latest()->get();
        return view('welcome', compact('notices'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:100',
            'message' => 'required',
        ]);

        Notice::create($request->only('title', 'message'));

        return redirect('/');
    }

    public function destroy(Notice $notice)
    {
        $notice->delete();
        return redirect('/');
    }
}