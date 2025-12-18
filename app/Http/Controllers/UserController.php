<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function home(Request $request)
    {
        $usertype = $request->user()->usertype;

        return match ($usertype) {
            'Admin'  => redirect()->route('admin.dashboard'),
            'Editor' => redirect()->route('editor.dashboard'),
            default  => view('dashboard'), // Reader View
        };
    }

    public function index(Request $request)
    {
        if ($request->user()->usertype == 'Admin') {
            return view('admin.dashboard');
        }
        return redirect()->route('dashboard');
    }

    public function editorIndex(Request $request)
    {
        if ($request->user()->usertype == 'Editor') {
            return view('editor.dashboard');
        }
        return redirect()->route('dashboard');
    }
}