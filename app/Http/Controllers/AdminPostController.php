<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class AdminPostController extends Controller
{
    public function deleteAll()
    {
        Post::truncate();
        return back();
    }
}
