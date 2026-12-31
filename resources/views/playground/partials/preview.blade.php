@switch($slug)
    @case('button')
        <div class="playground-preview-row"><x-admin-ui::button variant="primary">Primary action</x-admin-ui::button><x-admin-ui::button variant="secondary">Secondary</x-admin-ui::button><x-admin-ui::button variant="success" appearance="outline">Outline</x-admin-ui::button><x-admin-ui::button variant="danger" appearance="soft">Delete</x-admin-ui::button></div>
        @break
    @case('input-outlined')
        <div class="playground-preview-form"><x-admin-ui::input-outlined name="demo_outlined_email" type="email" label="Email address" value="alex@example.com" help="This is the outlined input variant." /></div>
        @break
    @case('input')
        <div class="playground-preview-form"><x-admin-ui::input name="demo_email" type="email" label="Email address" placeholder="name@example.com" value="hello@example.com" help="We'll never share your email." /></div>
        @break
    @case('select')
        <div class="playground-preview-form"><x-admin-ui::select name="demo_role" label="Account role"><option value="">Choose a role</option><option selected value="admin">Administrator</option><option value="editor">Editor</option></x-admin-ui::select></div>
        @break
    @case('textarea')
        <div class="playground-preview-form"><x-admin-ui::textarea name="demo_description" label="Description" :rows="4" value="A short description of this component." /></div>
        @break
    @case('checkbox')
        <div class="playground-preview-stack"><x-admin-ui::checkbox name="demo_terms" label="I agree to the terms and conditions" value="1" checked /><x-admin-ui::checkbox name="demo_updates" label="Send me product updates" value="1" /></div>
        @break
    @case('radio')
        <div class="playground-preview-stack"><x-admin-ui::radio name="demo_visibility" label="Public" value="public" checked /><x-admin-ui::radio name="demo_visibility" label="Private" value="private" /></div>
        @break
    @case('switch')
        <div class="playground-preview-stack"><x-admin-ui::switch name="demo_notifications" label="Email notifications" checked /><x-admin-ui::switch name="demo_digest" label="Weekly digest" /></div>
        @break
    @case('date-picker')
        <div class="playground-preview-form"><x-admin-ui::date-picker name="demo_date" label="Select a date" placeholder="Choose date" /></div>
        @break
    @case('input-group')
        <div class="playground-preview-form"><x-admin-ui::input-group><x-slot:prepend>https://</x-slot:prepend><x-admin-ui::input name="demo_url" placeholder="yourwebsite.com" /></x-admin-ui::input-group></div>
        @break
    @case('badge-neutral')
        <div class="playground-preview-row"><x-admin-ui::badge variant="neutral">Neutral</x-admin-ui::badge><x-admin-ui::badge variant="neutral" appearance="outline">Outline</x-admin-ui::badge></div>
        @break
    @case('badge-success')
        <div class="playground-preview-row"><x-admin-ui::badge variant="success" dot>Success</x-admin-ui::badge><x-admin-ui::badge variant="success" appearance="solid">Completed</x-admin-ui::badge></div>
        @break
    @case('badge-warning')
        <div class="playground-preview-row"><x-admin-ui::badge variant="warning" dot>Warning</x-admin-ui::badge><x-admin-ui::badge variant="warning" appearance="outline">Pending</x-admin-ui::badge></div>
        @break
    @case('badge')
        <div class="playground-preview-row"><x-admin-ui::badge variant="success" dot>Active</x-admin-ui::badge><x-admin-ui::badge variant="warning">Pending</x-admin-ui::badge><x-admin-ui::badge variant="danger">Failed</x-admin-ui::badge><x-admin-ui::badge variant="info">Information</x-admin-ui::badge></div>
        @break
    @case('tag')
        <div class="playground-preview-row"><x-admin-ui::tag variant="primary" removable>Laravel</x-admin-ui::tag><x-admin-ui::tag variant="success" removable>Bootstrap</x-admin-ui::tag></div>
        @break
    @case('pill')
        <div class="playground-preview-row"><x-admin-ui::pill variant="success" dot>Published</x-admin-ui::pill><x-admin-ui::pill variant="warning" dot>In review</x-admin-ui::pill></div>
        @break
    @case('from-card')
        <div class="playground-preview-form"><x-admin-ui::from-card title="Personal information" subtitle="Your basic account details"><x-admin-ui::input name="demo_name" label="Full name" value="Alex Morgan" /></x-admin-ui::from-card></div>
        @break
    @case('stat-card')
        <div class="playground-stat-grid"><x-admin-ui::stat-card variant="dashboard" title="Total users" value="12,480" trend="+12.8%" icon="users" /><x-admin-ui::stat-card variant="dashboard" title="Active sessions" value="2,846" trend="+4.2%" icon="activity" /></div>
        @break
    @case('dashboard-hero-section')
        <x-admin-ui::dashboard-hero-section title="Good morning, Alex" subtitle="Here is what's happening with your workspace today." refreshed-at="Updated just now" date="Monday, December 7" :stats="[['label' => 'Total users', 'value' => '12,480'], ['label' => 'Active today', 'value' => '2,846'], ['label' => 'Conversion rate', 'value' => '8.42%']]" />
        @break
    @case('messaging-activity-chart')
        <x-admin-ui::messaging-activity-chart :activity="['labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'], 'incoming' => [120, 180, 150, 240, 210, 290, 260], 'outgoing' => [90, 130, 125, 180, 170, 220, 200], 'period_label' => 'Last 7 days']" />
        @break
    @case('image-upload-card')
        <div class="playground-preview-form"><x-admin-ui::image-upload-card name="demo_cover" label="Cover image" subtitle="Upload a JPG or PNG image" /></div>
        @break
    @case('profile-photo-upload')
        <div class="playground-preview-form"><x-admin-ui::profile-photo-upload name="demo_avatar" label="Profile photo" subtitle="Upload a square image for your profile." /></div>
        @break
    @case('document-upload-card')
        <div class="playground-preview-form"><x-admin-ui::document-upload-card name="demo_document" label="Upload document" /></div>
        @break
    @case('id-card')
        <div class="playground-preview-form"><x-admin-ui::id-card title="Employee identity card" /></div>
        @break

    @case('accordion')
        <div class="playground-accordion-preview">
            <x-admin-ui::accordion id="preview-account-accordion" mode="single" appearance="bordered">
                <x-admin-ui::accordion-item id="preview-account-information" title="Account information" open>
                    Manage your name, email address and profile details from this section.
                </x-admin-ui::accordion-item>
                <x-admin-ui::accordion-item id="preview-security-settings" title="Security settings">
                    Update your password and two-factor authentication settings.
                </x-admin-ui::accordion-item>
                <x-admin-ui::accordion-item id="preview-notifications" title="Notification preferences">
                    Choose which product and account notifications should be delivered.
                </x-admin-ui::accordion-item>
            </x-admin-ui::accordion>
        </div>
        @break
    @case('accordion-item')
        <div class="playground-accordion-preview">
            <x-admin-ui::accordion id="preview-item-parent" mode="multiple" appearance="bordered">
                <x-admin-ui::accordion-item id="preview-standalone-item" title="What is this component?" open>
                    This is an accordion item. Click its heading to expand or collapse this content.
                </x-admin-ui::accordion-item>
            </x-admin-ui::accordion>
        </div>
        @break
    @case('button-primary')
        <div class="playground-preview-row"><x-admin-ui::button-primary>Save changes</x-admin-ui::button-primary><x-admin-ui::button-primary size="sm">Small button</x-admin-ui::button-primary><x-admin-ui::button-primary disabled>Disabled</x-admin-ui::button-primary></div>
        @break
    @case('button-outline')
        <div class="playground-preview-row"><x-admin-ui::button-outline>Cancel</x-admin-ui::button-outline><x-admin-ui::button-outline size="sm">Small outline</x-admin-ui::button-outline><x-admin-ui::button-outline disabled>Disabled</x-admin-ui::button-outline></div>
        @break
    @case('button-group')
        <x-admin-ui::button-group><x-admin-ui::button-outline>Day</x-admin-ui::button-outline><x-admin-ui::button-outline>Week</x-admin-ui::button-outline><x-admin-ui::button-primary>Month</x-admin-ui::button-primary></x-admin-ui::button-group>
        @break
    @case('card')
        <x-admin-ui::card title="Account summary" description="A reusable content card with header and footer.">
            <p class="mb-0">Your account is active and all profile details are up to date.</p>
            <x-slot:footer><span class="text-muted small">Last updated just now</span></x-slot:footer>
        </x-admin-ui::card>
        @break
    @case('column')
        <x-admin-ui::row gap="1rem"><x-admin-ui::column span="6"><x-admin-ui::card title="Column 6">Half-width column</x-admin-ui::card></x-admin-ui::column><x-admin-ui::column span="6"><x-admin-ui::card title="Column 6">Half-width column</x-admin-ui::card></x-admin-ui::column></x-admin-ui::row>
        @break
    @case('conversation-automation-health')
        <x-admin-ui::conversation-automation-health :active-conversations="128" :unassigned-conversations="14" :automation-success-percent="98.5" :failed-runs-today="3" />
        @break
    @case('dashboard-overview')
        <x-admin-ui::dashboard-overview>
            <x-slot:activity><x-admin-ui::messaging-activity-chart :activity="['labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'], 'incoming' => [12, 18, 15, 24, 21], 'outgoing' => [9, 13, 12, 18, 17], 'period_label' => 'This week']" /></x-slot:activity>
            <x-slot:health><x-admin-ui::conversation-automation-health :active-conversations="128" :unassigned-conversations="14" :automation-success-percent="98.5" :failed-runs-today="3" /></x-slot:health>
        </x-admin-ui::dashboard-overview>
        @break
    @case('dropdown')
        <x-admin-ui::dropdown>
            <x-slot:trigger><x-admin-ui::button variant="secondary" data-rai-dropdown-toggle>Open actions ▾</x-admin-ui::button></x-slot:trigger>
            <x-admin-ui::dropdown-item href="#edit">Edit profile</x-admin-ui::dropdown-item>
            <x-admin-ui::dropdown-item href="#duplicate">Duplicate</x-admin-ui::dropdown-item>
            <x-admin-ui::dropdown-item divider />
            <x-admin-ui::dropdown-item danger>Delete</x-admin-ui::dropdown-item>
        </x-admin-ui::dropdown>
        @break
    @case('dropdown-item')
        <div class="rai-dropdown__menu" style="display:block;position:static;visibility:visible;opacity:1">
            <x-admin-ui::dropdown-item href="#edit">Edit record</x-admin-ui::dropdown-item>
            <x-admin-ui::dropdown-item href="#archive">Archive record</x-admin-ui::dropdown-item>
            <x-admin-ui::dropdown-item danger>Delete record</x-admin-ui::dropdown-item>
        </div>
        @break
    @case('header')
        <div class="w-100"><x-admin-ui::header title="Team overview" subtitle="Workspace activity" profile-name="Alex Morgan" profile-role="Administrator" profile-initials="AM" /></div>
        @break
    @case('sidebar')
        <div class="w-100" style="min-height:360px;max-width:280px;border:1px solid #e6ebf0;border-radius:10px;overflow:hidden;background:#f8fafc">
            <x-admin-ui::sidebar :sections="[['label' => 'WORKSPACE', 'items' => [['label' => 'Overview', 'icon' => 'stroke-home', 'url' => '#overview', 'active' => true], ['label' => 'Members', 'icon' => 'stroke-user', 'url' => '#members'], ['label' => 'Settings', 'icon' => 'stroke-settings', 'url' => '#settings']]]]" brand-name="Demo Workspace" brand-url="#overview" />
        </div>
        @break
    @case('heading')
        <div><x-admin-ui::heading level="2">Section heading</x-admin-ui::heading><x-admin-ui::heading level="4" weight="medium">Subheading example</x-admin-ui::heading></div>
        @break
    @case('icon')
        <div class="playground-preview-row"><x-admin-ui::icon name="stroke-home" size="28" /><x-admin-ui::icon name="stroke-search" size="28" /><x-admin-ui::icon name="stroke-user" size="28" /><x-admin-ui::icon name="stroke-settings" size="28" /></div>
        @break
    @case('icon-sprite')
        <div class="alert alert-light mb-0">The SVG icon sprite is a hidden shared asset. It provides symbols used by the Icon component and is not intended to display as a standalone visual component.</div>
        @break
    @case('layout')
        <div class="alert alert-light mb-0"><strong>Page shell component.</strong><p class="mb-0 mt-2">The layout component wraps a complete page and provides the sidebar, header, content and footer slots. This Playground itself is rendered inside that layout.</p></div>
        @break
    @case('list')
        <x-admin-ui::list appearance="divided" marker="bullet" gap="md">
            <x-admin-ui::list-item title="Account created" description="Your workspace is ready." meta="Today" />
            <x-admin-ui::list-item title="Profile updated" description="Your contact details were saved." meta="Yesterday" />
            <x-admin-ui::list-item title="Password changed" description="Your account security was updated." meta="2 days ago" />
        </x-admin-ui::list>
        @break
    @case('list-item')
        <x-admin-ui::list appearance="bordered" marker="none" gap="md">
            <x-admin-ui::list-item title="New message received" description="A customer replied to your conversation." meta="2 min ago" />
        </x-admin-ui::list>
        @break
    @case('nav-link')
        <nav class="d-flex flex-column gap-2" style="max-width:280px"><x-admin-ui::nav-link href="#overview" icon="⌂" active>Overview</x-admin-ui::nav-link><x-admin-ui::nav-link href="#users" icon="♙">Users</x-admin-ui::nav-link><x-admin-ui::nav-link href="#settings" icon="⚙">Settings</x-admin-ui::nav-link></nav>
        @break
    @case('offcanvas')
        <div class="alert alert-light mb-0"><strong>Offcanvas panel.</strong><p class="mb-0 mt-2">This component renders a Bootstrap offcanvas panel that is opened through its trigger. The panel is available in the page DOM and is not shown inline in this preview to avoid covering the Playground.</p><button class="btn btn-outline-secondary btn-sm mt-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#playground-demo-offcanvas">Open demo panel</button></div>
        <x-admin-ui::offcanvas id="playground-demo-offcanvas" title="Quick details" subtitle="Example offcanvas panel"><p>Use this panel for forms, details or secondary workflows.</p></x-admin-ui::offcanvas>
        @break
    @case('pagination')
        <div class="w-100"><x-admin-ui::pagination :paginator="$paginator" /></div>
        @break
    @case('otp-modal')
        <div class="playground-preview-stack">
            <p class="mb-0">The OTP modal is a global dialog partial. Open it to inspect its presentation; verification and resend actions are demo callbacks only.</p>
            <div><x-admin-ui::button type="button" data-playground-open-otp>Open OTP dialog</x-admin-ui::button></div>
        </div>
        @break
    @case('status-dialog')
        <div class="playground-preview-row">
            <x-admin-ui::button type="button" data-playground-status="success">Success</x-admin-ui::button>
            <x-admin-ui::button type="button" variant="danger" data-playground-status="failed">Failed</x-admin-ui::button>
            <x-admin-ui::button type="button" variant="warning" data-playground-status="warning">Warning</x-admin-ui::button>
        </div>
        @break
    @case('pin-input')
        <div class="playground-preview-form"><x-admin-ui::pin-input name="demo_pin" label="Enter transaction PIN" description="Enter the 6-digit PIN to continue." :length="6" /></div>
        @break
    @case('row')
        <x-admin-ui::row gap="1rem"><x-admin-ui::card title="First item">Row child one</x-admin-ui::card><x-admin-ui::card title="Second item">Row child two</x-admin-ui::card></x-admin-ui::row>
        @break
    @case('stack')
        <x-admin-ui::stack gap="3"><x-admin-ui::card title="First section">Stacked content block</x-admin-ui::card><x-admin-ui::card title="Second section">Another stacked content block</x-admin-ui::card></x-admin-ui::stack>
        @break
    @case('table')
        <x-admin-ui::table>
            <x-slot:heading>Recent customers</x-slot:heading>
            <x-slot:description>Latest customer registrations</x-slot:description>
            <x-slot:header><tr><th>Name</th><th>Email</th><th>Status</th></tr></x-slot:header>
            <tr><td>Alex Morgan</td><td>alex@example.com</td><td>Active</td></tr>
            <tr><td>Jamie Lee</td><td>jamie@example.com</td><td>Pending</td></tr>
        </x-admin-ui::table>
        @break
    @case('table-cell')
        <table class="rai-table"><tbody><tr><x-admin-ui::table-cell as="th" scope="row">Customer</x-admin-ui::table-cell><x-admin-ui::table-cell>Alex Morgan</x-admin-ui::table-cell></tr></tbody></table>
        @break
    @case('table-empty-state')
        <table class="rai-table"><tbody><x-admin-ui::table-empty-state title="No customers yet" description="New customer records will appear here." :colspan="3" /></tbody></table>
        @break
    @case('table-head')
        <table class="rai-table"><x-admin-ui::table-head><tr><th>Name</th><th>Email</th><th>Status</th></tr></x-admin-ui::table-head><tbody><tr><td>Alex Morgan</td><td>alex@example.com</td><td>Active</td></tr></tbody></table>
        @break
    @case('table-row')
        <table class="rai-table"><tbody><x-admin-ui::table-row><td>ORD-1001</td><td>Alex Morgan</td><td>Paid</td></x-admin-ui::table-row></tbody></table>
        @break
    @case('table-toolbar')
        <x-admin-ui::table-toolbar><x-slot:heading>Orders</x-slot:heading><x-slot:description>Manage recent orders</x-slot:description><x-slot:actions><x-admin-ui::button variant="primary" size="sm">Add order</x-admin-ui::button></x-slot:actions></x-admin-ui::table-toolbar>
        @break
    @case('rich-text-editor')
        <div class="playground-preview-form">
            <x-admin-ui::rich-text-editor name="demo_article_body" label="Article body" :height="220" placeholder="Write a sample article..." />
            <p class="small text-muted mt-2 mb-0">Image upload is intentionally not enabled in this demo because no host upload endpoint is configured.</p>
        </div>
        @break
    @case('text')
        <div class="d-flex flex-column gap-2"><x-admin-ui::text>Regular body text</x-admin-ui::text><x-admin-ui::text size="sm" color="muted">Muted supporting text</x-admin-ui::text><x-admin-ui::text weight="semibold">Emphasized text</x-admin-ui::text></div>
        @break
    @default
        <div class="alert alert-light mb-0">This component is a supporting Blade component. See its usage example below.</div>
        @break
@endswitch