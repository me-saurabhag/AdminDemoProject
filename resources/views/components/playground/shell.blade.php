@props([
    'title' => 'Component Library',
    'activeSlug' => null,
])

@php
    $catalog = config('playground.components', []);
    $groupedComponents = collect($catalog)->groupBy('group', preserveKeys: true);

    $sidebarItems = [[
        'label' => 'All Components',
        'icon' => 'stroke-grid',
        'url' => route('playground.index'),
        'active' => request()->routeIs('playground.index'),
    ]];

    foreach ($groupedComponents as $group => $components) {
        $children = [];

        foreach ($components as $slug => $component) {
            $children[] = [
                'label' => $component['name'],
                'icon' => 'stroke-circle',
                'url' => route('playground.components.show', ['slug' => $slug]),
                'active' => $activeSlug === $slug,
            ];
        }

        $sidebarItems[] = [
            'label' => $group,
            'icon' => match ($group) {
                'Actions' => 'stroke-zap',
                'Dashboard' => 'stroke-bar-chart-2',
                'Feedback' => 'stroke-message-circle',
                'Forms' => 'stroke-edit-3',
                'Layout' => 'stroke-layout',
                'Lists & Tables' => 'stroke-list',
                'Navigation' => 'stroke-navigation',
                'Typography' => 'stroke-type',
                'Uploads & Identity' => 'stroke-upload-cloud',
                'Utilities' => 'stroke-settings',
                default => 'stroke-folder',
            },
            'children' => $children,
        ];
    }

    $dialogItems = [];
    foreach (config('playground.documentation.dialogs', []) as $slug => $dialog) {
        $dialogItems[] = [
            'label' => $dialog['name'],
            'icon' => 'stroke-message-square',
            'url' => route('playground.dialogs.show', ['slug' => $slug]),
            'active' => request()->routeIs('playground.dialogs.show') && request()->route('slug') === $slug,
        ];
    }
    if ($dialogItems !== []) {
        $sidebarItems[] = ['label' => 'Dialogs', 'icon' => 'stroke-message-square', 'children' => $dialogItems];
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
