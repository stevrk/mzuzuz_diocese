<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutSectionController extends Controller
{
    /**
     * Display the History page
     */
    public function history()
    {
        return view('about.history');
    }

    /**
     * Display the Mission & Vision page
     */
    public function missionVision()
    {
        return view('about.mission-vision');
    }

    /**
     * Display the Organizational Structure page
     */
    public function organizationalStructure()
    {
        return view('about.organizational-structure');
    }

    /**
     * Display the Bishop's Profile page
     */
    public function bishopProfile()
    {
        return view('about.bishop-profile');
    }

    /**
     * Display the Clergy Directory page
     */
    public function clergyDirectory()
    {
        return view('about.clergy-directory');
    }

    /**
     * Display the Deaneries page
     */
    public function deaneries()
    {
        return view('about.deaneries');
    }
}