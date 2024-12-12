<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\Gate;

class SettingController extends Controller
{
    public function edit(Request $request)
    {
        if (!Gate::allows('create', \App\Models\User::class)) {
            if ( $request->is('api/*')  ) {
                return response()->json([
                    'status' => false,
                    'message' => 'You are not authorized to update settings.'
                ], 422);
            } else {
                return redirect()->back()->with('error', 'You are not authorized to add change Settings');
            }
        }
        $settings = \App\Models\Setting::orderBy('id', 'ASC')->get(['key', 'value']);
        if ( $request->is('api/*')  ) {
            return response()->json([
                'data' => $settings->toArray(), 
                'status' => true
            ], 200);
        } else {
            return Inertia::render('Setting/Edit', compact('settings'));
        }
    }

    public function update(Request $request)
    {
        foreach ($request->all() as $key => $value) {
            $filename = null;
            if ($request->hasFile($key)){
                $name = now()->timestamp.".{$value->getClientOriginalName()}";
                $filename = $value->storeAs('images/setting', $name, 'public');
            }
            \App\Models\Setting::where('key', $key)->update(['value' => $request->hasFile($key) ? $filename : $value]);
             
        }
        
        if ( $request->is('api/*')  ) {
            return response()->json([
                'message' => 'Settings Updated', 
                'status' => true
            ], 200);
        } else {
            return Redirect::route('setting.edit');
        }
    }
}
