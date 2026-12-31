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

        <section class="playground-panel">
            <div class="playground-panel-heading"><div><h2>Interactive preview</h2><p>Presentation-only example. No real verification or application operation is performed.</p></div></div>
            <div class="playground-preview">
                @if ($slug === 'otp-modal')
                    <div class="playground-preview-stack">
                        <p class="mb-0">Enter any six digits to inspect the OTP dialog flow.</p>
                        <x-admin-ui::button type="button" data-playground-open-otp>Open OTP dialog</x-admin-ui::button>
                    </div>
                @elseif ($slug === 'status-dialog')
                    <div class="playground-preview-row">
                        <x-admin-ui::button type="button" data-playground-status="success">Success</x-admin-ui::button>
                        <x-admin-ui::button type="button" variant="danger" data-playground-status="failed">Failed</x-admin-ui::button>
                        <x-admin-ui::button type="button" variant="warning" data-playground-status="warning">Warning</x-admin-ui::button>
                        <x-admin-ui::button type="button" variant="secondary" data-playground-status="pending">Pending</x-admin-ui::button>
                        <x-admin-ui::button type="button" variant="secondary" data-playground-status="location">Location</x-admin-ui::button>
                    </div>
                @endif
            </div>
        </section>

        @if (!empty($dialog['notes']))
            <section class="playground-panel">
                <div class="playground-panel-heading"><div><h2>Integration notes</h2></div></div>
                <ul class="mb-0">@foreach ($dialog['notes'] as $note)<li>{{ $note }}</li>@endforeach</ul>
            </section>
        @endif
    </div>
    @include('admin-ui::dialogs.otp-modal')
    @include('admin-ui::dialogs.status-dialog')
</x-playground.shell>
