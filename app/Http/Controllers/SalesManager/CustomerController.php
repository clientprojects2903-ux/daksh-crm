<?php

namespace App\Http\Controllers\SalesManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;


class CustomerController extends Controller
{
    public function index()
    {
        // All customers fetch
        $customers = Customer::latest()->get();

        // View me pass
        return view('salesmanager.customers.index', compact('customers'));
    }
    
    
    public function show()
    {
        // View me pass
        return view('salesmanager.customers.add');
    }
    
public function store(Request $request)
{
    try {

        // Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'customer_adhar_no' => 'nullable|string|max:20',
            'model_name' => 'nullable|string|max:255',
            'model_brand_name' => 'nullable|string|max:255',
            'model_colour' => 'nullable|string|max:100',
            'engine_no' => 'nullable|string|max:100',
            'chassi_no' => 'nullable|string|max:100',
            'battery_serial_code' => 'nullable|string|max:100',
            'controller_number' => 'nullable|string|max:100',
            'purchase_date' => 'nullable|date',
            'under_warranty' => 'nullable|in:0,1',
            'total_km_covered' => 'nullable|numeric',
            'address' => 'nullable|string'
        ]);
        
         do {
            $customerId = 'DACUS' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));
        } while (Customer::where('customer_id', $customerId)->exists());

        Customer::create([
            'customer_id' => $customerId,
            'name' => $request->name,
            'mobile' => $request->mobile,
            'email' => $request->email,
            'address' => $request->address,
            'customer_adhar_no' => $request->customer_adhar_no,
            'model_name' => $request->model_name,
            'model_brand_name' => $request->model_brand_name,
            'model_colour' => $request->model_colour,
            'engine_no' => $request->engine_no,
            'chassi_no' => $request->chassi_no,
            'battery_serial_code' => $request->battery_serial_code,
            'controller_number' => $request->controller_number,
            'purchase_date' => $request->purchase_date,
            'under_warranty' => $request->under_warranty ?? 0,
            'total_km_covered' => $request->total_km_covered,
            'status' => 1
        ]);

        // ✅ Redirect to Index Page
        return redirect()
            ->route('sales.customers')
            ->with('success', 'Customer added successfully');

    } catch (\Exception $e) {

        return redirect()
            ->route('sales.customers')
            ->with('error', $e->getMessage());
    }

}



public function edit($id)
{
    // Customer find karo ID se
    $customer = Customer::findOrFail($id);

    // Edit view me data pass karo
    return view('salesmanager.customers.edit', compact('customer'));
}


public function toggleStatus($id)
{
    try {

        $customers = Customer::findOrFail($id);

        // Toggle Status
        $customers->status = $customers->status == 1 ? 0 : 1;
        $customers->save();

        return redirect()->back()->with('success', 'Customer status updated successfully');

    } catch (\Exception $e) {

        return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());

    }
}


public function destroy($id)
{
    try {

        $customer = Customer::findOrFail($id);
        $customer->delete();

        return redirect()
            ->route('sales.customers')
            ->with('success', 'Customer deleted successfully');

    } catch (\Exception $e) {

        return redirect()
            ->route('sales.customers')
            ->with('error', $e->getMessage());
    }
}

}