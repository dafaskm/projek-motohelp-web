<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    
    public function customerIndex() {
        
        $services = Service::all(); 
        
        
        $activeOrder = Order::where('customer_id', Auth::id())
                            ->whereIn('status', ['pending', 'accepted', 'process'])
                            ->latest()
                            ->first();

        return view('customer.home', compact('services', 'activeOrder'));
    }

    
    public function storeOrder(Request $request) {
        
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'location_address' => 'required|string',
            'problem_description' => 'nullable|string'
        ]);

        
        $service = Service::find($request->service_id);

        
        Order::create([
            'customer_id' => Auth::id(), 
            'service_id' => $request->service_id,
            'location_address' => $request->location_address,
            'problem_description' => $request->problem_description,
            'total_price' => $service->price_estimate, 
            'status' => 'pending' 
        ]);

        return redirect()->back()->with('success', 'Montir sedang dicari...');
    }

    
    public function montirDashboard() {
        
        $incomingOrders = Order::where('status', 'pending')
                                ->with(['customer', 'service'])
                                ->latest()
                                ->get();

        
        $myTask = Order::where('montir_id', Auth::id())
                        ->whereIn('status', ['accepted', 'process'])
                        ->first();

        return view('montir.dashboard', compact('incomingOrders', 'myTask'));
    }

    
    public function acceptOrder($id) {
        $order = Order::findOrFail($id);
        
        
        $order->update([
            'montir_id' => Auth::id(),
            'status' => 'accepted'
        ]);

        return redirect()->back()->with('success', 'Pesanan diterima! Segera menuju lokasi.');
    }

    
    public function completeOrder($id) {
        $order = Order::findOrFail($id);
        
        
        $order->update([
            'status' => 'completed'
        ]);

        return redirect()->back()->with('success', 'Pekerjaan selesai. Saldo bertambah.');
    }
}