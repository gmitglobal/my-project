<?php

namespace App\Http\Controllers;

use App\Models\Post;

class ClientController extends Controller
{
    // Client site এ post দেখানো
    public function index() {
        $posts = Post::latest()->get(); // নতুন থেকে পুরোনো
        return view('client.index', compact('posts'));
    }
}
