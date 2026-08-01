<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServicesController extends Controller
{
    /**
     * Display the Online Donations page
     */
    public function donations()
    {
        return view('services.donations');
    }

    /**
     * Display the Mass Intentions page
     */
    public function massIntentions()
    {
        return view('services.mass-intentions');
    }
    /**
 
    
     * Display the Event Registration page
     */
    public function eventRegistration()
    {
        return view('services.event-registration');
    }

    /**
     * Display the Download Centre page
     */
    public function downloads()
    {
        return view('services.downloads');
    }
}