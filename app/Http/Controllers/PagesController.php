<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function home()
    {
        return view('welcome');
    }


    /**
 * Display the News & Events page
 */
public function news()
{
    return view('news');
}

public function events()
{
    return view('events');
}

    /**
 * Display the Contact page
 */
public function contact()
{
    return view('contact');
}
}