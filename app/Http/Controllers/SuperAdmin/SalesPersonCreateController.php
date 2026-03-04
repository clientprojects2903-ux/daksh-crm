<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class SalesPersonCreateController extends Controller
{
    
    public function index()
{
    $managers = User::where('role', 'sales')
        ->latest()
        ->get();

    return view('superadmin.indexSales', compact('managers'));
}
    
    public function create()
    {
        return view('superadmin.createSalesPerson');
    }
    
    
    // store the values
    public function store(Request $request)
{
    // ✅ Validation
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'nullable|email|max:255',
        'mobile' => 'required|digits:10|unique:users,phone',
        'joined_on' => 'nullable|date',
        'experience' => 'nullable|numeric',
        'age' => 'nullable|numeric',
        'gender' => 'nullable|string',
        'address' => 'nullable|string',
        'comments' => 'nullable|string',
    ]);

    try {

        DB::beginTransaction();

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->mobile,
            'password' => Hash::make('123456789'), // temp password
            'role' => 'sales',
            'status' => 1,

            'joined_on' => $request->joined_on,
            'experience' => $request->experience,
            'age' => $request->age,
            'gender' => $request->gender,
            'address' => $request->address,
            'comments' => $request->comments,
        ]);

        DB::commit();

        return redirect()->back()->with('success', 'Sales Manager added successfully');

    } catch (\Exception $e) {

        DB::rollBack();

        return redirect()->back()
            ->withInput()
            ->with('error', 'Something went wrong. Please try again');
            // agar exact error dikhana ho (dev only):
            // ->with('error', $e->getMessage());
    }
}



public function toggleStatus($id)
{
    try {

        $manager = User::findOrFail($id);

        // Toggle Status
        $manager->status = $manager->status == 1 ? 0 : 1;
        $manager->save();

        return redirect()->back()->with('success', 'Manager status updated successfully');

    } catch (\Exception $e) {

        return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());

    }
}
}