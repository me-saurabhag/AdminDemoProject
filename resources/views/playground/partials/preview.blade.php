@switch($slug)
    @case('button')
        <div class="playground-preview-row"><x-admin-ui::button variant="primary">Primary action</x-admin-ui::button><x-admin-ui::button variant="secondary">Secondary</x-admin-ui::button><x-admin-ui::button variant="success" appearance="outline">Outline</x-admin-ui::button><x-admin-ui::button variant="danger" appearance="soft">Delete</x-admin-ui::button></div>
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
    @case('badge')
        <div class="playground-preview-row"><x-admin-ui::badge variant="success" dot>Active</x-admin-ui::badge><x-admin-ui::badge variant="warning">Pending</x-admin-ui::badge><x-admin-ui::badge variant="danger">Failed</x-admin-ui::badge><x-admin-ui::badge variant="info">Information</x-admin-ui::badge></div>
        @break
    @case('tag')
        <div class="playground-preview-row"><x-admin-ui::tag variant="primary" removable>Laravel</x-admin-ui::tag><x-admin-ui::tag variant="success" removable>Bootstrap</x-admin-ui::tag></div>
        @break
    @case('pill')
        <div class="playground-preview-row"><x-admin-ui::pill variant="success" dot>Published</x-admin-ui::pill><x-admin-ui::pill variant="warning" dot>In review</x-admin-ui::pill></div>
        @break
    @case('form-card')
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
@endswitch