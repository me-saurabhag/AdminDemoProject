@php
    $sidebarSections = [[
        'label' => 'PLAYGROUND',
        'items' => [
            ['label' => 'All components', 'url' => route('playground.index'), 'icon' => 'grid', 'active' => request()->routeIs('playground.index') || request()->routeIs('playground.components.*')],
        ],
    ]];
@endphp

<x-admin-ui::layout :title="$title ?? 'Component Playground'">
    <x-slot:sidebar>
        <x-admin-ui::sidebar :sections="$sidebarSections" brand-name="Admin UI Playground" brand-url="{{ route('playground.index') }}" />
    </x-slot:sidebar>
    <x-slot:header>
        <x-admin-ui::header title="Component Playground" subtitle="Reusable Admin UI Framework" profile-name="Developer" profile-role="Workspace" />
    </x-slot:header>
    {{ $slot }}
</x-admin-ui::layout>