<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    public function index()
    {
        $profile = CompanyProfile::first();
        return view('admin.company_profile.index', compact('profile'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'description' => 'required|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'address' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $fileName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('img'), $fileName);
            $imagePath = 'img/' . $fileName;
        }

        CompanyProfile::create([
            'company_name' => $request->company_name,
            'tagline' => $request->tagline,
            'description' => $request->description,
            'vision' => $request->vision,
            'mission' => $request->mission,
            'address' => $request->address,
            'email' => $request->email,
            'phone' => $request->phone,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.company-profile.index')->with('success', 'Profil perusahaan berhasil disimpan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'description' => 'required|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'address' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $profile = CompanyProfile::findOrFail($id);
        $imagePath = $profile->image;

        if ($request->hasFile('image')) {
            $fileName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('img'), $fileName);
            $imagePath = 'img/' . $fileName;
        }

        $profile->update([
            'company_name' => $request->company_name,
            'tagline' => $request->tagline,
            'description' => $request->description,
            'vision' => $request->vision,
            'mission' => $request->mission,
            'address' => $request->address,
            'email' => $request->email,
            'phone' => $request->phone,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.company-profile.index')->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $profile = CompanyProfile::findOrFail($id);
        $profile->delete();

        return redirect()->route('admin.company-profile.index')->with('success', 'Profil perusahaan berhasil dihapus.');
    }
}