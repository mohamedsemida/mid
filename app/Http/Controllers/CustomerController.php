<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // View list of all customers (Admin/Employee only)
    public function index()
    {
        $customers = User::where('role', 'Customer')
                        ->orderBy('created_at', 'desc')
                        ->paginate(20);

        return view('customers.index', compact('customers'));
    }
}
