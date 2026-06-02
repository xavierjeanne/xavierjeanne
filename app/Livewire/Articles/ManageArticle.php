<?php

namespace App\Livewire\Articles;

use App\Models\Article;
use App\Models\Theme;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Mews\Purifier\Facades\Purifier;



class ManageArticle extends Component
{
    use WithFileUploads;

    public $themes = [];

    // Form properties
    public $articleId = null;
    public $title = '';
    public $description = '';
    public $sort = null;
    public $image_url = null;
    public $content = '';
    public $theme_id = null;
    public $isEditing = false;

    protected $listeners = ['editArticle' => 'edit'];

    public function mount()
    {
        $this->themes = Theme::orderBy('name')->get();
    }

    public function create()
    {
        $this->resetForm();
        $this->isEditing = true;

        $this->dispatch('ckeditor-set-content', componentId: $this->getId(), content: $this->content);
    }

    public function edit($articleId)
    {
        $this->resetForm();

        $article = Article::with('theme')->findOrFail($articleId);

        $this->articleId = $article->id;
        $this->title = $article->title;
        $this->description = $article->description;
        $this->sort = $article->sort;
        $this->image_url = $article->image_url;
        $this->content =  Purifier::clean($article->content);
        $this->theme_id = $article->theme_id;

        $this->isEditing = true;

        $this->dispatch('ckeditor-set-content', componentId: $this->getId(), content: $this->content);
    }

    public function save()
    {
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'sort' => 'required|integer|min:0',
            'content' => 'required|string',
            'theme_id' => 'required|exists:themes,id',
        ];

        if ($this->image_url && !is_string($this->image_url)) {
            $rules['image_url'] = ['nullable', 'mimes:jpg,jpeg,png,webp,gif', 'max:2048'];
        } else {
            $rules['image_url'] = ['required'];
        }

        $this->validate($rules);


        if ($this->articleId) {
            // Update existing article
            $article = Article::findOrFail($this->articleId);
            $eventName = 'article-updated';
        } else {
            // Create new article
            $article = new Article();
            $eventName = 'article-added';
        }

        $article->title = $this->title;
        $article->description = $this->description;
        $article->sort = $this->sort;
        $article->content = Purifier::clean($this->content);
        $article->theme_id = (int) $this->theme_id;

        if ($this->image_url && !is_string($this->image_url)) {
            $filename = $this->title . '.' . $this->image_url->getClientOriginalExtension();
            $this->image_url->storeAs('articles', $filename, 'public');
            $article->image_url = 'articles/' . $filename;
        } elseif (is_string($this->image_url)) {
            $article->image_url = $this->image_url;
        }

        $article->save();

        $this->resetForm();
        $this->isEditing = false;

        // Dispatch events for the list component to refresh
        $this->dispatch($eventName);
        $this->dispatch('articleAdded');
        $this->dispatch('articleUpdated');
    }



    private function resetForm()
    {
        $this->articleId = null;
        $this->title = '';
        $this->description = '';
        $this->sort = null;
        $this->image_url = '';
        $this->content = '';
        $this->theme_id = null;
    }

    public function deleteImageUrl(): void
    {
        if (! $this->articleId) {
            $this->image_url = null;

            return;
        }

        $article = Article::findOrFail($this->articleId);

        if ($article->image_url) {
            if (Storage::disk('public')->exists($article->image_url)) {
                Storage::disk('public')->delete($article->image_url);
            }

            $article->image_url = null;
            $article->save();

            $this->image_url = null;
        }
    }

    public function render()
    {
        return view('livewire.articles.manage-article');
    }
}
