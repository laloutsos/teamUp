<form method="POST" action="{{ route('logout') }}" class="w-full">
    @csrf
    <button type="submit"
        class="w-full flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-danger bg-danger-soft hover:bg-danger-tint active:scale-[0.98] rounded-xl transition-all border border-danger-line">
        <i class="fa-solid fa-right-from-bracket text-sm"></i>
        <span>{{ __('Logout') }}</span>
    </button>
</form>
