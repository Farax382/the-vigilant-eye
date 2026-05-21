<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PersonController extends Controller
{
    /**
     * Display all persons.
     */
    public function index()
    {
        $persons = Person::all();
        return view('persons.index', compact('persons'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('persons.create');
    }

    /**
     * Store person
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'role'        => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'required|image|max:5120',
        ]);

        // -----------------------------
        // 1. Create clean filename
        // -----------------------------
        $filename = strtolower(str_replace(' ', '_', $request->name)) . '.jpg';

        // -----------------------------
        // 2. Store image using name
        // -----------------------------
        $request->file('image')->storeAs(
            'persons',
            $filename,
            'public'
        );

        $imagePath = 'persons/' . $filename;

        // -----------------------------
        // 3. Save person to database
        // -----------------------------
        $person = Person::create([
            'name'       => $request->name,
            'role'       => $request->role,
            'notes'      => $request->description,
            'image_path' => $imagePath,
            'embedding'  => null
        ]);

        // -----------------------------
        // 4. Send image to AI backend
        // -----------------------------
        try {

            Http::attach(
                'image',
                file_get_contents(storage_path('app/public/' . $imagePath)),
                $filename
            )->post('http://127.0.0.1:5000/add-person', [
                'person_id' => $person->id,
                'name'      => $person->name,
                'crime'     => $person->role ?? 'N/A',
            ]);

        } catch (\Exception $e) {

            Log::error('AI Backend Error: ' . $e->getMessage());

        }

        return redirect()->route('persons.index')
            ->with('success', 'Person added successfully!');
    }

    /**
     * Edit form
     */
    public function edit(Person $person)
    {
        return view('persons.edit', compact('person'));
    }

    /**
     * Update person
     */
    public function update(Request $request, Person $person)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'role'        => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|max:5120',
        ]);

        // If new image uploaded
        if ($request->hasFile('image')) {

            // delete old image
            Storage::disk('public')->delete($person->image_path);

            $filename = strtolower(str_replace(' ', '_', $request->name)) . '.jpg';

            $request->file('image')->storeAs(
                'persons',
                $filename,
                'public'
            );

            $person->image_path = 'persons/' . $filename;
        }

        $person->name  = $request->name;
        $person->role  = $request->role;
        $person->notes = $request->description;
        $person->save();

        return redirect()->route('persons.index')
            ->with('success', 'Person updated successfully!');
    }

    /**
     * Delete person
     */
    public function destroy(Person $person)
    {
        // delete image from storage
        Storage::disk('public')->delete($person->image_path);

        $person->delete();

        return redirect()->route('persons.index')
            ->with('success', 'Person deleted successfully!');
    }
}