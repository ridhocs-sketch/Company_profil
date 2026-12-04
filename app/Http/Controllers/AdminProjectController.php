<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminProjectController extends Controller
{
    public function index()
    {
        $projects = Product::latest()->get();
        return view('admin.project.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.project.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|string|max:100',
            'description' => 'required|string',
            'rating' => 'nullable|numeric|min:0|max:5',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $fileName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('img'), $fileName);
            $imagePath = 'img/' . $fileName;
        }

        Product::create([
            'name' => $request->name,
            'category' => $request->category,
            'price' => $request->price,
            'description' => $request->description,
            'image' => $imagePath,
            'rating' => $request->rating ?? 5.0,
        ]);

        return redirect()->route('projects.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $project = Product::findOrFail($id);
        return view('admin.project.edit', compact('project'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|string|max:100',
            'description' => 'required|string',
            'rating' => 'nullable|numeric|min:0|max:5',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $project = Product::findOrFail($id);
        $imagePath = $project->image;

        if ($request->hasFile('image')) {
            // if ($project->image && file_exists(public_path($project->image))) {
            //     unlink(public_path($project->image));
            // }

            $fileName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('img'), $fileName);
            $imagePath = 'img/' . $fileName;
        }

        $project->update([
            'name' => $request->name,
            'category' => $request->category,
            'price' => $request->price,
            'description' => $request->description,
            'image' => $imagePath,
            'rating' => $request->rating ?? $project->rating,
        ]);

        return redirect()->route('projects.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $project = Product::findOrFail($id);

        // if ($project->image && file_exists(public_path($project->image))) {
        //     unlink(public_path($project->image));
        // }

        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Menu berhasil dihapus.');
    }

    public function exportPdf()
    {
        $projects = Product::latest()->get();

        $pdf = Pdf::loadView('admin.project.pdf', compact('projects'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-data-menu.pdf');
    }
}