<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInventory_auditRequest;
use App\Http\Requests\UpdateInventory_auditRequest;
use App\Models\Inventory_audit;

class InventoryAuditController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreInventory_auditRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Inventory_audit $inventory_audit)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Inventory_audit $inventory_audit)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateInventory_auditRequest $request, Inventory_audit $inventory_audit)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Inventory_audit $inventory_audit)
    {
        //
    }
}
