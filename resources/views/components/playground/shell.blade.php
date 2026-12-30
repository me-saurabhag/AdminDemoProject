@props([
    'title' => 'Component Library',
    'activeSlug' => null,
])

@php
    $catalog = config('playground.components', []);
    $groupedComponents = collect($catalog)->groupBy('group');

    $sidebarItems = [[
        'label' => 'All Components',
        'icon' => 'grid',
        'url' => route('playground.index'),
        'active' => request()->routeIs('playground.index'),
    ]];

    foreach ($groupedComponents as $group => $components) {
        $children = [];

        foreach ($components as $slug => $component) {
            $children[] = [
                'label' => $component['name'],
                'icon' => 'grid',
                'url' => route('playground.components.show', ['slug' => $slug]),
                'active' => $activeSlug === $slug,
            ];
        }

        $sidebarItems[] = [
            'label' => $group,
            'icon' => 'grid',
            'children' => $children,
        ];
    }

    $dialogItems = [];
    foreach (config('playground.documentation.dialogs', []) as $slug => $dialog) {
        $dialogItems[] = [
            'label' => $dialog['name'],
            'icon' => 'grid',
            'url' => route('playground.dialogs.show', ['slug' => $slug]),
            'active' => request()->routeIs('playground.dialogs.show') && request()->route('slug') === $slug,
        ];
    }
    if ($dialogItems !== []) {
        $sidebarItems[] = ['label' => 'Dialogs', 'icon' => 'grid', 'children' => $dialogItems];
    }

    $sidebarSections = [[
        'label' => 'COMPONENT LIBRARY',
        'items' => $sidebarItems,
    ]];
@endphp

<x-admin-ui::layout :title="$title">
    <x-slot:sidebar>
        <x-admin-ui::sidebar
            :sections="$sidebarSections"
            brand-name="Admin UI Playground"
            :brand-url="route('playground.index')"
        />
    </x-slot:sidebar>

    <x-slot:header>
        <x-admin-ui::header
            :title="$title"
            subtitle="Reusable Admin UI Framework"
            profile-name="Developer"
            profile-role="Workspace"
        />
    </x-slot:header>

    {{ $slot }}

    @include('admin-ui::dialogs.otp-modal')
    @include('admin-ui::dialogs.status-dialog')
</x-admin-ui::layout>
