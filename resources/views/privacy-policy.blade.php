@extends('layouts.app')

@section('title', __('Privacy policy'))

@section('content')
    <div class="container">
        <article class="legal-document">
            <h1>{{ __('privacy.title') }}</h1>
            <p>{{ __('privacy.intro') }}</p>

            <h2>{{ __('privacy.collected_heading') }}</h2>
            <p>{{ __('privacy.collected') }}</p>

            <h2>{{ __('privacy.usage_heading') }}</h2>
            <p>{{ __('privacy.usage') }}</p>
            <p>{{ __('privacy.security') }}</p>

            <h2>{{ __('privacy.cookies_heading') }}</h2>
            <p>{{ __('privacy.cookie_intro') }}</p>
            <p>{{ __('privacy.cookie_use') }}</p>

            <h2>{{ __('privacy.third_party_heading') }}</h2>
            <p>{{ __('privacy.third_party') }}</p>

            <h2>{{ __('privacy.personal_control_heading') }}</h2>
            <p>{{ __('privacy.personal_control') }}</p>
            <p>{{ __('privacy.disclosure') }}</p>
            <p>{{ __('privacy.changes') }}</p>
        </article>
    </div>
@endsection
