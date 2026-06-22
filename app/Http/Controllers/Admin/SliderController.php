<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::latest()->paginate(10);

        return view(
            'admin.sliders.index',
            compact('sliders')
        );
    }

    public function create()
    {
        return view('admin.sliders.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([

            'title' => 'nullable',

            'subtitle' => 'nullable',

            'image' => 'required|image',

            'button_text' => 'nullable',

            'button_url' => 'nullable',

            'sort_order' => 'nullable',

            'status' => 'nullable'
        ]);

        $data['image'] =
            $request->file('image')
                ->store('sliders', 'public');

        $data['status'] =
            $request->status ? 1 : 0;

        Slider::create($data);

        return redirect()
            ->route('sliders.index')
            ->with(
                'success',
                'Slider Created'
            );
    }

    public function edit(Slider $slider)
    {
        return view(
            'admin.sliders.edit',
            compact('slider')
        );
    }

    public function update(
        Request $request,
        Slider $slider
    ) {

        $data = $request->validate([

            'title' => 'nullable',

            'subtitle' => 'nullable',

            'image' => 'nullable|image',

            'button_text' => 'nullable',

            'button_url' => 'nullable',

            'sort_order' => 'nullable',

            'status' => 'nullable'
        ]);

        if ($request->hasFile('image')) {

            Storage::disk('public')
                ->delete($slider->image);

            $data['image'] =
                $request->file('image')
                    ->store('sliders', 'public');
        }

        $data['status'] =
            $request->status ? 1 : 0;

        $slider->update($data);

        return redirect()
            ->route('sliders.index')
            ->with(
                'success',
                'Slider Updated'
            );
    }

    public function destroy(Slider $slider)
    {
        Storage::disk('public')
            ->delete($slider->image);

        $slider->delete();

        return back()
            ->with(
                'success',
                'Slider Deleted'
            );
    }
}