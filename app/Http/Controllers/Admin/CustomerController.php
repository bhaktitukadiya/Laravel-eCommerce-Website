<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $perPage = in_array((int)$request->per_page, [10, 25, 50, 100]) ? (int)$request->per_page : 10;

        $query = User::role('Customer')->withCount('orders');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->has('status') && $request->status !== null && $request->status !== '') {
            $query->where('status', $request->status);
        }

        $customers = $query->latest()->paginate($perPage)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $customer)
    {
        $customer->load(['orders' => function ($q) {
            $q->latest();
        }, 'orders.items']);

        $totalSpent = $customer->orders()->sum('grand_total');

        return view('admin.customers.show', compact('customer', 'totalSpent'));
    }

    public function toggleStatus(User $customer)
    {
        $customer->update([
            'status' => !$customer->status,
        ]);

        $statusText = $customer->status ? 'activated' : 'deactivated';

        return back()->with('success', "Customer account {$statusText} successfully.");
    }

    public function destroy(User $customer)
    {
        $customer->delete();

        return redirect()->route('admin.customers.index')->with('success', 'Customer account deleted successfully.');
    }
}
