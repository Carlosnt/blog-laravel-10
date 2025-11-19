<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Category;
use App\Models\Admin\Post;
use App\Models\Admin\Subcategory;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
   public function index(Request $request)
   {
       $posts = Post::orderBy('created_at', 'desc')->limit(5)->get();
       $mustPostsViews = Post::orderBy('views', 'desc')->take(5)->get();

       $postCount = Post::query()->count();
       $categoriesCount = Category::query()->count();
       $subcategoriesCount = Subcategory::query()->count();
       $userCount = User::query()->count();

       return view("admin/dashboard",[
            'posts' => $posts,
            'mustViewsPosts' => $mustPostsViews,
            'postCount' => $postCount,
            'categoriesCount' => $categoriesCount,
            'subcategoriesCount' => $subcategoriesCount,
            'userCount' => $userCount,
       ]);
   }
}
