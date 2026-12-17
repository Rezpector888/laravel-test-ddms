<?php

namespace App\Http\Controllers;

use App\Http\Requests\Categories\StoreCategoryRequest;
use App\Http\Requests\Categories\UpdateCategoryRequest;
use App\Models\Categories;
use App\Services\CategoriesService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CategoriesController extends Controller
{
    public function __construct(private readonly CategoriesService $categories) {}

    public function index(): View
    {
        return view('categories.index', [
            'categories' => $this->categories->all(),
        ]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $category = $this->categories->create($request->validated());

        return to_route('categories.index')->with('createdCategoryName', $category->name);
    }

    public function update(UpdateCategoryRequest $request, Categories $category): RedirectResponse
    {
        $this->categories->save($category, $request->validated());

        return to_route('categories.index')->with('updatedCategoryName', $category->name);
    }

    public function destroy(Categories $category): RedirectResponse
    {
        $category->delete();

        return to_route('categories.index')->with('deletedCategoryName', $category->name);
    }
}
