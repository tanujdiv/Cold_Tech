<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tax;
use Illuminate\Http\Request;

class TaxController extends Controller
{
    public function index()
    {
        $taxes = Tax::latest()->get();

        return view(
            'admin.taxes.index',
            compact('taxes')
        );
    }

    public function create()
    {
        return view(
            'admin.taxes.create'
        );
    }

    public function store(Request $request)
    {
        $request->validate([

            'name' => 'required',

            'type' => 'required',

            'value' => 'required|numeric'
        ]);

        Tax::create(
            $request->all()
        );

        return redirect()
            ->route('taxes.index');
    }

    public function destroy(Tax $tax)
    {
        $tax->delete();

        return back();
    }

    public function edit(Tax $tax)
    {
        return view(
            'admin.taxes.edit',
            compact('tax')
        );
    }

    public function update(
        Request $request,
        Tax $tax
    ) {

        $request->validate([

            'name' => 'required',

            'type' => 'required',

            'value' => 'required|numeric',

            'status' => 'required'
        ]);

        $tax->update([

            'name' => $request->name,

            'type' => $request->type,

            'value' => $request->value,

            'status' => $request->status
        ]);

        return redirect()
            ->route('taxes.index')
            ->with(
                'success',
                'Charge Updated Successfully'
            );
    }
}