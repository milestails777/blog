<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function index(): View
    {
        return view('welcome', [
            'posts' => Post::latest()->paginate(12),
        ]);
    }

    public function buttons()
    {
        return view('buttons');
    }
}
