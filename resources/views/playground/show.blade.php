<x-playground.shell :title="$componentData['name'].' · Component Library'" :active-slug="$slug">
    <div class="playground-page">
        <a class="playground-back" href="{{ route('playground.index') }}">← All components</a>
        <div class="playground-heading playground-heading--detail">
            <div><span class="playground-eyebrow">{{ $componentData['group'] }}</span><h1>{{ $componentData['name'] }}</h1><p>{{ $componentData['description'] }}</p></div>
        </div>

        <section class="playground-panel">
            <div class="playground-panel-heading"><div><h2>Live preview</h2><p>Rendered with the package component.</p></div><span class="playground-live"><i></i> Live</span></div>
            <div class="playground-preview">@include('playground.partials.preview', ['slug' => $slug])</div>
        </section>

        <section class="playground-panel">
            <div class="playground-panel-heading"><div><h2>Blade usage</h2><p>Copy this snippet into your Laravel Blade view.</p></div><button class="playground-copy" type="button" data-copy-target="blade-snippet">Copy code</button></div>
            <pre class="playground-code"><code id="blade-snippet">{{ $componentData['snippet'] }}</code></pre>
        </section>

        @php($metadata = $componentData['metadata'] ?? [])
        <section class="playground-panel">
            <div class="playground-panel-heading"><div><h2>Properties & API</h2><p>Properties are taken from the component's Blade source.</p></div></div>
            @if (!empty($metadata['props']))
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Property</th><th>Default</th><th>Supported values / notes</th></tr></thead>
                        <tbody>
                            @foreach ($metadata['props'] as $prop)
                                <tr><td><code>{{ $prop['name'] }}</code></td><td><code>{{ $prop['default'] ?? '—' }}</code></td><td>{{ $prop['values'] ?? '—' }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="mb-0 text-muted">Detailed property reference is pending source verification.</p>
            @endif
            @if (!empty($metadata['attributes']))
                <h3 class="h6 mt-4">HTML attributes</h3>
                <p class="mb-0">{{ $metadata['attributes'] }}</p>
            @endif
            @if (!empty($metadata['metadata_status']))
                <p class="small text-muted mb-0">{{ $metadata['metadata_status'] }}</p>
            @endif
            @if (!empty($metadata['slots']))
                <h3 class="h6 mt-4">Slots</h3>
                <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Slot</th><th>Purpose</th></tr></thead><tbody>
                    @foreach ($metadata['slots'] as $slot => $description)<tr><td><code>{{ $slot }}</code></td><td>{{ $description }}</td></tr>@endforeach
                </tbody></table></div>
            @endif
            @foreach (['dependencies' => 'Dependencies', 'notes' => 'Notes', 'events' => 'Interactions'] as $key => $heading)
                @if (!empty($metadata[$key]))
                    <h3 class="h6 mt-4">{{ $heading }}</h3>
                    <ul class="mb-0">@foreach ($metadata[$key] as $note)<li>{{ $note }}</li>@endforeach</ul>
                @endif
            @endforeach
        </section>
    </div>
</x-playground.shell>