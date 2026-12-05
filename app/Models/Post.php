<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
   
    protected $fillable = ['content','title','image','published_at'];
protected $casts = ['published_at' => 'datetime',];
    public function Category():BelongsTo{
        return $this->belongsTo(Category::class);
    }
     public function User():BelongsTo{
        return $this->belongsTo(User::class);
    }
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $query->when($term, function ($q) use ($term) {
            $q->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('content', 'like', "%{$term}%");
            });
        });
        
}
}