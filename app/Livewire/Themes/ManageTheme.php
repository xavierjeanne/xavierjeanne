<?php

namespace App\Livewire\Themes;

use App\Models\Theme;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class ManageTheme extends Component
{
    public $themes = [];

    // Form properties
    public $themeId = null;
    public $name = '';


    public $isEditing = false;

    protected $listeners = ['editTheme' => 'edit'];

    public function mount()
    {
        $this->themes = Theme::all();
    }

    public function create()
    {
        $this->resetForm();
        $this->isEditing = true;
    }

    public function edit($themeId)
    {
        $this->resetForm();

        $theme = Theme::findOrFail($themeId);

        $this->themeId = $theme->id;
        $this->name = $theme->name;
        $this->isEditing = true;
    }


    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',

        ]);

        if ($this->themeId) {
            // Update existing theme
            $theme = Theme::findOrFail($this->themeId);
            $eventName = 'theme-updated';
        } else {
            // Create new theme
            $theme = new Theme();
            $eventName = 'theme-added';
        }

        $theme->name = $this->name;
        $theme->save();


        $this->resetForm();
        $this->isEditing = false;

        // Dispatch events for the list component to refresh
        $this->dispatch($eventName);
        $this->dispatch('themeAdded');
        $this->dispatch('themeUpdated');
    }



    private function resetForm()
    {
        $this->themeId = null;
        $this->name = '';
    }

    public function render()
    {
        return view('livewire.themes.manage-theme');
    }
}
