<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    // Show customer profile with credit balance
    public function show()
    {
        $user = Auth::user();
        $recentPurchases = Purchase::where('user_id', $user->id)
                                   ->with('product')
                                   ->orderBy('created_at', 'desc')
                                   ->take(5)
                                   ->get();

        return view('profile.show', compact('user', 'recentPurchases'));
    }

    // Show purchase history
    public function purchases()
    {
        $user = Auth::user();
        $purchases = Purchase::where('user_id', $user->id)
                             ->with('product')
                             ->orderBy('created_at', 'desc')
                             ->paginate(15);

        $totalSpent = Purchase::where('user_id', $user->id)->sum('total_price');
        $totalPurchases = Purchase::where('user_id', $user->id)->count();

        return view('profile.purchases', compact('purchases', 'totalSpent', 'totalPurchases'));
    }
}
