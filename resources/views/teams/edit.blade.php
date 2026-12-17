<x-layout>
    <x-slot name="title">{{ __('Edit Team') }}</x-slot>

    <div class="max-w-2xl mx-auto px-4 py-8">
        <div
            class="bg-surface border border-line rounded-xl shadow-sm overflow-hidden transition-colors">

            <!-- Header Bar -->
            <div
                class="flex items-center justify-between p-4 border-b border-line bg-surface-muted/50">

                <a href="{{ route('teams.show', $team->id) }}"
                    class="inline-flex items-center gap-2 text-xs font-semibold text-ink-secondary hover:text-accent-hover transition-colors">
                    <i class="fa-solid fa-chevron-left"></i>
                    <span>{{ __('Back') }}</span>
                </a>

                <h1 class="text-base font-bold text-ink">
                    {{ __('Edit Team') }}
                </h1>

                <div class="w-8"></div>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('teams.update', $team->id) }}" class="p-6 space-y-6">

                @csrf
                @method('PUT')

                <!-- Section: Team Details -->
                <div class="space-y-4">

                    <div
                        class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-ink-muted pb-1 border-b border-line">
                        <i class="fa-solid fa-users text-accent"></i>
                        <span>{{ __('Team Details') }}</span>
                    </div>

                    <!-- Team Name -->
                    <x-inputs.text id="name" name="name" :label="__('Team Name')" :placeholder="__('e.g. Algorix FC')"
                        :value="old('name', $team->name)" />

                    <!-- Sport -->
                    <x-inputs.select id="sport" name="sport" :label="__('Sport')" :options="[
                        'football' => __('Football'),
                        'basketball' => __('Basketball'),
                        'volleyball' => __('Volleyball'),
                    ]" :value="old('sport', $team->sport)" />

                    <!-- Description -->
                    <x-inputs.text-area id="description" name="description" :label="__('Description')"
                        :placeholder="__('Tell players a little about your team...')" :value="old('description', $team->description)" />

                </div>

                <!-- Section: Location & Capacity -->
                <div class="space-y-4 pt-2">

                    <div
                        class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-ink-muted pb-1 border-b border-line">
                        <i class="fa-solid fa-location-dot text-accent"></i>
                        <span>{{ __('Location & Capacity') }}</span>
                    </div>

                    <!-- City -->
                    <x-inputs.text id="city" name="city" :label="__('City')" :placeholder="__('e.g. Thessaloniki')"
                        :value="old('city', $team->city)" />

                    <!-- Maximum Members -->
                    <x-inputs.text id="max_members" name="max_members" :label="__('Maximum Members')" type="number"
                        placeholder="e.g. 15" :value="old('max_members', $team->max_members)" />

                    <p class="text-xs text-ink-muted">
                        {{ __('Leave the maximum members field empty if your team has no member limit.') }}
                    </p>

                </div>

                <!-- Submit Button -->
                <div class="pt-4 border-t border-line">

                    <button type="submit"
                        class="w-full py-2.5 px-4 bg-primary hover:bg-primary-hover active:bg-primary-pressed text-on-primary text-sm font-semibold rounded-xl transition-all shadow-sm focus:outline-none focus:ring-2 focus:ring-accent/50 cursor-pointer">
                        {{ __('Save Changes') }}
                    </button>

                </div>

            </form>
        </div>
    </div>
</x-layout>
