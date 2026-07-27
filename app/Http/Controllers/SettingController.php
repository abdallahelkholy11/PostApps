<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        $Settings = Setting::first();
        return view('settings.edit', compact('Settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'sitename'  => ['required', 'string'],
            'facebook'  => ['required', 'url'],
            'youtube'   => ['required', 'url'],
            'linkedin'  => ['required', 'url'],
            'instagram' => ['required', 'url'],
            'about_us'  => ['required', 'string', 'max:1000'],
        ]);

        $data = Setting::first();

        if (!$data) {
            $data = new Setting();
        }

        $data->sitename  = $request->sitename;
        $data->facebook  = $request->facebook;
        $data->youtube   = $request->youtube;
        $data->linkedin  = $request->linkedin;
        $data->instagram = $request->instagram;
        $data->about_us  = nl2br($request->about_us) ;

        $data->save();

        return back()->with('success', 'Settings updated successfully ✅');
    }
           
}