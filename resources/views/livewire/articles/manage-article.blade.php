<div>
    <livewire:articles.list-article />
    @if (!$isEditing)
        <div class="flex justify-end mt-5 mb-5">
            <flux:button wire:click="create" variant="danger">
                {{ __('Ajouter un nouvel article') }}
            </flux:button>
        </div>
    @else
        <div class="rounded-lg shadow p-6 mb-6">
            <h3 class="text-lg font-semibold mb-4">{{ $articleId ? __('Editer l\'article') : __('Ajouter un nouvel article') }}</h3>

            <form wire:submit.prevent="save" class="space-y-4">
                <div>
                    <flux:input wire:model="title" :label="__('Titre')" type="text" required />
                </div>

                <div>
                    <flux:input wire:model="description" :label="__('Description courte')" type="text" required />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <flux:input wire:model="sort" :label="__('Ordre')" type="number" min="0" required />
                    </div>
                    <div>
                        <flux:input type="file" wire:model="image_url" :label="__('Image')" />
                        @if($image_url && method_exists($image_url, 'temporaryUrl'))
                            <div class="mt-2">
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('Preview') }}</p>
                                <img src="{{ $image_url->temporaryUrl() }}" alt="{{ __('Prévisualisation de l\'image') }}" class="w-20 h-20 object-cover rounded">
                            </div>
                        @elseif($image_url)
                            <div class="mt-2 flex items-center gap-2">
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('Image actuelle') }}</p>
                                <img src="{{ Storage::url($image_url) }}" alt="{{ __('Image actuelle') }}" class="w-20 h-20 object-cover rounded">
                                <flux:button wire:click="deleteImageUrl" variant="danger" size="sm" type="button">
                                    {{ __('Delete') }}
                                </flux:button>
                            </div>
                        @endif
                    </div>
                </div>

                <div>
                    <flux:label :value="__('Thème')" />
                    <select wire:model="theme_id"
                        class="mt-2 mb-5 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100"
                        required>
                        <option value="">{{ __('Sélectionner un thème') }}</option>
                        @foreach ($themes as $theme)
                            <option value="{{ $theme->id }}">{{ $theme->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div wire:ignore>
                    <textarea
                        id="content-editor"
                        data-livewire-id="{{ $this->getId() }}"
                    >{!! $content !!}</textarea>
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
