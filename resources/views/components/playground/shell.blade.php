@props([
    'title' => 'Documentation',
    'activeSlug' => null,
])

@php
    $catalog = config('playground.components', []);
    $groupedComponents = collect($catalog)->groupBy('group', preserveKeys: true);
    $isIndex = request()->routeIs('playground.index');
    $isDialog = request()->routeIs('playground.dialogs.show');
@endphp

<x-layouts.public :title="$title.' · Reusable Admin UI Documentation'">
    <div class="rai-docs-layout">
        <aside class="rai-docs-sidebar" aria-label="Documentation navigation">
            <div class="rai-docs-sidebar__heading">DOCUMENTATION</div>
            <a class="rai-docs-nav-link {{ $isIndex ? 'is-active' : '' }}" href="{{ route('playground.index') }}" @if($isIndex) aria-current="page" @endif>
                <span aria-hidden="true">▦</span> Overview & Components
            </a>
            @foreach ($groupedComponents as $group => $components)
                <div class="rai-docs-nav-group">
                    <div class="rai-docs-nav-group__title">{{ $group }}</div>
                    @foreach ($components as $slug => $component)
                        <a class="rai-docs-nav-link rai-docs-nav-link--child {{ $activeSlug === $slug ? 'is-active' : '' }}" href="{{ route('playground.components.show', ['slug' => $slug]) }}" @if($activeSlug === $slug) aria-current="page" @endif>
                            {{ $component['name'] }}
                        </a>
                    @endforeach
                </div>
            @endforeach
            @php($dialogs = config('playground.documentation.dialogs', []))
            @if (!empty($dialogs))
                <div class="rai-docs-nav-group">
                    <div class="rai-docs-nav-group__title">Dialogs</div>
                    @foreach ($dialogs as $slug => $dialog)
                        <a class="rai-docs-nav-link rai-docs-nav-link--child {{ $isDialog && request()->route('slug') === $slug ? 'is-active' : '' }}" href="{{ route('playground.dialogs.show', ['slug' => $slug]) }}" @if($isDialog && request()->route('slug') === $slug) aria-current="page" @endif>
                            {{ $dialog['name'] }}
                        </a>
                    @endforeach
                </div>
            @endif
        </aside>
        <div class="rai-docs-content">
            {{ $slot }}
        </div>
    </div>
    @include('admin-ui::dialogs.otp-modal')
    @include('admin-ui::dialogs.status-dialog')
</x-layouts.public>
