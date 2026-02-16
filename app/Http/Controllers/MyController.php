<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MyController extends Controller
{
    public function index()
    {
        $data = [
            'name' => 'Isen B.',
            'course' => 'Laravel Basics',
            'assignment' => 'Assignment 2'
        ];
        return view('myview', ['data' => $data]);
    }
}
