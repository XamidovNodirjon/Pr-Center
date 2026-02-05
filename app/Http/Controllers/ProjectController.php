<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $categoryId = $request->query('category');
        $currentCategory = null;

        $projects = \App\Models\Project::with('category');

        if ($categoryId) {
            $projects->where('category_id', $categoryId);
            $currentCategory = \App\Models\Category::find($categoryId);
        }

        $projects = $projects->latest()->paginate(12);
        $categories = \App\Models\Category::all();

        return view('projects.index', compact('projects', 'categories', 'currentCategory'));
    }
}
