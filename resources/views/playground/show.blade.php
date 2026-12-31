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

        @if (in_array($slug, ['accordion', 'accordion-item'], true))
            <section class="playground-panel">
                <div class="playground-panel-heading"><div><h2>Examples</h2><p>Different modes, appearances and item states.</p></div></div>
                <div class="playground-examples">
                    <div class="playground-example">
                        <h3>Multiple open items</h3>
                        <p>More than one item can remain open.</p>
                        <x-admin-ui::accordion id="example-multiple" mode="multiple" appearance="default">
                            <x-admin-ui::accordion-item id="multiple-profile" title="Profile details" open>Update your name, email address and profile information.</x-admin-ui::accordion-item>
                            <x-admin-ui::accordion-item id="multiple-preferences" title="Preferences">Manage language, timezone and display preferences.</x-admin-ui::accordion-item>
                        </x-admin-ui::accordion>
                    </div>
                    <div class="playground-example">
                        <h3>Single open · Bordered</h3>
                        <p>Opening one item closes the previously open item.</p>
                        <x-admin-ui::accordion id="example-single" mode="single" appearance="bordered">
                            <x-admin-ui::accordion-item id="single-account" title="Account information" open>Manage your account details and contact information.</x-admin-ui::accordion-item>
                            <x-admin-ui::accordion-item id="single-security" title="Security settings">Update password and security preferences.</x-admin-ui::accordion-item>
                            <x-admin-ui::accordion-item id="single-notifications" title="Notifications">Choose which notifications you receive.</x-admin-ui::accordion-item>
                        </x-admin-ui::accordion>
                    </div>
                    <div class="playground-example">
                        <h3>Separated appearance</h3>
                        <p>Items are visually separated from each other.</p>
                        <x-admin-ui::accordion id="example-separated" mode="multiple" appearance="separated">
                            <x-admin-ui::accordion-item id="separated-one" title="First section">Content for the first section.</x-admin-ui::accordion-item>
                            <x-admin-ui::accordion-item id="separated-two" title="Second section">Content for the second section.</x-admin-ui::accordion-item>
                        </x-admin-ui::accordion>
                    </div>
                    <div class="playground-example">
                        <h3>Flush appearance · Disabled item</h3>
                        <p>The disabled item cannot be expanded.</p>
                        <x-admin-ui::accordion id="example-flush" mode="multiple" appearance="flush">
                            <x-admin-ui::accordion-item id="flush-available" title="Available section" open>Content is available in this section.</x-admin-ui::accordion-item>
                            <x-admin-ui::accordion-item id="flush-disabled" title="Unavailable section" disabled>This content cannot be opened.</x-admin-ui::accordion-item>
                        </x-admin-ui::accordion>
                    </div>
                </div>
            </section>

            <section class="playground-panel">
                <div class="playground-panel-heading"><div><h2>Properties &amp; API</h2><p>Properties verified against the Framework Blade component source.</p></div></div>
                @if ($slug === 'accordion')
                    <div class="playground-table-wrap">
                        <table class="playground-api-table">
                            <thead><tr><th>Property / attribute</th><th>Default</th><th>Type</th><th>Supported values / notes</th></tr></thead>
                            <tbody>
                                <tr><td><code>mode</code></td><td><code>multiple</code></td><td>string</td><td><code>single</code>, <code>multiple</code>. In single mode, opening an item closes the other items in the same accordion.</td></tr>
                                <tr><td><code>appearance</code></td><td><code>default</code></td><td>string</td><td><code>default</code>, <code>bordered</code>, <code>separated</code>, <code>flush</code>.</td></tr>
                                <tr><td><code>id</code></td><td>None</td><td>HTML attribute</td><td>Optional ID applied to the accordion container element.</td></tr>
                                <tr><td>Other HTML attributes</td><td>—</td><td>HTML attributes</td><td>Additional attributes and classes are forwarded to the root <code>div</code>.</td></tr>
                                <tr><td>Default slot</td><td>—</td><td>Blade slot</td><td>Contains one or more <code>accordion-item</code> components.</td></tr>
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="playground-table-wrap">
                        <table class="playground-api-table">
                            <thead><tr><th>Property / attribute</th><th>Default</th><th>Type</th><th>Supported values / notes</th></tr></thead>
                            <tbody>
                                <tr><td><code>title</code></td><td>Required</td><td>string</td><td>Text displayed in the item trigger.</td></tr>
                                <tr><td><code>open</code></td><td><code>false</code></td><td>boolean</td><td>Renders the panel expanded initially.</td></tr>
                                <tr><td><code>disabled</code></td><td><code>false</code></td><td>boolean</td><td>Disables the trigger; the item cannot be toggled by the user.</td></tr>
                                <tr><td><code>id</code></td><td>Generated UUID</td><td>HTML attribute</td><td>Used as the base for <code>{id}-trigger</code> and <code>{id}-panel</code>. It is not placed directly on the item section.</td></tr>
                                <tr><td><code>icon</code></td><td>Not provided</td><td>Named Blade slot</td><td>Optional icon content rendered before the title.</td></tr>
                                <tr><td>Default slot</td><td>—</td><td>Blade slot</td><td>Content rendered inside the collapsible panel.</td></tr>
                                <tr><td>Other HTML attributes</td><td>—</td><td>HTML attributes</td><td>Additional attributes and classes are forwarded to the item <code>section</code> (except <code>id</code>).</td></tr>
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            <section class="playground-panel">
                <div class="playground-panel-heading"><div><h2>JavaScript integration</h2><p>Access the rendered elements and listen for accordion state changes.</p></div><button class="playground-copy" type="button" data-copy-target="accordion-js-snippet">Copy code</button></div>
                <pre class="playground-code"><code id="accordion-js-snippet">@if ($slug === 'accordion')
const accordion = document.getElementById('account-sections');

// Read the container mode and locate its items.
console.log(accordion?.dataset.raiAccordionMode);
const items = accordion?.querySelectorAll('[data-rai-accordion-item]');

// Listen for open/close changes bubbling from accordion items.
accordion?.addEventListener('rai:accordion:toggle', (event) => {
    console.log('Changed item:', event.target);
    console.log('Is open:', event.detail.open);
});
@else
// The item ID is used to generate trigger and panel IDs.
const trigger = document.getElementById('account-information-trigger');
const panel = document.getElementById('account-information-panel');

console.log('Expanded:', trigger?.getAttribute('aria-expanded') === 'true');
console.log('Panel:', panel);

// The event is dispatched on the item and bubbles.
trigger?.closest('[data-rai-accordion-item]')?.addEventListener('rai:accordion:toggle', (event) => {
    console.log('Is open:', event.detail.open);
});
@endif</code></pre>
                <div class="playground-note"><strong>Event:</strong> <code>rai:accordion:toggle</code> bubbles from the changed item and provides <code>event.detail.open</code> as a boolean. The Framework handles click interaction; no manual initialization is required.</div>
            </section>
        @endif

        <section class="playground-panel">
            <div class="playground-panel-heading"><div><h2>Blade usage</h2><p>Copy this snippet into your Laravel Blade view.</p></div><button class="playground-copy" type="button" data-copy-target="blade-snippet">Copy code</button></div>
            <pre class="playground-code"><code id="blade-snippet">{{ $componentData['snippet'] }}</code></pre>
        </section>

        @unless (in_array($slug, ['accordion', 'accordion-item'], true))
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
        @endunless
    </div>
</x-playground.shell>