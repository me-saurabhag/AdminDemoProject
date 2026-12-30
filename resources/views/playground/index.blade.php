<x-playground.shell title="Component Library">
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
            <label class="playground-search" for="component-search">
                <span aria-hidden="true">⌕</span>
                <input id="component-search" type="search" placeholder="Search components..." autocomplete="off">
                <kbd>/</kbd>
            </label>
            <span class="playground-hint">Select a component to view its preview and usage.</span>
        </div>

        @foreach (collect($catalog)->groupBy('group', preserveKeys: true) as $group => $items)
            <section class="playground-section" data-component-group>
                <div class="playground-section-heading">
                    <h2>{{ $group }}</h2>
                    <span>{{ $items->count() }} components</span>
                </div>
                <div class="playground-grid">
                    @foreach ($items as $slug => $item)
                        <a
                            class="playground-component"
                            href="{{ route('playground.components.show', ['slug' => $slug]) }}"
                            data-component-card
                            data-search="{{ strtolower($item['name'].' '.$item['description'].' '.$group) }}"
                        >
                            <span class="playground-component-icon">{{ strtoupper(substr($item['name'], 0, 1)) }}</span>
                            <span class="playground-component-copy">
                                <strong>{{ $item['name'] }}</strong>
                                <small>{{ $item['description'] }}</small>
                            </span>
                            <span class="playground-component-arrow" aria-hidden="true">↗</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endforeach

        @php($dialogs = config('playground.documentation.dialogs', []))
        @if (!empty($dialogs))
            <section class="playground-section" data-component-group>
                <div class="playground-section-heading"><h2>Dialogs</h2><span>{{ count($dialogs) }} documentation pages</span></div>
                <div class="playground-grid">
                    @foreach ($dialogs as $dialogSlug => $dialog)
                        <a class="playground-component" href="{{ route('playground.dialogs.show', ['slug' => $dialogSlug]) }}" data-component-card data-search="{{ strtolower($dialog['name'].' '.$dialog['description'].' dialogs') }}">
                            <span class="playground-component-icon">D</span>
                            <span class="playground-component-copy"><strong>{{ $dialog['name'] }}</strong><small>{{ $dialog['description'] }}</small></span>
                            <span class="playground-component-arrow" aria-hidden="true">↗</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        <p class="playground-empty" id="component-empty" hidden>No components match your search.</p>
    </div>
</x-playground.shell>
