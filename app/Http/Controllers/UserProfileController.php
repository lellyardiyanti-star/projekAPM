<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    public function index()
    {
        return view('pages.user.profile.index', [
            'title'   => 'APM | Profile',
            'header'       => 'Profile',
            'breadcrumb1'  => 'Profile',
            'breadcrumb2'  => 'Index'
        ]);
    }
}
