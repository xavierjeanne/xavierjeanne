<div class="space-y-6">
    @if (count($articles) > 0)
        @foreach ($articles as $article)
            <div class=" rounded-lg shadow p-6">
                <div class="flex justify-between items-start gap-4">
                    <div class="flex items-start gap-4">
                        @if ($article->image_url)
                            <img src="{{ Storage::url($article->image_url) }}" alt="{{ $article->title }}" class="w-16 h-16 rounded object-cover">
                        @endif
                        <div>
                            <h3 class="text-lg font-semibold">{{ $article->title }}</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $article->description }}</p>
                            @if ($article->theme)
                                <p class="mt-1 text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ $article->theme->name }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <flux:button wire:click="editArticle({{ $article->id }})" variant="filled">
                            {{ __('Editer') }}
                        </flux:button>
                        <flux:button
                            wire:click="deleteArticle({{ $article->id }})"
                            wire:confirm="Êtes-vous sûr de vouloir effacer cet article : {{ $article->title }} ?"
                            variant="primary">
                            {{ __('Effacer') }}
                        </flux:button>

                    </div>
                </div>

            </div>

        @endforeach
    @else
        <div class="rounded-lg shadow p-6 text-center">
            <p class="text-gray-600 dark:text-gray-400">{{ __('Aucun article, ajoutez votre premier!') }}</p>
        </div>
    @endif
</div>
