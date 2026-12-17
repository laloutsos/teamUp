<div class="pt-3 border-t border-line" x-data="{ showApplicants: false }">

    <button @click="showApplicants = !showApplicants" type="button"
        class="w-full flex items-center justify-between py-1.5 px-3 bg-surface-muted hover:bg-accent-soft rounded-xl transition-colors text-xs font-semibold text-ink-secondary hover:text-accent-hover">
        <div class="flex items-center gap-2">
            <i class="fa-solid fa-users text-accent"></i>

            <span>{{ __('Players') }}</span>

            <span
                class="px-2 py-0.5 text-[11px] font-bold rounded-full bg-surface border border-line text-ink-secondary shadow-2xs">
                {{ $game->applicants->count() }}
            </span>
        </div>

        <i class="fa-solid text-ink-muted transition-transform duration-200"
            :class="showApplicants ? 'fa-chevron-up text-accent' : 'fa-chevron-down'"></i>
    </button>

    <div x-show="showApplicants" x-cloak class="mt-3 space-y-2.5">

        @forelse($game->applicants as $applicant)
            <div
                class="p-3.5 bg-surface-muted/70 border border-line rounded-xl space-y-2.5">

                <!-- Applicant Header & Actions -->
                <div class="flex items-center justify-between gap-3 flex-wrap">

                    <div class="flex items-center gap-2.5">

                        <!-- Initials Avatar -->
                        <div
                            class="w-8 h-8 rounded-xl bg-accent-tint text-accent font-bold text-xs flex items-center justify-center shadow-2xs">
                            {{ strtoupper(substr($applicant->full_name, 0, 1)) }}
                        </div>

                        <div>
                            <h5 class="text-xs font-bold text-ink">
                                {{ $applicant->full_name }}
                            </h5>

                            <p class="text-[10px] text-ink-muted">
                                {{ $applicant->accepted_at ? __('Confirmed player') : __(':name wants to play', ['name' => $applicant->full_name]) }}
                            </p>
                        </div>

                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center gap-1.5">

                        @unless ($applicant->accepted_at)
                            <form method="POST" action="{{ route('applicant.approve', $applicant) }}">
                                @csrf
                                @method('PATCH')
                                <button class="rounded-lg bg-primary px-2.5 py-1 text-xs font-semibold text-on-primary hover:bg-primary-hover">{{ __('Add player') }}</button>
                            </form>
                        @endunless
                        @if ($applicant->resume_path)
                            <a href="{{ asset('storage/' . $applicant->resume_path) }}" target="_blank"
                                class="px-2.5 py-1 bg-surface hover:bg-surface-muted text-ink-secondary border border-line rounded-lg text-[11px] font-medium transition-colors flex items-center gap-1">
                                <i class="fa-solid fa-paperclip text-accent"></i>
                                <span>{{ __('Attachment') }}</span>
                            </a>
                        @endif

                        <a href="mailto:{{ $applicant->contact_email }}?subject=Game%20Application:%20{{ urlencode($game->title) }}"
                            class="px-2.5 py-1 bg-primary hover:bg-primary-hover text-on-primary rounded-lg text-[11px] font-semibold transition-colors flex items-center gap-1 shadow-2xs">
                            <i class="fa-regular fa-envelope"></i>
                            <span>{{ __('Contact') }}</span>
                        </a>

                        <form method="POST" action="{{ route('applicant.destroy', $applicant->id) }}"
                            data-confirm="{{ __('Are you sure you want to delete this applicant?') }}" onsubmit="return confirm(this.dataset.confirm)"
                            class="inline flex items-center">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="p-1.5 text-danger hover:text-danger-hover bg-danger-soft hover:bg-danger-tint border border-danger-line rounded-lg transition-colors flex items-center justify-center cursor-pointer"
                                title="{{ __('Delete Applicant') }}">
                                <i class="fa-solid fa-trash-can text-xs"></i>
                            </button>
                        </form>

                    </div>

                </div>

                <!-- Contact Details -->
                <div
                    class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-2 border-t border-line text-[11px] text-ink-secondary">

                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-envelope text-ink-muted w-3.5"></i>
                        <span>{{ $applicant->contact_email }}</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-phone text-ink-muted w-3.5"></i>

                        <a href="tel:{{ $applicant->contact_phone }}"
                            class="hover:underline hover:text-accent-hover">
                            {{ $applicant->contact_phone ?? 'N/A' }}
                        </a>
                    </div>

                    @if ($applicant->location)
                        <div class="flex items-center gap-2 sm:col-span-2">
                            <i class="fa-solid fa-location-dot text-ink-muted w-3.5"></i>
                            <span>{{ $applicant->location }}</span>
                        </div>
                    @endif

                </div>

                <!-- Optional Message -->
                @if ($applicant->message)
                    <div
                        class="p-2.5 bg-surface border border-line rounded-lg text-[11px] text-ink-secondary italic leading-relaxed">
                        "{{ $applicant->message }}"
                    </div>
                @endif

            </div>

        @empty

            <div
                class="p-4 bg-surface-muted/50 border border-dashed border-line rounded-xl text-center text-ink-muted text-xs">
                <i class="fa-regular fa-folder-open mb-1 text-sm block text-ink-secondary"></i>

                {{ __('No players have requested a place yet.') }}
            </div>
        @endforelse

    </div>

</div>
