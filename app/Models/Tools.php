<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable('code', 'name', 'is_active', 'category_id')]
class Tools extends Model
{
    use HasUuids, SoftDeletes;

    /**
     * @return BelongsTo<Categories, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Categories::class)->withTrashed();
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
