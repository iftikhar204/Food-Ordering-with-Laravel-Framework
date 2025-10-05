<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class FoodController extends Controller
{
    // Mock Product Data (replace with database interaction)
    private $products = [
        ['id' => 1, 'name' => 'Classic Burger', 'description' => 'Juicy beef patty, fresh lettuce, tomato, cheese, and our special sauce.', 'price' => 12.99, 'image' => 'https://placehold.co/600x400/FFC107/343A40?text=Burger', 'category' => 'Burgers'],
        ['id' => 2, 'name' => 'Pepperoni Pizza', 'description' => 'Crispy crust, rich tomato sauce, melted mozzarella, and spicy pepperoni.', 'price' => 18.50, 'image' => 'https://placehold.co/600x400/28A745/FFF?text=Pizza', 'category' => 'Pizzas'],
        ['id' => 3, 'name' => 'Creamy Alfredo Pasta', 'description' => 'Fettuccine pasta in a rich, creamy Alfredo sauce with grilled chicken.', 'price' => 15.00, 'image' => 'https://placehold.co/600x400/007BFF/FFF?text=Pasta', 'category' => 'Pastas'],
        ['id' => 4, 'name' => 'Burger Deluxe', 'description' => 'Gourmet beef patty, crispy bacon, caramelized onions, cheddar, and our signature sauce.', 'price' => 14.99, 'image' => 'https://placehold.co/600x400/FFC107/343A40?text=Burger+Deluxe', 'category' => 'Burgers'],
        ['id' => 5, 'name' => 'Margherita Pizza', 'description' => 'Classic Italian pizza with fresh mozzarella, basil, and tomato sauce.', 'price' => 16.00, 'image' => 'https://placehold.co/600x400/28A745/FFF?text=Margherita+Pizza', 'category' => 'Pizzas'],
        ['id' => 6, 'name' => 'Spaghetti Bolognese', 'description' => 'Hearty meat sauce slowly simmered with herbs, served over spaghetti.', 'price' => 13.50, 'image' => 'https://placehold.co/600x400/007BFF/FFF?text=Spaghetti+Bolognese', 'category' => 'Pastas'],
        ['id' => 7, 'name' => 'Chocolate Lava Cake', 'description' => 'Warm, rich chocolate cake with a molten center, served with vanilla ice cream.', 'price' => 8.00, 'image' => 'https://placehold.co/600x400/DC3545/FFF?text=Chocolate+Cake', 'category' => 'Desserts'],
        ['id' => 8, 'name' => 'Iced Coffee', 'description' => 'Refreshing cold brew coffee served over ice with a splash of milk.', 'price' => 4.50, 'image' => 'https://placehold.co/600x400/17A2B8/FFF?text=Iced+Coffee', 'category' => 'Drinks'],
        ['id' => 9, 'name' => 'Mediterranean Veggie Wrap', 'description' => 'Grilled vegetables, feta cheese, and hummus wrapped in a warm tortilla.', 'price' => 10.00, 'image' => 'https://placehold.co/600x400/6C757D/FFF?text=Veggie+Wrap', 'category' => 'Burgers'], // Added to Burgers for demo
    ];

    public function home()
    {
        // Get 3 random products as featured
        $featuredProducts = array_slice($this->products, 0, 3); // Get first 3 for simplicity
        Session::put('cart_count', count(Session::get('cart', []))); // Update cart count for nav
        return view('home', compact('featuredProducts'));
    }

    public function menu(Request $request)
    {
        $category = $request->query('category', 'all');
        $products = $this->products;

        if ($category !== 'all') {
            $products = array_filter($products, function($product) use ($category) {
                return $product['category'] === $category;
            });
        }
        Session::put('cart_count', count(Session::get('cart', []))); // Update cart count for nav
        return view('menu', compact('products'));
    }

    public function contact()
    {
        Session::put('cart_count', count(Session::get('cart', []))); // Update cart count for nav
        return view('contact');
    }

    public function submitContactForm(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // In a real app, you would send an email here or save to a database.
        // Example: Mail::to('admin@foodiedelight.com')->send(new ContactMail($request->all()));

        return redirect()->route('contact')->with('success', 'Your message has been sent successfully!');
    }
}
