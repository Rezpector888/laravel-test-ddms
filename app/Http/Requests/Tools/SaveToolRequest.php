<?php

namespace App\Http\Requests\Tools;

use App\Models\Categories;
use App\Models\Tools;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;
use Illuminate\Validation\Rules\Unique;

class SaveToolRequest extends FormRequest
{
    /**
     * @return array<string, list<string|Exists|Unique>>
     */
    public function rules(): array
    {
        /** @var Tools|null $tool */
        $tool = $this->route('tool');
        $codeRule = Rule::unique(Tools::class, 'code')->withoutTrashed();
        $categoryRule = Rule::exists(Categories::class, 'id');

        if ($tool) {
            $codeRule->ignore($tool);
        }

        if (! $tool || $this->input('category_id') !== $tool->category_id) {
            $categoryRule->whereNull('deleted_at');
        }

        return [
            'code' => ['bail', 'required', 'string', 'max:255', $codeRule],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['bail', 'required', 'uuid', $categoryRule],
            'is_active' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max.string' => ':attribute maksimal :max karakter.',
            'code.unique' => 'Kode peralatan sudah digunakan.',
            'category_id.uuid' => 'Pilih kategori yang valid.',
            'category_id.exists' => 'Kategori yang dipilih sudah tidak tersedia.',
            'is_active.boolean' => 'Pilih status aktif atau nonaktif.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'code' => 'Kode',
            'name' => 'Nama',
            'category_id' => 'Kategori',
            'is_active' => 'Status',
        ];
    }
}
