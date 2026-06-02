<?php

namespace App\Livewire\Articles;

use App\Models\Article;
use Livewire\Component;

class ListArticle extends Component
{
    public $articles = [];

    protected $listeners = [
        'articleAdded' => 'refreshArticles',
        'articleUpdated' => 'refreshArticles',
        'articleDeleted' => 'refreshArticles'
    ];

    public function mount()
    {
        $this->refreshArticles();
    }

    public function refreshArticles()
    {
        $this->articles = Article::with('theme')
            ->orderBy('title', 'desc')
            ->get();
    }

    public function editArticle($articleId)
    {
        $this->dispatch('editArticle', articleId: $articleId);
    }

    public function deleteArticle($articleId)
    {
        $article = Article::findOrFail($articleId);
        $article->delete();

        $this->refreshArticles();
        $this->dispatch('article-deleted');
    }

    public function render()
    {
        return view('livewire.articles.list-article');
    }
}
