<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = ['question_sv', 'answer_sv', 'question_en', 'answer_en', 'sort', 'published'];

    protected function casts(): array
    {
        return ['published' => 'boolean'];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('published', true)->orderBy('sort');
    }

    public function question(): string
    {
        return app()->getLocale() === 'sv' ? $this->question_sv : $this->question_en;
    }

    public function answer(): string
    {
        return app()->getLocale() === 'sv' ? $this->answer_sv : $this->answer_en;
    }
}
