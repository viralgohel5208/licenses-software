<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function switchLang(Request $request)
    {
        $request->validate([
            'lang' => 'required|in:en,es'
        ]);
        
        Session::put('locale', $request->lang);
        
        return redirect()->back();
    }
}