<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\PayinGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Services\PayIn\PayInGatewayFactory;
use App\Services\PayinGatewayManager;

class PayinGatewayController extends Controller
{
    protected $gatewayManager;

    public function __construct(PayinGatewayManager $gatewayManager)
    {
        $this->gatewayManager = $gatewayManager;
    }
    /**
     * Display gateway management page
     */
    public function index()
    {
        Log::info('Accessing payin gateway index page');

        $gateways = PayinGateway::latest()->paginate(10);
        $stats = [
            'total_gateways' => PayinGateway::count(),
            'active_gateways' => PayinGateway::where('is_active', true)->count(),
            'inactive_gateways' => PayinGateway::where('is_active', false)->count(),
        ];

        Log::info('Gateway stats loaded', $stats);

        return view('backend.payin-gateways.index', compact('gateways', 'stats'));
    }

    /**
     * Show form to create new gateway
     */
    public function create()
    {
        Log::info('Accessing gateway creation form');
        return view('backend.payin-gateways.create');
    }

    /**
     * Store new gateway
     */
    public function store(Request $request)
    {
        Log::info('Attempting to create a new payin gateway');
        $request->merge([
            'is_active' =>$request->boolean('is_active')
        ]);
        Log::debug('Request data', $request->all());

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'code' => 'required|numeric|unique:payin_gateways,code',
            'api_endpoint' => 'required|url',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            Log::warning('Validation failed while creating gateway', $validator->errors()->toArray());
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $gateway = PayinGateway::create($request->all());

        Log::info('Gateway created successfully', ['id' => $gateway->id]);

        return redirect()->route('backend.payin.gateways.index')
            ->with('success', 'Gateway created successfully');
    }

    /**
     * Show form to edit gateway
     */
    public function edit($id)
    {
        Log::info('Attempting to edit gateway', ['id' => $id]);

        $gateway = PayinGateway::findOrFail($id);

        Log::info('Accessing edit form for gateway', ['id' => $gateway->id]);
        return response()->json([
            'success' => true,
            'gateway' => $gateway
        ]);
    }

    /**
     * Update gateway
     */
    public function update(Request $request, $id)
    {
        log::info('Received request to update gateway', [
            'id' => $id,
            'input' => $request->all()
        ]);

        $gateway = PayinGateway::findOrFail($id);
        
        Log::info('Attempting to update gateway', [
            'id' => $gateway->id
        ]);

        // Convert string '0'/'1' to proper boolean values
        $request->merge([
            'is_active' =>$request->boolean('is_active')
        ]);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:payin_gateways,code,' . $gateway->id,
            'api_endpoint' => 'required|url',
            'is_active' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            Log::warning('Validation failed while updating gateway', $validator->errors()->toArray());
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $gateway->update($request->all());

        Log::info('Gateway updated successfully', [
            'id' => $gateway->id,
            'is_active' => $gateway->is_active
        ]);

        return redirect()->route('backend.payin.gateways.index')
            ->with('success', 'Gateway updated successfully');
    }

    /**
     * Set gateway as default (AJAX)
     */
    public function setDefault($id)
    {
        $gateway = PayinGateway::findOrFail($id);
        Log::info('Attempting to set default gateway', ['id' => $gateway->id]);

        try {
            $this->gatewayManager->setDefault($gateway);
            Log::info('Gateway set as default successfully', ['id' => $gateway->id]);
            return response()->json([
                'success' => true,
                'message' => 'Gateway set as default successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to set default gateway', [
                'id' => $gateway->id,
                'error' => $e->getMessage()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to set default gateway: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle gateway status (AJAX)
     */
    public function toggleStatus($id, $status)
    {
        log::info('Received request to toggle gateway status', [
            'id' => $id,
            'input' => $status
        ]);
        $gateway = PayinGateway::findOrFail($id);
        $activate = $status;
        Log::info('Toggling gateway status', [
            'id' => $gateway->id,
            'requested_status' => $activate
        ]);

        try {
            $this->gatewayManager->setActive($gateway, $activate);
            Log::info("Gateway status changed", [
                'id' => $gateway->id,
                'is_active' => $gateway->is_active
            ]);

            $status = $activate ? 'activated' : 'deactivated';
            return redirect()->route('backend.payin.gateways.index')
                ->with('success', "Gateway {$status} successfully");
        } catch (\Exception $e) {
            Log::error('Failed to toggle gateway status', [
                'id' => $gateway->id,
                'error' => $e->getMessage()
            ]);
            return redirect()->route('backend.payin.gateways.index')
                ->with('error', 'Failed to toggle gateway status: ' . $e->getMessage());
        }
    }

    public function destroy($id){
        $gateway = PayinGateway::findOrFail($id);
        
        Log::info('Attempting to delete gateway', ['id' => $gateway->id]);

        if ($gateway->is_default) {
            Log::warning('Attempt to delete default gateway', ['id' => $gateway->id]);
            return redirect()->back()
                ->with('error', 'Cannot delete default gateway');
        }

        $gateway->delete();

        Log::info('Gateway deleted successfully', ['id' => $gateway->id]);

        return redirect()->route('backend.payin.gateways.index')
            ->with('success', 'Gateway deleted successfully');
    }
}
