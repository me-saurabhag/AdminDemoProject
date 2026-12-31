<x-admin-ui::layout :title="$componentData['name'].' · Component Playground'">
    <x-slot:sidebar>
        <x-admin-ui::sidebar :sections="[['label' => 'PLAYGROUND', 'items' => [['label' => 'All components', 'url' => route('playground.index'), 'icon' => 'grid']]]]" brand-name="Admin UI" brand-url="{{ route('playground.index') }}" />
    </x-slot:sidebar>
    <x-slot:header>
        <x-admin-ui::header title="Component Playground" subtitle="Reusable Admin UI Framework" profile-name="Developer" profile-role="Workspace" />
    </x-slot:header>

    <div class="playground-page">
        <a class="playground-back" href="{{ route('playground.index') }}">← All components</a>
        <div class="playground-heading playground-heading--detail">
            <div><span class="playground-eyebrow">{{ $componentData['group'] }}</span><h1>{{ $componentData['name'] }}</h1><p>{{ $componentData['description'] }}</p></div>
        </div>

        <section class="playground-panel">
            <div class="playground-panel-heading"><div><h2>Live preview</h2><p>Rendered with the actual package component. Try opening and closing the sections.</p></div><span class="playground-live"><i></i> Live</span></div>
            <div class="playground-preview playground-preview--component">@include('playground.partials.preview', ['slug' => $slug])</div>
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
                <div class="playground-panel-heading"><div><h2>JavaScript integration</h2><p>Use the generated IDs, data attributes and the Framework accordion event.</p></div><button class="playground-copy" type="button" data-copy-target="js-snippet">Copy code</button></div>
                <pre class="playground-code"><code id="js-snippet">@if ($slug === 'accordion')
const accordion = document.getElementById('account-sections');

// Read the current mode and find its items.
console.log(accordion?.dataset.raiAccordionMode);
const items = accordion?.querySelectorAll('[data-rai-accordion-item]');

// Listen for a user opening or closing any item.
accordion?.addEventListener('rai:accordion:toggle', (event) => {
    console.log('Item state:', event.detail.open ? 'open' : 'closed');
    console.log('Changed item:', event.target);
});@else
// The item id is used to generate these two element IDs.
const trigger = document.getElementById('account-information-trigger');
const panel = document.getElementById('account-information-panel');

console.log('Expanded:', trigger?.getAttribute('aria-expanded') === 'true');
console.log('Panel hidden:', panel?.hidden);

// The event bubbles from the item section.
trigger?.closest('[data-rai-accordion-item]')?.addEventListener('rai:accordion:toggle', (event) => {
    console.log('Item is now:', event.detail.open ? 'open' : 'closed');
});@endif</code></pre>
                <div class="playground-note"><strong>Important:</strong> Accordion interaction is handled by the Framework runtime. The <code>rai:accordion:toggle</code> event is dispatched on the changed item and bubbles upward. It contains <code>event.detail.open</code> as a boolean. No separate JavaScript instance or initialization call is required.</div>
            </section>
        @endif

        <section class="playground-panel">
            <div class="playground-panel-heading"><div><h2>Blade usage</h2><p>Copy this complete example into your Laravel Blade view.</p></div><button class="playground-copy" type="button" data-copy-target="blade-snippet">Copy code</button></div>
            <pre class="playground-code"><code id="blade-snippet">{{ $componentData['snippet'] }}</code></pre>
        </section>
    </div>
</x-admin-ui::layout>