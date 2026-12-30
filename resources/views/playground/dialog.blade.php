<x-playground.shell :title="$dialog['name'].' · Component Library'">
    <div class="playground-page">
        <a class="playground-back" href="{{ route('playground.index') }}">← Component library</a>
        <div class="playground-heading playground-heading--detail">
            <div><span class="playground-eyebrow">Dialogs · Global partial</span><h1>{{ $dialog['name'] }}</h1><p>{{ $dialog['description'] }}</p></div>
        </div>

        <section class="playground-panel">
            <div class="playground-panel-heading"><div><h2>Include in your layout</h2><p>Include the partial once on pages that need this dialog.</p></div></div>
            <pre class="playground-code"><code>{{ $dialog['include'] }}</code></pre>
        </section>

        <section class="playground-panel">
            <div class="playground-panel-heading"><div><h2>JavaScript API</h2><p>Presentation is provided by the framework; business operations remain in the host application.</p></div></div>
            <pre class="playground-code"><code>{{ $dialog['api'] }}</code></pre>
        </section>

        @if (!empty($dialog['notes']))
            <section class="playground-panel">
                <div class="playground-panel-heading"><div><h2>Integration notes</h2></div></div>
                <ul class="mb-0">@foreach ($dialog['notes'] as $note)<li>{{ $note }}</li>@endforeach</ul>
            </section>
        @endif
    </div>
</x-playground.shell>
