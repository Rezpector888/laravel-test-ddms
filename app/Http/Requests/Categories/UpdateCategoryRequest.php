<?php

namespace App\Http\Requests\Categories;

use Illuminate\Contracts\Validation\Validator;

class UpdateCategoryRequest extends StoreCategoryRequest
{
    protected function failedValidation(Validator $validator): void
    {
        $this->errorBag = 'updateCategory-'.$this->route('category')->getKey();

        parent::failedValidation($validator);
    }
}
