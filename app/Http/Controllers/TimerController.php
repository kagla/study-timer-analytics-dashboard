<?php

namespace App\Http\Controllers;

class TimerController extends Controller
{
    public function index()
    {
        $subjects = auth()->user()->subjects()->orderBy('name')->get();

        return view('timer.index', compact('subjects'));
    }
}
