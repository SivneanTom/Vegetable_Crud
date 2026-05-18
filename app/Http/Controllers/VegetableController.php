<?php

namespace App\Http\Controllers;

use App\Models\Vegetable;
use Illuminate\Http\Request;

class VegetableController extends Controller
{
    public function index()
    {
        $vegetables = Vegetable::all();
        return view('vegetables.index', compact('vegetables'));
    }

    public function create()
    {
        return view('vegetables.create');
    }

    public function store(Request $request)
    {
        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
        }

        Vegetable::create([
            'name' => $request->name,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'image' => $imageName
        ]);

        return redirect()->route('vegetables.index');
    }

    public function edit($id)
    {
        $vegetable = Vegetable::find($id);
        return view('vegetables.edit', compact('vegetable'));
    }

    public function update(Request $request, $id)
    {
        $vegetable = Vegetable::find($id);

        $imageName = $vegetable->image;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
        }

        $vegetable->update([
            'name' => $request->name,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'image' => $imageName
        ]);

        return redirect()->route('vegetables.index');
    }

    public function destroy($id)
    {
        $vegetable = Vegetable::find($id);

        // delete image file (optional but good)
        if ($vegetable->image && file_exists(public_path('images/' . $vegetable->image))) {
            unlink(public_path('images/' . $vegetable->image));
        }

        $vegetable->delete();

        return redirect()->route('vegetables.index');
    }
}