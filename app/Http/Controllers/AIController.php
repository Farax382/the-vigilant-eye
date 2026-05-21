<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AIController extends Controller
{
    public function recognize(Request $request)
    {
        $request->validate([
            'image' => 'required|image'
        ]);

        // Send image to AI backend
        $response = Http::attach(
            'image',
            file_get_contents($request->file('image')),
            $request->file('image')->getClientOriginalName()
        )->post('http://127.0.0.1:5000/upload');

        $result = $response->json();

        return view('ai-result', compact('result'));
    }
}
