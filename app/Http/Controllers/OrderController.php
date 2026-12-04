<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::user()->isAdmin) {
            return back();
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $orders = $user->orders()->with('product')->latest('date')->get();

        return view('orders.index', ['compras' => $orders]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store($p_id)
    {
        if (Auth::user()->isAdmin) {
            return back();
        }

        $client = Auth::user();

        $order = new Order();
        $order->client_id = $client->id;
        $order->product_id = $p_id;
        $order->date = now();
        
        $order->save();

        return redirect(route('orders.index'));
    }
}
