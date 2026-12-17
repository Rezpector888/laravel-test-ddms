<?php

namespace App\Http\Controllers;

use App\Http\Requests\Tools\SaveToolRequest;
use App\Http\Resources\ToolResource;
use App\Models\Tools;
use App\Services\CategoriesService;
use App\Services\ToolsService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ToolsController extends Controller
{
    public function __construct(private readonly ToolsService $tools) {}

    public function index(CategoriesService $categories): View
    {
        return view('tools.index', ['categories' => $categories->all()]);
    }

    public function data(): AnonymousResourceCollection
    {
        return ToolResource::collection($this->tools->all());
    }

    public function store(SaveToolRequest $request): JsonResponse
    {
        $this->tools->save(new Tools, $request->validated());

        return response()->json(['message' => 'Peralatan berhasil ditambahkan.'], 201);
    }

    public function update(SaveToolRequest $request, Tools $tool): JsonResponse
    {
        $this->tools->save($tool, $request->validated());

        return response()->json(['message' => 'Peralatan berhasil diperbarui.']);
    }

    public function destroy(Tools $tool): JsonResponse
    {
        $tool->delete();

        return response()->json(['message' => 'Peralatan berhasil dihapus.']);
    }
}
