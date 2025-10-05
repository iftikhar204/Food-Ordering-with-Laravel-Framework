<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class CartController extends Controller
{
    private $deliveryFee = 5.00;

    private function findProduct($productId)
    {
        return Product::find($productId);
    }

    private function updateCartCount()
    {
        $cart = Session::get('cart', []);
        $totalItems = 0;
        foreach ($cart as $item) {
            $totalItems += $item['quantity'];
        }
        Session::put('cart_count', $totalItems);
    }

    public function addToCart(Request $request)
    {
        $productId = $request->input('product_id');
        $quantity = (int) $request->input('quantity', 1);

        $product = $this->findProduct($productId);

        if (!$product || $quantity <= 0) {
            return back()->with('error', 'Invalid product or quantity.');
        }

        $cart = Session::get('cart', []);
        $found = false;

        foreach ($cart as &$item) {
            if ($item['id'] == $product->id) {
                $item['quantity'] += $quantity;
                $found = true;
                break;
            }
        }
        unset($item);

        if (!$found) {
            $cart[] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'image' => $product->image,
            ];
        }

        Session::put('cart', $cart);
        $this->updateCartCount();

        return back()->with('success', $product->name . ' added to cart!');
    }

    public function updateCartQuantity(Request $request)
    {
        $productId = $request->input('product_id');
        $action = $request->input('action');

        $cart = Session::get('cart', []);
        $message = 'Cart updated.';

        foreach ($cart as $key => &$item) {
            if ($item['id'] == $productId) {
                if ($action === 'increase') {
                    $item['quantity']++;
                    $message = 'Quantity increased successfully!';
                } elseif ($action === 'decrease') {
                    if ($item['quantity'] > 1) {
                        $item['quantity']--;
                        $message = 'Quantity decreased successfully!';
                    } else {
                        unset($cart[$key]);
                        $message = 'Item removed from cart.';
                    }
                }
                break;
            }
        }
        unset($item);

        $cart = array_values($cart);
        Session::put('cart', $cart);
        $this->updateCartCount();

        return redirect()->route('cart')->with('success', $message);
    }

    public function removeFromCart(Request $request)
    {
        $productId = $request->input('product_id');
        $cart = Session::get('cart', []);

        $cart = array_filter($cart, fn($item) => $item['id'] != $productId);

        $cart = array_values($cart);
        Session::put('cart', $cart);
        $this->updateCartCount();

        return redirect()->route('cart')->with('success', 'Item removed from cart.');
    }

    public function cart()
    {
        $cartItems = Session::get('cart', []);
        $subtotal = collect($cartItems)->sum(fn($item) => $item['price'] * $item['quantity']);
        $total = $subtotal + $this->deliveryFee;

        $this->updateCartCount();

        return view('cart', [
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'deliveryFee' => $this->deliveryFee,
            'total' => $total
        ]);
    }

    public function checkout()
    {
        $cartItems = Session::get('cart', []);
        if (empty($cartItems)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        $subtotal = collect($cartItems)->sum(fn($item) => $item['price'] * $item['quantity']);
        $total = $subtotal + $this->deliveryFee;

        $user = Auth::user() ?? (object)[
            'name' => '', 'email' => '', 'phone' => '',
            'address' => '', 'city' => '', 'zip_code' => ''
        ];

        $this->updateCartCount();

        return view('checkout', [
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'deliveryFee' => $this->deliveryFee,
            'total' => $total,
            'user' => $user,
        ]);
    }

    public function placeOrder(Request $request)
    {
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
            $rules['cardNumber'] = 'required|string|digits_between:13,16';
            $rules['expiryDate'] = 'required|string|regex:/^(0[1-9]|1[0-2])\/\d{2}$/';
            $rules['cvv'] = 'required|string|digits_between:3,4';
        }

        $request->validate($rules);

        $cartItems = Session::get('cart', []);
        if (empty($cartItems)) {
            return redirect()->route('checkout')->with('error', 'Your cart is empty.');
        }

        $subtotal = collect($cartItems)->sum(fn($item) => $item['price'] * $item['quantity']);
        $total = $subtotal + $this->deliveryFee;

        try {
            $order = Order::create([
                'user_id' => Auth::id(),
                'full_name' => $request->input('fullName'),
                'email' => $request->input('email'),
                'phone' => $request->input('phone'),
                'delivery_address' => $request->input('address'),
                'city' => $request->input('city'),
                'zip_code' => $request->input('zip'),
                'subtotal' => $subtotal,
                'delivery_fee' => $this->deliveryFee,
                'total' => $total,
                'payment_method' => $request->input('paymentMethod'),
                'status' => 'pending',
                'card_number_last_four' => $request->input('paymentMethod') === 'credit' ? substr($request->input('cardNumber'), -4) : null,
                'card_expiry_date' => $request->input('paymentMethod') === 'credit' ? $request->input('expiryDate') : null,
                'card_cvv_hash' => $request->input('paymentMethod') === 'credit' ? Hash::make($request->input('cvv')) : null,
            ]);

            foreach ($cartItems as $item) {
                $product = Product::find($item['id']);
                if (!$product) continue;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                ]);
            }

            Session::forget('cart');
            $this->updateCartCount();

            return redirect()->route('order.confirmation', ['order' => $order->id])
                ->with('success', 'Your order has been placed successfully!');
        } catch (\Exception $e) {
            Log::error('Order placement failed: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back()->with('error', 'There was an error placing your order. Please try again.');
        }
    }

    public function orderConfirmation($orderId)
    {
        $order = Order::with('items')->find($orderId);

        if (!$order) {
            return redirect()->route('home')->with('error', 'Order not found.');
        }

        $this->updateCartCount();

        return view('order-confirmation', compact('order'));
    }

    public function showOrders()
    {
        $orders = Order::with('items')->latest()->get();
        $this->updateCartCount();

        return view('orders.index', compact('orders'));
    }

    public function cancelOrder(Order $order)
    {
        if ($order->status === 'pending') {
            $order->status = 'cancelled';
            $order->save();
            return redirect()->back()->with('success', 'Order #' . $order->id . ' has been cancelled.');
        }

        return redirect()->back()->with('error', 'This order cannot be cancelled as its status is ' . ucfirst($order->status) . '.');
    }

    public function deleteOrder(Order $order)
    {
        if ($order->status === 'cancelled') {
            $order->items()->delete();
            $order->delete();
            return redirect()->back()->with('success', 'Order #' . $order->id . ' has been deleted.');
        }

        return redirect()->back()->with('error', 'Only cancelled orders can be deleted.');
    }
}
