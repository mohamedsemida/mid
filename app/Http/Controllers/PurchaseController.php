<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    // Handle product purchase
    public function purchase(Request $request, $productId)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($productId);
        $user = Auth::user();
        $quantity = $validated['quantity'];
        $totalPrice = $product->price * $quantity;

        // Check 1: Product is in stock
        if ($product->quantity_in_stock < $quantity) {
            return back()->with('error', 'Insufficient stock. Only ' . $product->quantity_in_stock . ' units available.');
        }

        // Check 2: Customer has enough credit
        if ($user->credit_balance < $totalPrice) {
            $shortfall = $totalPrice - $user->credit_balance;
            return back()->with([
                'error' => 'Insufficient Credit',
                'message' => sprintf(
                    'You need $%s to complete this purchase, but your current balance is $%s. You are short by $%s.',
                    number_format($totalPrice, 2),
                    number_format($user->credit_balance, 2),
                    number_format($shortfall, 2)
                ),
            ]);
        }

        // Use database transaction for atomicity
        DB::beginTransaction();
        try {
            // Update 1: Deduct customer's credit
            $user->credit_balance -= $totalPrice;
            $user->save();

            // Update 2: Reduce product stock
            $product->quantity_in_stock -= $quantity;
            $product->save();

            // Record the purchase
            Purchase::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $product->price,
                'total_price' => $totalPrice,
            ]);

            DB::commit();

            return redirect()->route('profile.show')->with('success', 
                'Purchase successful! You bought ' . $quantity . ' x ' . $product->name . 
                ' for $' . number_format($totalPrice, 2) . 
                '. Your new balance is $' . number_format($user->credit_balance, 2)
            );

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Purchase failed. Please try again.');
        }
    }
}
