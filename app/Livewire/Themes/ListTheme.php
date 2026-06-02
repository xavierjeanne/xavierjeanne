<?php

namespace App\Livewire\Themes;

use App\Models\Theme;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class ListTheme extends Component
{
    public $themes = [];

    protected $listeners = [
        'themeAdded' => 'refreshThemes',
        'themeUpdated' => 'refreshThemes',
        'themeDeleted' => 'refreshThemes'
    ];

    public function mount()
    {
        $this->refreshThemes();
    }

    public function refreshThemes()
    {
        $this->themes = Theme::orderBy('name', 'desc')
            ->get();
    }

    public function editTheme($themeId)
    {
        $this->dispatch('editTheme', themeId: $themeId);
    }

    public function deleteTheme($themeId)
    {
        $theme = Theme::findOrFail($themeId);
        $theme->delete();

        $this->refreshThemes();
        $this->dispatch('theme-deleted');
    }

    public function render()
    {
        return view('livewire.themes.list-theme');
    }
}
