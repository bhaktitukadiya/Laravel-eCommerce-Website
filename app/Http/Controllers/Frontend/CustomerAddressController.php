<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerAddressController extends Controller
{
    /**
     * Display a listing of the customer's saved addresses.
     */
    public function index()
    {
        UserAddress::ensureTableExists();

        $user = Auth::user();
        $addresses = UserAddress::where('user_id', $user->id)
            ->orderByDesc('is_default')
            ->latest()
            ->get();

        return view('frontend.account.addresses.index', compact('user', 'addresses'));
    }

    /**
     * Store a newly created address in storage.
     */
    public function store(Request $request)
    {
        UserAddress::ensureTableExists();

        $user = Auth::user();

        $request->validate([
            'label'        => 'nullable|string|max:50',
            'custom_label' => 'nullable|string|max:50',
            'name'         => 'required|string|max:255',
            'email'        => 'nullable|email|max:255',
            'phone'        => 'required|string|max:20',
            'address'      => 'required|string|max:500',
            'city'         => 'required|string|max:100',
            'state'        => 'nullable|string|max:100',
            'zip'          => 'nullable|string|max:20',
            'country'      => 'nullable|string|max:100',
        ]);

        $hasExistingAddresses = UserAddress::where('user_id', $user->id)->exists();
        $isDefault = $request->boolean('is_default') || !$hasExistingAddresses;

        if ($isDefault) {
            UserAddress::where('user_id', $user->id)->update(['is_default' => false]);
        }

        $label = $request->input('label', 'Home');
        if (($label === 'Other' || empty($label)) && $request->filled('custom_label')) {
            $label = trim($request->input('custom_label'));
        }

        $address = UserAddress::create([
            'user_id'    => $user->id,
            'label'      => $label ?: 'Other',
            'name'       => $request->name,
            'email'      => $request->input('email', $user->email),
            'phone'      => $request->phone,
            'address'    => $request->address,
            'city'       => $request->city,
            'state'      => $request->state,
            'zip'        => $request->zip,
            'country'    => $request->input('country', 'India'),
            'is_default' => $isDefault,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'New address saved successfully.',
                'address' => $address,
            ]);
        }

        return back()->with('success', 'New address added to your address book.');
    }

    /**
     * Update the specified address in storage.
     */
    public function update(Request $request, $address)
    {
        UserAddress::ensureTableExists();

        $addressModel = ($address instanceof UserAddress)
            ? $address
            : UserAddress::where('user_id', Auth::id())->findOrFail($address);

        if ($addressModel->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $request->validate([
            'label'        => 'nullable|string|max:50',
            'custom_label' => 'nullable|string|max:50',
            'name'         => 'required|string|max:255',
            'email'        => 'nullable|email|max:255',
            'phone'        => 'required|string|max:20',
            'address'      => 'required|string|max:500',
            'city'         => 'required|string|max:100',
            'state'        => 'nullable|string|max:100',
            'zip'          => 'nullable|string|max:20',
            'country'      => 'nullable|string|max:100',
        ]);

        $isDefault = $request->boolean('is_default');

        if ($isDefault) {
            UserAddress::where('user_id', Auth::id())->where('id', '!=', $addressModel->id)->update(['is_default' => false]);
        }

        $label = $request->input('label', $addressModel->label);
        if (($label === 'Other' || empty($label)) && $request->filled('custom_label')) {
            $label = trim($request->input('custom_label'));
        }

        $addressModel->update([
            'label'      => $label ?: 'Other',
            'name'       => $request->name,
            'email'      => $request->input('email', $addressModel->email),
            'phone'      => $request->phone,
            'address'    => $request->address,
            'city'       => $request->city,
            'state'      => $request->state,
            'zip'        => $request->zip,
            'country'    => $request->input('country', $addressModel->country),
            'is_default' => $isDefault ? true : $addressModel->is_default,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Address details updated successfully.',
                'address' => $addressModel,
            ]);
        }

        return back()->with('success', 'Address details updated successfully.');
    }

    /**
     * Set the given address as default.
     */
    public function setDefault($address)
    {
        UserAddress::ensureTableExists();

        $addressModel = ($address instanceof UserAddress)
            ? $address
            : UserAddress::where('user_id', Auth::id())->findOrFail($address);

        if ($addressModel->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        UserAddress::where('user_id', Auth::id())->update(['is_default' => false]);
        $addressModel->update(['is_default' => true]);

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Default shipping address updated.',
                'address' => $addressModel,
            ]);
        }

        return back()->with('success', 'Default shipping address updated successfully.');
    }

    /**
     * Remove the specified address from storage.
     */
    public function destroy($address)
    {
        UserAddress::ensureTableExists();

        $addressModel = ($address instanceof UserAddress)
            ? $address
            : UserAddress::where('user_id', Auth::id())->findOrFail($address);

        if ($addressModel->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $wasDefault = $addressModel->is_default;
        $addressModel->delete();

        // If default address was deleted, promote another address to default
        if ($wasDefault) {
            $nextAddress = UserAddress::where('user_id', Auth::id())->latest()->first();
            if ($nextAddress) {
                $nextAddress->update(['is_default' => true]);
            }
        }

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Address removed from your address book.',
            ]);
        }

        return back()->with('success', 'Address removed successfully.');
    }
}
