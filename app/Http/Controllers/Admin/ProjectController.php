<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->get();
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'category' => 'required',
            'images' => 'required|array|min:1',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'client' => 'nullable|max:255',
            'description' => 'required',
            'site_links' => 'nullable|string',
            'features' => 'nullable|string|max:5000',
            'started_at' => 'nullable|date',
            'duration' => 'nullable|string|max:100',
        ]);

        $baseData = $request->except('images', 'site_links', 'features');
        $baseData['features'] = $this->parseFeatures($request->input('features'));
        $siteLinks = $this->parseSiteLinks($request->input('site_links'));
        $createdCount = 0;

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $fileName = time() . '_' . uniqid() . '_' . $image->getClientOriginalName();
                $image->move(public_path('assets/images/portfolio'), $fileName);
                $imagePath = 'assets/images/portfolio/' . $fileName;

                Project::create(array_merge($baseData, [
                    'image' => $imagePath,
                    'images' => [$imagePath],
                    'site_links' => $siteLinks,
                ]));

                $createdCount++;
            }
        }

        return redirect()->route('admin.projects.index')->with('success', $createdCount . ' projet(s) ajouté(s) avec succès !');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'title' => 'required|max:255',
            'category' => 'required',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'description' => 'required',
            'site_links' => 'nullable|string',
            'features' => 'nullable|string|max:5000',
            'started_at' => 'nullable|date',
            'duration' => 'nullable|string|max:100',
        ]);

        $data = $request->all();
        $data['features'] = $this->parseFeatures($request->input('features'));

        $existingImages = is_array($project->images) ? $project->images : [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $fileName = time() . '_' . uniqid() . '_' . $image->getClientOriginalName();
                $image->move(public_path('assets/images/portfolio'), $fileName);
                $existingImages[] = 'assets/images/portfolio/' . $fileName;
            }
        }
        if (!empty($existingImages) && empty($project->image)) {
            $data['image'] = $existingImages[0];
        }
        $data['images'] = $existingImages;
        $data['site_links'] = $this->parseSiteLinks($request->input('site_links'));

        $project->update($data);

        return redirect()->route('admin.projects.index')->with('success', 'Projet mis à jour !');
    }

    public function destroy(Project $project)
    {
        if (File::exists(public_path($project->image))) {
            File::delete(public_path($project->image));
        }
        if (is_array($project->images)) {
            foreach ($project->images as $imagePath) {
                if (File::exists(public_path($imagePath))) {
                    File::delete(public_path($imagePath));
                }
            }
        }
        $project->delete();
        return redirect()->route('admin.projects.index')->with('success', 'Projet supprimé.');
    }

    private function parseSiteLinks(?string $siteLinks): array
    {
        if (!$siteLinks) {
            return [];
        }

        return collect(preg_split('/\r\n|\r|\n/', $siteLinks))
            ->map(fn ($link) => trim($link))
            ->filter()
            ->values()
            ->all();
    }

    private function parseFeatures(?string $features): array
    {
        if (!$features) {
            return [];
        }

        return collect(preg_split('/\r\n|\r|\n/', $features))
            ->map(fn ($feature) => trim($feature))
            ->filter()
            ->values()
            ->all();
    }
}