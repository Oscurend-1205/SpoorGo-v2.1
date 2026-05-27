<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class TicketPurchaseController extends Controller
{
    /**
     * Step 1: Review cart items and prices
     */
    public function reviewCart(Request $request)
    {
        // Get cart items from session
        $cartItems = $this->getCartItems();
        
        if (empty($cartItems)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty');
        }
        
        // Calculate totals
        $subtotal = $this->calculateSubtotal($cartItems);
        $serviceFee = 5000;
        $total = $subtotal + $serviceFee;
        
        // Store in session for next steps
        Session::put('purchase.cart_items', $cartItems);
        Session::put('purchase.subtotal', $subtotal);
        Session::put('purchase.service_fee', $serviceFee);
        Session::put('purchase.total', $total);
        
        return view('purchase.review', compact('cartItems', 'subtotal', 'serviceFee', 'total'));
    }
    
    /**
     * Step 2a: Show password confirmation form
     */
    public function showPasswordConfirmation()
    {
        // Ensure user has items in purchase session
        if (!Session::has('purchase.cart_items')) {
            return redirect()->route('purchase.review');
        }
        
        return view('purchase.password');
    }
    
    /**
     * Step 2b: Verify password
     */
    public function verifyPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string'
        ]);
        
        // Verify against user's password
        if (!Hash::check($request->password, Auth::user()->password)) {
            return back()->withErrors([
                'password' => 'Password salah. Silakan coba lagi.'
            ])->withInput();
        }
        
        // Mark as confirmed in session (valid for 15 minutes)
        Session::put('purchase.password_confirmed_at', now());
        
        return redirect()->route('purchase.payment.form');
    }
    
    /**
     * Step 3a: Show payment method selection
     */
    public function showPaymentMethod()
    {
        // Get available payment methods
        $paymentMethods = [
            ['id' => 'wallet', 'name' => 'SpoorGo Wallet', 'icon' => 'wallet'],
            ['id' => 'bca', 'name' => 'BCA Virtual Account', 'icon' => 'university'],
            ['id' => 'mandiri', 'name' => 'Mandiri Virtual Account', 'icon' => 'university'],
            ['id' => 'gopay', 'name' => 'GoPay', 'icon' => 'mobile-alt'],
            ['id' => 'ovo', 'name' => 'OVO', 'icon' => 'mobile-alt'],
        ];
        
        $total = Session::get('purchase.total');
        
        return view('purchase.payment', compact('paymentMethods', 'total'));
    }
    
    /**
     * Step 3b: Save payment method
     */
    public function savePaymentMethod(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|string'
        ]);
        
        Session::put('purchase.payment_method', $request->payment_method);
        
        return redirect()->route('purchase.summary');
    }
    
    /**
     * Step 4: Generate unique code and show summary
     */
    public function showSummary()
    {
        // Generate unique code (3 random digits)
        $uniqueCode = $this->generateUniqueCode();
        
        // Calculate final amount with unique code
        $baseTotal = Session::get('purchase.total');
        $finalTotal = $baseTotal + $uniqueCode;
        
        // Store in session
        Session::put('purchase.unique_code', $uniqueCode);
        Session::put('purchase.final_total', $finalTotal);
        
        // Get all purchase data
        $cartItems = Session::get('purchase.cart_items');
        $subtotal = Session::get('purchase.subtotal');
        $serviceFee = Session::get('purchase.service_fee');
        $paymentMethod = Session::get('purchase.payment_method');
        
        return view('purchase.summary', compact(
            'cartItems',
            'subtotal',
            'serviceFee',
            'baseTotal',
            'uniqueCode',
            'finalTotal',
            'paymentMethod'
        ));
    }
    
    /**
     * Step 5: Complete purchase
     */
    public function completePurchase(Request $request)
    {
        // TODO: Create order in database
        // $order = Order::create([...]);
        
        // For now, just get order ID from session
        $orderId = uniqid('ORD-');
        
        // Clear purchase session
        Session::forget('purchase');
        
        // Clear cart (if using session storage)
        Session::forget('spoorgo_cart');
        
        return redirect()->route('myticket')->with('success', 'Pembelian tiket berhasil! Order ID: ' . $orderId);
    }
    
    /**
     * Cancel purchase and clear session
     */
    public function cancelPurchase()
    {
        Session::forget('purchase');
        return redirect()->route('cart')->with('info', 'Purchase cancelled');
    }
    
    /**
     * Helper: Get cart items
     */
    private function getCartItems()
    {
        // Try to get from session
        $cart = Session::get('spoorgo_cart', []);
        
        // If it's a JSON string, decode it
        if (is_string($cart)) {
            $cart = json_decode($cart, true) ?? [];
        }
        
        return $cart;
    }
    
    /**
     * Helper: Calculate subtotal
     */
    private function calculateSubtotal($items)
    {
        return array_reduce($items, function($sum, $item) {
            return $sum + ($item['price'] ?? 0);
        }, 0);
    }
    
    /**
     * Helper: Generate unique code (001-999)
     */
    private function generateUniqueCode()
    {
        return rand(1, 999);
    }
}
