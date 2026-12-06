<?php

namespace App\Http\Controllers;

class CreateController extends Controller
{
    public function index()
    {
        return view('user.create');
    }

    public function welcome()
    {
        return view('welcome');
    }

    public function home()
    {
        return view('home');
    }

    public function assignment1()
    {
        return view('assignment-1');
    }

    public function user($id)
    {
        return view('user.show', compact('id'));
    }

    public function userEdit($id)
    {
        return view('user.edit', ['studentid' => $id]);
    }

    public function dashboard()
    {
        return view('user.dashboard');
    }

    public function fallback()
    {
        return redirect()->route('home');
    }
}
