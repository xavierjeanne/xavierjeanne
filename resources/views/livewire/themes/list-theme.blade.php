<div class="space-y-6">
    @if (count($themes) > 0)
        @foreach ($themes as $theme)
            <div class=" rounded-lg shadow p-6">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-lg font-semibold">{{ $theme->name }}</h3>

                    </div>
                    <div class="flex space-x-2">
                        <flux:button wire:click="editTheme({{ $theme->id }})" variant="filled">
                            {{ __('Editer') }}
                        </flux:button>
                        <flux:button
                            wire:click="deleteTheme({{ $theme->id }})"
                            wire:confirm="Êtes-vous sûr de vouloir effacer ce thème : {{ $theme->name }} ?"
                            variant="primary">
                            {{ __('Effacer') }}
                        </flux:button>

                    </div>
                </div>

            </div>

        @endforeach
    @else
        <div class="rounded-lg shadow p-6 text-center">
            <p class="text-gray-600 dark:text-gray-400">{{ __('Aucun thème, ajoutez votre premier!') }}</p>
        </div>
    @endif
</div>
