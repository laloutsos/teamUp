@props(['heading' => 'Looking for a rival?', 'subheading' => 'Discover your Capabilities'])

<section class="container mx-auto my-6 px-4">
    <div
        class="bg-gradient-to-r from-banner to-banner-end text-on-banner rounded-2xl p-6 flex items-center justify-between flex-col md:flex-row gap-4 shadow-lg border border-accent-line">
        <div class="text-center md:text-left">
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-on-banner">{{ __($heading) }}</h2>
            <p class="text-banner-muted text-sm sm:text-base mt-1 font-medium"> {{ __($subheading) }} </p>
        </div>

        <div class="shrink-0">
            <x-button-link url="/games/create" icon="edit">{{ __('Organize a game') }}</x-button-link>
        </div>
    </div>
</section>
