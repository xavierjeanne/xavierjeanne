<?php

use App\Livewire\Settings\Profile;
use App\Livewire\Settings\Password;
use App\Livewire\Skills\ManageSkill;
use App\Livewire\Settings\Appearance;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Livewire\Formations\ManageFormation;
use App\Livewire\Experiences\ManageExperience;
use App\Livewire\Realisations\ManageRealisation;
use App\Livewire\Articles\ManageArticle;
use App\Livewire\Themes\ManageTheme;

Route::get('/', [HomeController::class,'index'])->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
    Route::get('formations', ManageFormation::class)->name('formations');
    Route::get('experiences', ManageExperience::class)->name('experiences');
    Route::get('skills', ManageSkill::class)->name('skills');
    Route::get('realisations', ManageRealisation::class)->name('realisations');
    Route::get('articles', ManageArticle::class)->name('articles');
    Route::get('themes', ManageTheme::class)->name('themes');
});

require __DIR__.'/auth.php';
