<footer class="bg-dark text-white-50">
    <div class="container d-flex justify-content-between py-1">
        <span> © {{ config('app.name') }} {{ $date }}</span>

        {{-- <a href="{{ route('admin.auth.login.index') }}" class="nav-link {{ active_link('admin*', 'text-primary') }}">{{ __('Админка') }}</a> --}}
    </div>
</footer>
