<x-admin-ui::layout :title="$component['name'].' · Component Playground'">
    <x-slot:sidebar>
        <x-admin-ui::sidebar :sections="[['label' => 'PLAYGROUND', 'items' => [['label' => 'All components', 'url' => route('playground.index'), 'icon' => 'grid']]]]" brand-name="Admin UI" brand-url="{{ route('playground.index') }}" />
    </x-slot:sidebar>
    <x-slot:header>
        <x-admin-ui::header title="Component Playground" subtitle="Reusable Admin UI Framework" profile-name="Developer" profile-role="Workspace" />
    </x-slot:header>

    <div class="playground-page">
        <a class="playground-back" href="{{ route('playground.index') }}">← All components</a>
        <div class="playground-heading playground-heading--detail">
            <div><span class="playground-eyebrow">{{ $component['group'] }}</span><h1>{{ $component['name'] }}</h1><p>{{ $component['description'] }}</p></div>
        </div>

        <section class="playground-panel">
            <div class="playground-panel-heading"><div><h2>Live preview</h2><p>Rendered with the package component.</p></div><span class="playground-live"><i></i> Live</span></div>
            <div class="playground-preview">@include('playground.partials.preview', ['slug' => $slug])</div>
        </section>

        <section class="playground-panel">
            <div class="playground-panel-heading"><div><h2>Blade usage</h2><p>Copy this snippet into your Laravel Blade view.</p></div><button class="playground-copy" type="button" data-copy-target="blade-snippet">Copy code</button></div>
            <pre class="playground-code"><code id="blade-snippet">{{ $component['snippet'] }}</code></pre>
        </section>
    </div>
</x-admin-ui::layout>