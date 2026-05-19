<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Recipe::query()
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        if ($request->filled('q')) {
            $searchTerm = $request->string('q')->toString();
            $query->where(function ($builder) use ($searchTerm) {
                $builder
                    ->where('title', 'like', "%{$searchTerm}%")
                    ->orWhere('description', 'like', "%{$searchTerm}%")
                    ->orWhere('category', 'like', "%{$searchTerm}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->string('category')->toString());
        }

        $recipes = $query->latest()->paginate(12);

        return response()->json($recipes);
    }

    public function show(Recipe $recipe): JsonResponse
    {
        $recipe->load([
            'reviews' => fn ($query) => $query->latest(),
        ])->loadAvg('reviews', 'rating');

        return response()->json($recipe);
    }

    public function categories(): JsonResponse
    {
        $categories = Recipe::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return response()->json($categories);
    }
}
