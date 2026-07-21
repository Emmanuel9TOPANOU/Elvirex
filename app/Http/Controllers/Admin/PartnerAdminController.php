<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner; // Conservé pour ne pas casser votre base de données existante
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PartnerAdminController extends Controller
{
    /**
     * Liste des émissions.
     */
    public function index()
    {
        $emissions = Partner::latest()->get();
        return view('admin.partners.index', compact('emissions'));
    }

    /**
     * Formulaire de création.
     */
    public function create()
    {
        return view('admin.partners.create');
    }

    /**
     * Enregistrement d'une nouvelle émission.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'category' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'description' => 'required',
        ]);

        $data = $request->all();

        // GÉNÉRATION DU SLUG
        $data['slug'] = Str::slug($request->name) . '-' . time();

        if ($request->hasFile('image')) {
            $fileName = time() . '_' . $request->image->getClientOriginalName();
            $request->image->move(public_path('assets/images/partners'), $fileName);
            $data['image'] = 'assets/images/partners/' . $fileName;
        }

        $data['images'] = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $fileName = time() . '_' . uniqid() . '_' . $image->getClientOriginalName();
                $image->move(public_path('assets/images/partners'), $fileName);
                $data['images'][] = 'assets/images/partners/' . $fileName;
            }
        }

        Partner::create($data);

        return redirect()->route('admin.partners.index')->with('success', 'Émission ajoutée avec succès !');
    }

    /**
     * Formulaire d'édition.
     */
    public function edit(Partner $partner)
    {
        return view('admin.partners.edit', compact('partner'));
    }

    /**
     * Mise à jour de l'émission.
     */
    public function update(Request $request, Partner $partner)
    {
        $request->validate([
            'name' => 'required|max:255',
            'category' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'description' => 'required',
        ]);

        $data = $request->all();

        $data['slug'] = Str::slug($request->name) . '-' . time();

        if ($request->hasFile('image')) {
            if ($partner->image && File::exists(public_path($partner->image))) {
                File::delete(public_path($partner->image));
            }
            
            $fileName = time() . '_' . $request->image->getClientOriginalName();
            $request->image->move(public_path('assets/images/partners'), $fileName);
            $data['image'] = 'assets/images/partners/' . $fileName;
        }

        $existingImages = is_array($partner->images) ? $partner->images : [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $fileName = time() . '_' . uniqid() . '_' . $image->getClientOriginalName();
                $image->move(public_path('assets/images/partners'), $fileName);
                $existingImages[] = 'assets/images/partners/' . $fileName;
            }
        }
        $data['images'] = $existingImages;

        $partner->update($data);

        return redirect()->route('admin.partners.index')->with('success', 'Émission mise à jour !');
    }

    /**
     * Suppression de l'émission.
     */
    public function destroy(Partner $partner)
    {
        if ($partner->image && File::exists(public_path($partner->image))) {
            File::delete(public_path($partner->image));
        }

        $partner->delete();

        return redirect()->route('admin.partners.index')->with('success', 'Émission supprimée avec succès.');
    }
}