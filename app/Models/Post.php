<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'posts_table';

    protected $fillable = [
        'title',
        'content',
        'category_id',
        'categoryName',
        'time',
    ];

    protected $casts = [
        'time' => 'date',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function getCategoryNameAttribute(?string $value): ?string
    {
        if ($value !== null) {
            return $value;
        }

        if ($this->relationLoaded('category')) {
            return $this->category?->name;
        }

        return $this->category?->name;
    }
}
