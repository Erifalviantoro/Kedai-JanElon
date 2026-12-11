<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerManagementController extends Controller
{
    public function index(Request $request)
    {
        $customers = User::where('role', 'pelanggan')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show($id)
    {
        $customer = User::where('role', 'pelanggan')
            ->withCount('orders')
            ->findOrFail($id);

        $orders = $customer->orders()
            ->latest()
            ->paginate(10);

        return view('admin.customers.show', compact(
            'customer',
            'orders'
        ));
         $order = Order::with(['user', 'items'])
        ->findOrFail($id);

    return view('admin.orders.show', compact('order'));
    }
    
}

