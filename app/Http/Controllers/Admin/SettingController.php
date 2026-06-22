<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function edit()
    {
        $setting = Setting::first();

        if (!$setting) {

            $setting = Setting::create([
                'site_name' => 'Cold Tech'
            ]);
        }

        return view(
            'admin.settings.edit',
            compact('setting')
        );
    }

    public function update(Request $request)
    {
        $setting = Setting::first();


        if ($request->has('cod_enabled')) {
            $setting->cod_enabled = 1;
        } else {
            $setting->cod_enabled = 0;
        }

        if (!$setting) {

            $setting = Setting::create();
        }

        if ($request->hasFile('logo')) {

            if ($setting->logo) {

                Storage::disk('public')
                    ->delete($setting->logo);
            }

            $setting->logo =
                $request->file('logo')
                    ->store('settings', 'public');
        }

        if ($request->hasFile('hero_image')) {

            if ($setting->hero_image) {

                Storage::disk('public')
                    ->delete($setting->hero_image);
            }

            $setting->hero_image =
                $request->file('hero_image')
                    ->store('settings', 'public');
        }

        $setting->site_name = $request->site_name;

        $setting->hero_title = $request->hero_title;

        $setting->hero_subtitle = $request->hero_subtitle;

        $setting->footer_text = $request->footer_text;

        $setting->cod_enabled = $request->has('cod_enabled') ? 1 : 0;

        $setting->phone = $request->phone;

        $setting->email = $request->email;

        $setting->whatsapp = $request->whatsapp;

        $setting->hero_button_url = $request->hero_button_url;

        $setting->save();

        return back()
            ->with(
                'success',
                'Settings Updated Successfully'
            );
    }
}