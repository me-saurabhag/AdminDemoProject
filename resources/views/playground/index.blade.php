<x-admin-ui::layout title="Component Playground">
    <x-slot:sidebar>
        <x-admin-ui::sidebar :sections="[['label' => 'WORKSPACE', 'items' => [['label' => 'Overview', 'url' => route('playground.index'), 'icon' => 'home', 'active' => true]]]]" brand-name="Admin UI" brand-url="{{ route('playground.index') }}" />
    </x-slot:sidebar>
    <x-slot:header>
        <x-admin-ui::header title="Component Playground" subtitle="Reusable Admin UI Framework" profile-name="Developer" profile-role="Workspace" />
    </x-slot:header>

    <div class="playground-page">
        <div class="playground-heading">
            <div>
                <span class="playground-eyebrow">DEVELOPER WORKSPACE</span>
                <h1>Component library</h1>
                <p>Explore, preview and copy production-ready Blade components.</p>
            </div>
            <div class="playground-count"><strong>{{ count($catalog) }}</strong><span>Components</span></div>
        </div>

        <div class="playground-toolbar">
            <div class="playground-search"><span aria-hidden="true">⌕</span><input id="component-search" type="search" placeholder="Search components..." autocomplete="off"><kbd>/</kbd></div>
            <span class="playground-hint">Select a component to view its preview and usage.</span>
        </div>

        @foreach (collect($catalog)->groupBy('group') as $group => $items)
            <section class="playground-section" data-component-group>
                <div class="playground-section-heading"><h2>{{ $group }}</h2><span>{{ $items->count() }} components</span></div>
                <div class="playground-grid">
                    @foreach ($items as $slug => $item)
                        <a class="playground-component" href="{{ route('playground.components.show', $slug) }}" data-component-card data-search="{{ strtolower($item['name'].' '.$item['description'].' '.$group) }}">
                            <span class="playground-component-icon">{{ strtoupper(substr($item['name'], 0, 1)) }}</span>
                            <span class="playground-component-copy"><strong>{{ $item['name'] }}</strong><small>{{ $item['description'] }}</small></span>
                            <span class="playground-component-arrow" aria-hidden="true">↗</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endforeach
        <p class="playground-empty" id="component-empty" hidden>No components match your search.</p>
    </div>
</x-admin-ui::layout>