<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
      public function home()
    {
        return view('home');
   }
   public function blog()
    {
        return view('blog-details');
   }
   public function category()
    {
        return view('category');
   }
   public function contact()
    {
        return view('ccontact');
   }
}
