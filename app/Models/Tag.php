<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'tag_name',
    ];

    /**
     * このタグに関連付けられたポートフォリオプロジェクトを取得
     *
     * @return BelongsToMany
     */
    public function portfolioProjects(): BelongsToMany
    {
        return $this->belongsToMany(PortfolioProject::class, 'portfolio_project_tag')
            ->withPivot('user_id')
            ->withTimestamps();
    }

    /**
     * タグ名で検索するスコープ
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $tagName
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByName($query, string $tagName)
    {
        return $query->where('tag_name', 'like', "%{$tagName}%");
    }

    /**
     * タグ名のアクセサ（大文字小文字を区別しない検索用）
     *
     * @return string
     */
    public function getTagNameLowerAttribute(): string
    {
        return strtolower($this->tag_name);
    }
}
