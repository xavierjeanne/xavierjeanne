<div>
    <livewire:themes.list-theme />
    @if (!$isEditing)
        <div class="flex justify-end mt-5 mb-5">
            <flux:button wire:click="create" variant="danger">
                {{ __('Ajouter un nouveau thème') }}
            </flux:button>
        </div>
    @else
        <div class="rounded-lg shadow p-6 mb-6">
            <h3 class="text-lg font-semibold mb-4">{{ $themeId ? __('Editer le thème') : __('Ajouter un nouveau thème') }}</h3>
            <form wire:submit.prevent="save" class="space-y-4">
                <div>
                    <flux:input wire:model="name" :label="__('Nom')" type="text" required />
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <flux:button variant="danger" type="submit">
                        {{ __('Sauvegarder') }}
                    </flux:button>
                </div>
            </form>
        </div>
    @endif
</div>
