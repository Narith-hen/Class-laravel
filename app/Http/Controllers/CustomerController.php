<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index() {
        $customers = Customer::all();
        // dd($categoies);

        //dd$categoies
        return view('customers.list', compact('customers'));
    }

    public function create() {
         return view('customers.create');
    }


}
