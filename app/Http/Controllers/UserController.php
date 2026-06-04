<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('users');
    }

    public function show(string $id)
    {
        return 'User With ID :'.$id; 
    }

    public function getUsernameEmail(string $username, string $email) {
        return 'My  name is : '.$username . ' This is my email: ' .$email;
    }
}
