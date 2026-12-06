<?php

$components = [
    'button' => ['name' => 'Button', 'group' => 'Actions', 'description' => 'Buttons with variants, sizes, loading and disabled states.', 'snippet' => '<x-admin-ui::button variant="primary">Save changes</x-admin-ui::button>'],
    'input' => ['name' => 'Input', 'group' => 'Forms', 'description' => 'Text, email, password and other standard input fields.', 'snippet' => '<x-admin-ui::input name="email" type="email" label="Email address" placeholder="name@example.com" required />'],
    'select' => ['name' => 'Select', 'group' => 'Forms', 'description' => 'Accessible select field with help and validation states.', 'snippet' => '<x-admin-ui::select name="role" label="Role"><option value="">Choose a role</option><option value="admin">Administrator</option><option value="editor">Editor</option></x-admin-ui::select>'],
    'textarea' => ['name' => 'Textarea', 'group' => 'Forms', 'description' => 'Multi-line text input with consistent field styling.', 'snippet' => '<x-admin-ui::textarea name="description" label="Description" :rows="4" value="Write a short description..." />'],
    'checkbox' => ['name' => 'Checkbox', 'group' => 'Forms', 'description' => 'Checkbox controls for single or multiple selections.', 'snippet' => '<x-admin-ui::checkbox name="terms" label="I agree to the terms" value="1" />'],
    'radio' => ['name' => 'Radio', 'group' => 'Forms', 'description' => 'Radio controls for mutually exclusive options.', 'snippet' => '<x-admin-ui::radio name="visibility" label="Public" value="public" checked />'],
    'switch' => ['name' => 'Switch', 'group' => 'Forms', 'description' => 'Compact toggle control for boolean settings.', 'snippet' => '<x-admin-ui::switch name="notifications" label="Enable notifications" checked />'],
    'date-picker' => ['name' => 'Date picker', 'group' => 'Forms', 'description' => 'Date selection field with configurable display format.', 'snippet' => '<x-admin-ui::date-picker name="start_date" label="Start date" placeholder="Select a date" />'],
    'input-group' => ['name' => 'Input group', 'group' => 'Forms', 'description' => 'Combine a field with prefix or suffix content.', 'snippet' => '<x-admin-ui::input-group prepend="https://"><x-admin-ui::input name="website" placeholder="example.com" /></x-admin-ui::input-group>'],
    'badge' => ['name' => 'Badge', 'group' => 'Feedback', 'description' => 'Small status labels in semantic variants.', 'snippet' => '<x-admin-ui::badge variant="success" dot>Active</x-admin-ui::badge>'],
    'tag' => ['name' => 'Tag', 'group' => 'Feedback', 'description' => 'Compact labels with optional remove action.', 'snippet' => '<x-admin-ui::tag variant="primary" removable>Laravel</x-admin-ui::tag>'],
    'pill' => ['name' => 'Pill', 'group' => 'Feedback', 'description' => 'Rounded status and category indicator.', 'snippet' => '<x-admin-ui::pill variant="warning" dot>Pending review</x-admin-ui::pill>'],
    'form-card' => ['name' => 'Form card', 'group' => 'Layout', 'description' => 'Consistent section wrapper for form content.', 'snippet' => '<x-admin-ui::from-card title="Account details" subtitle="Update your basic information">...</x-admin-ui::from-card>'],
    'stat-card' => ['name' => 'Stat card', 'group' => 'Dashboard', 'description' => 'Dashboard KPI card with value, trend and icon.', 'snippet' => '<x-admin-ui::stat-card variant="dashboard" title="Total users" value="12,480" trend="+12.8%" icon="users" />'],
    'dashboard-hero-section' => ['name' => 'Dashboard hero', 'group' => 'Dashboard', 'description' => 'Dashboard welcome banner with summary statistics.', 'snippet' => '<x-admin-ui::dashboard-hero-section title="Welcome back" subtitle="Here is your workspace overview." :stats="$stats" />'],
    'messaging-activity-chart' => ['name' => 'Messaging chart', 'group' => 'Dashboard', 'description' => 'Incoming and outgoing messaging activity chart.', 'snippet' => '<x-admin-ui::messaging-activity-chart :activity="$activity" />'],
    'image-upload-card' => ['name' => 'Image upload', 'group' => 'Uploads', 'description' => 'Image picker with preview and upload state.', 'snippet' => '<x-admin-ui::image-upload-card name="cover" label="Cover image" subtitle="Upload JPG or PNG" />'],
    'profile-photo-upload' => ['name' => 'Profile photo', 'group' => 'Uploads', 'description' => 'Avatar-oriented upload control with remove action.', 'snippet' => '<x-admin-ui::profile-photo-upload name="avatar" label="Profile photo" />'],
    'document-upload-card' => ['name' => 'Document upload', 'group' => 'Uploads', 'description' => 'Document selection card with filename and clear action.', 'snippet' => '<x-admin-ui::document-upload-card name="document" label="Identity document" />'],
    'id-card' => ['name' => 'ID card', 'group' => 'Uploads', 'description' => 'Generated ID preview with download or generate state.', 'snippet' => '<x-admin-ui::id-card image-url="storage/idCard/sample.png" title="Employee ID Card" />'],
];

return [
    'components' => $components,
];
