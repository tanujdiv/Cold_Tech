<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::latest()
            ->paginate(10);

        return view(
            'admin.coupons.index',
            compact('coupons')
        );
    }

    public function create()
    {
        return view(
            'admin.coupons.create'
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:coupons',
            'type' => 'required',
            'value' => 'required|numeric|min:1',
            'minimum_amount' => 'nullable|numeric',
            'expiry_date' => 'nullable|date'
        ]);

        Coupon::create([

            'code' => strtoupper(
                $request->code
            ),

            'type' => $request->type,

            'value' => $request->value,

            'minimum_amount' =>
                $request->minimum_amount ?? 0,

            'expiry_date' =>
                $request->expiry_date,

            'status' =>
                $request->status ? 1 : 0
        ]);

        return redirect()
            ->route('coupons.index')
            ->with(
                'success',
                'Coupon Created'
            );
    }

    public function edit(Coupon $coupon)
    {
        return view(
            'admin.coupons.edit',
            compact('coupon')
        );
    }

    public function update(
        Request $request,
        Coupon $coupon
    ) {
        $request->validate([
            'code' =>
                'required|unique:coupons,code,' .
                $coupon->id,
            'type' => 'required',
            'value' => 'required|numeric|min:1'
        ]);

        $coupon->update([

            'code' => strtoupper(
                $request->code
            ),

            'type' => $request->type,

            'value' => $request->value,

            'minimum_amount' =>
                $request->minimum_amount ?? 0,

            'expiry_date' =>
                $request->expiry_date,

            'status' =>
                $request->status ? 1 : 0
        ]);

        return redirect()
            ->route('coupons.index')
            ->with(
                'success',
                'Coupon Updated'
            );
    }

    public function destroy(
        Coupon $coupon
    ) {
        $coupon->delete();

        return back()->with(
            'success',
            'Coupon Deleted'
        );
    }
}