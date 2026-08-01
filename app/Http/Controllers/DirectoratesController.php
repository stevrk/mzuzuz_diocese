<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DirectoratesController extends Controller
{
    public function socialDevelopment()
    {
        return view('directorates.social-development');
    }

    public function pastoral()
{
    return view('directorates.pastoral');
}

/**
 * Display the Finance & Administration page
 */
public function finance()
{
    return view('directorates.finance');
}

}
