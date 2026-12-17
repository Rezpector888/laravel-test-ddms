<?php

namespace App\Services;

use App\Models\Tools;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Validation\ValidationException;

class ToolsService
{
    /**
     * @return Collection<int, Tools>
     */
    public function all(): Collection
    {
        return Tools::query()
            ->with('category:id,name')
            ->orderBy('name')
            ->orderBy('code')
            ->get(['id', 'code', 'name', 'category_id', 'is_active']);
    }

    /**
     * @param  array{code: string, name: string, category_id: string, is_active: bool|int|string}  $attributes
     */
    public function save(Tools $tool, array $attributes): void
    {
        try {
            $tool->fill($attributes)->save();
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['code' => 'Kode peralatan sudah digunakan.']);
        }
    }
}
