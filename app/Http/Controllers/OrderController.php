<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash; // For hashing CVV (mock payment)

class OrderController extends Controller
{
    public function placeOrder(Request $request)
    {
        // 1. Validate the incoming request data
        $rules = [
            'fullName' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'zip' => 'required|string|max:10',
            'paymentMethod' => 'required|in:cod,credit',
        ];

        if ($request->input('paymentMethod') === 'credit') {
            $rules['cardNumber'] = 'required|string|digits_between:13,16'; // Basic validation
            $rules['expiryDate'] = 'required|string|regex:/^(0[1-9]|1[0-2])\/\d{2}$/'; // MM/YY
            $rules['cvv'] = 'required|string|digits_between:3,4';
        }

        $request->validate($rules);

        // 2. Retrieve cart items from session (or wherever they are stored)
        // This is a crucial part. Assuming your cart items are stored in session.
        $cartItems = Session::get('cart', []);

        if (empty($cartItems)) {
            return redirect()->route('checkout')->with('error', 'Your cart is empty. Please add items before checking out.');
        }

        // Calculate totals (re-calculate on server-side to prevent tampering)
        $subtotal = 0;
        foreach ($cartItems as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $deliveryFee = 5.00; // Example fixed delivery fee
        $total = $subtotal + $deliveryFee;

        // 3. Create the Order
        $order = new Order();
        $order->user_id = Auth::id(); // Will be null if guest
        $order->full_name = $request->input('fullName');
        $order->email = $request->input('email');
        $order->phone = $request->input('phone');
        $order->delivery_address = $request->input('address');
        $order->city = $request->input('city');
        $order->zip_code = $request->input('zip');
        $order->subtotal = $subtotal;
        $order->delivery_fee = $deliveryFee;
        $order->total = $total;
        $order->payment_method = $request->input('paymentMethod');
        $order->status = 'pending'; // Initial status

        // Handle mock credit card details
        if ($request->input('paymentMethod') === 'credit') {
            // For production, you would send this to a payment gateway
            // DO NOT store sensitive card details directly in your database!
            // This is for mock payment demonstration only.
            $order->card_number_last_four = substr($request->input('cardNumber'), -4);
            $order->card_expiry_date = $request->input('expiryDate');
            $order->card_cvv_hash = Hash::make($request->input('cvv')); // Hash CVV if you *must* store it (not recommended)
        }

        $order->save();

        // 4. Add Order Items
        foreach ($cartItems as $item) {
            $orderItem = new OrderItem();
            $orderItem->order_id = $order->id;
            $orderItem->product_id = $item['id']; // Assuming your cart item has 'id' for the product
            $orderItem->product_name = $item['name'];
            $orderItem->price = $item['price'];
            $orderItem->quantity = $item['quantity'];
            $orderItem->save();
        }

        // 5. Clear the cart after successful order
        Session::forget('cart');

        // 6. Redirect to order confirmation page
        // Pass essential order details to the confirmation view
        $confirmationDetails = [
            'id' => $order->id,
            'user_email' => $order->email,
            'subtotal' => $order->subtotal,
            'delivery_fee' => $order->delivery_fee,
            'total' => $order->total,
            'payment_method' => $order->payment_method,
            'delivery_name' => $order->full_name,
            'delivery_address' => [
                'address' => $order->delivery_address,
                'city' => $order->city,
                'zip_code' => $order->zip_code,
            ],
            // Eager load items for confirmation page
            'items' => $order->items->map(function($item) {
                return [
                    'name' => $item->product_name,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                ];
            })->toArray(),
        ];

        return view('order-confirmation', ['order' => (object) $confirmationDetails]);
    }
}
