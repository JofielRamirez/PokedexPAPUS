<?php

namespace App\Http\Controllers;

class MinigameController extends Controller
{
    public function index()
    {
        return view('minigames.index');
    }

    public function trivia()
    {
        return view('minigames.trivia');
    }

    public function runner()
    {
        return view('minigames.runner');
    }
}
