<?php

namespace App\Http\Controllers\SalesManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Customer;
use Illuminate\Support\Str;


class ServiceController extends Controller
{
    public function index()
    {

        // All customers fetch
        $service = Service::with('customer')->latest()->get();

        // View me pass
        return view('salesmanager.services.index', compact('service'));
    }
    
    
    public function show()
    {
        
        $customers = Customer::orderBy('name', 'asc')->get();
        
        // View me pass
        return view('salesmanager.services.add',compact('customers'));
    }
    
public function store(Request $request)
{
    try {

        // Validation
        $request->validate([
            'customer_id' => 'required|exists:customers,customer_id',
            'technician' => 'required|string|max:255',
            'description' => 'nullable|string',
            'next_due_date' => 'nullable|date',
            'km_recorded' => 'nullable|numeric'
        ]);

        // ✅ Unique Service ID Generate
        do {
            $serviceId = 'DASER' . date('dmY') . strtoupper(Str::random(4));
        } while (Service::where('service_id', $serviceId)->exists());

        // ✅ Create Service
        Service::create([
            'service_id' => $serviceId,
            'customer_id' => $request->customer_id,
            'technician' => $request->technician,
            'description' => $request->description,
            'next_due_date' => $request->next_due_date,
            'km_recorded' => $request->km_recorded,
            'status' => 1
        ]);

        return redirect()
            ->route('sales.service')
            ->with('success', 'Service record added successfully');

    } catch (\Exception $e) {

        return redirect()
            ->back()
            ->with('error', $e->getMessage());
    }
}

    
 



public function edit($id)
{
    // Customer find karo ID se
    $service = Service::findOrFail($id);

    // Edit view me data pass karo
    return view('salesmanager.services.edit', compact('service'));
}

public function update(Request $request, $id)
{
    try {

        // Find Service
        $service = Service::findOrFail($id);

        // Validation
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'technician' => 'required|string|max:255',
            'description' => 'nullable|string',
            'next_due_date' => 'nullable|date',
            'km_recorded' => 'nullable|numeric',
            'status' => 'nullable|in:0,1'
        ]);

        $service->update([
            'customer_id' => $request->customer_id,
            'technician' => $request->technician,
            'description' => $request->description,
            'next_due_date' => $request->next_due_date,
            'km_recorded' => $request->km_recorded,
            'status' => $request->status ?? $service->status
        ]);

        return redirect()
            ->back()
            ->with('success', 'Service record updated successfully');

    } catch (\Exception $e) {

        return redirect()
            ->back()
            ->with('error', $e->getMessage());
    }
}



public function toggleStatus($id)
{
    try {

        $service = Service::findOrFail($id);

        // Toggle Status
        $service->status = $service->status == 1 ? 0 : 1;
        $service->save();

        return redirect()->back()->with('success', 'Service status updated successfully');

    } catch (\Exception $e) {

        return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());

    }
}


public function destroy($id)
{
    try {

        $service = Service::findOrFail($id);
        $service->delete();

        return redirect()
            ->route('sales.customers')
            ->with('success', 'Service Record deleted successfully');

    } catch (\Exception $e) {

        return redirect()
            ->route('sales.customers')
            ->with('error', $e->getMessage());
    }
}

}