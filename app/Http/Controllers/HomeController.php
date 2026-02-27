<?php

namespace App\Http\Controllers;

use App\Models\Post; // This imports your Model
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        
        $allPosts = Post::all();

        return view('welcome', ['post' => $allPosts]);
    }
}