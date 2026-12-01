<x-filament-panels::page>
    <div class="fi-page-subheading">Manage branding, public contact details, social profiles, search defaults, and approved integrations from one place.</div>

    <form wire:submit="save" class="space-y-6">
        {{ $this->form }}

        <div class="flex justify-end">
            <x-filament::button type="submit" size="lg" icon="heroicon-o-check">
                Save website settings
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
