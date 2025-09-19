<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    private $offertes = [
        'of12872' => [
            'offertenummer' => 'of12872',
            'klant' => 'Van Meer Solutions',
            'bedrag' => 1500.50
        ],
        'of10632' => [
            'offertenummer' => 'of10632',
            'klant' => 'Groene vingers',
            'bedrag' => 1200.00
        ],
        'of28003' => [
            'offertenummer' => 'of28003',
            'klant' => "Mario's pizza",
            'bedrag' => 2500.75
        ],
        'of10891' => [
            'offertenummer' => 'of10891',
            'klant' => 'Blauwwater Consulting',
            'bedrag' => 1750.00
        ]
    ];

    public function index()
    {
        return view('invoices.index', ['offertes' => $this->offertes]);
    }

    public function show($id)
    {
        if (!isset($this->offertes[$id])) {
            abort(404, 'Offerte niet gevonden');
        }

        $offerte = $this->offertes[$id];
        return view('invoices.show', ['offerte' => $offerte]);
    }

    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}