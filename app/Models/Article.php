<?php

namespace App\Models;

use App\Models\Theme;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'sort',
        'image_url',
        'content',
        'theme_id',
    ];


    /**
     * Get the theme that owns the article.
     */
    public function theme(): BelongsTo
    {
        return $this->belongsTo(Theme::class);
    }
}
