@extends('layouts.app')
@section('mainClass', 'workspace-main')

@section('content')
<div class="container">
    <article class="legal-document">
    <h1>
    <strong>{{ __('privacy.title') }}</strong>
</h1>
<p>&nbsp;</p>
<p>{{ __('privacy.intro') }}</p>
<p><strong>{{ __('privacy.collected_heading') }}</strong></p>
<p>{{ __('privacy.collected') }}</p>
<p><strong>{{ __('privacy.usage_heading') }}</strong></p>
<p>{{ __('privacy.usage') }}</p>
<p>{{ __('privacy.security') }}</p>
<p><strong>{{ __('privacy.cookies_heading') }}</strong></p>
<p>{{ __('privacy.cookie_intro') }}</p>
<p>{{ __('privacy.cookie_use') }}</p>
<p><strong>{{ __('privacy.third_party_heading') }}</strong></p>
<p>{{ __('privacy.third_party') }}</p>
<p><strong>{{ __('privacy.personal_control_heading') }}</strong></p>
<p>{{ __('privacy.personal_control') }}</p>
<p>{{ __('privacy.disclosure') }}</p>
<p>{{ __('privacy.changes') }}</p>
    </article>
</div>

@endsection