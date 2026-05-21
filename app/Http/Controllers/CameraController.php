<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Camera;

class CameraController extends Controller
{
   public function index()
    {
        $cameras = Camera::all();
        return view('cameras.index', compact('cameras'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'stream_url' => 'required'
        ]);

        Camera::create([
            'name' => $request->name,
            'stream_url' => $request->stream_url,
            'status' => 'online'
        ]);

        return redirect()->back();

    }
      public function destroy($id)
    {
       Camera::find($id)->delete();

       return redirect()->back();
    }
}