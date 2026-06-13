<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class AdminProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }

        $projects = $query->latest()->paginate(10)->withQueryString();

        // Get distinct categories and years for dropdown filters
        $categories = Project::select('category')->distinct()->orderBy('category')->pluck('category');
        $years = Project::select('year')->distinct()->orderBy('year', 'desc')->pluck('year');

        return view('admin.projects.index', [
            'projects' => $projects,
            'categories' => $categories,
            'years' => $years,
            'search' => $request->query('search'),
            'selectedCategory' => $request->query('category'),
            'selectedYear' => $request->query('year'),
        ]);
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'year' => 'required|string|max:10',
            'description' => 'required|string',
            'tech_stack' => 'nullable|string|max:255',
        ]);

        Project::create($validated);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project created successfully.');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'year' => 'required|string|max:10',
            'description' => 'required|string',
            'tech_stack' => 'nullable|string|max:255',
        ]);

        $project->update($validated);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project deleted successfully.');
    }
}
