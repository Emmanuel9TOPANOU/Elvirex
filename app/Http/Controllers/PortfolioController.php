<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $projects = Project::latest()->get();

        return view('portfolio', compact('projects'));
    }

    public function show(Project $project): View
    {
        return view('project-detail', compact('project'));
    }
}