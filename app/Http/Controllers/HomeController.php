<?php

namespace App\Http\Controllers;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
     public function index(Request $request)
    {
        $search = $request->q;

        $posts = Post::where('title', 'like', "%$search%")->latest()->paginate(9)->withQueryString();
        $categories = Category::withCount('posts')->get();

        return view('home', compact('posts', 'categories', 'search'));
    }
}
