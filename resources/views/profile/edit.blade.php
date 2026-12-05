@extends('layouts.app')

@section('title', __('User settings'))

@section('content')
    <div class="container profile-settings">
        <header class="page-heading">
            <h1>{{ __('User settings') }}</h1>
            <p>{{ __('Change your account information') }}</p>
        </header>

        <div class="row justify-content-center">
            <div class="col-lg-6 d-grid gap-4">
                <section class="card card-body">
                    <h2 class="h5">{{ __('Account information') }}</h2>
                    <x-validation-errors />
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <label for="name" class="form-label">{{ __('Name') }}</label>
                            <input id="name" type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" maxlength="255" required autocomplete="name">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">{{ __('Email address') }}</label>
                            <input id="email" type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" maxlength="255" required autocomplete="email">
                        </div>
                        <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                    </form>
                </section>

                <section class="card card-body">
                    <h2 class="h5">{{ __('Change password') }}</h2>
                    <x-validation-errors bag="updatePassword" />
                    <form method="POST" action="{{ route('profile.password.update') }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="current_password" class="form-label">{{ __('Current password') }}</label>
                            <input id="current_password" type="password" name="current_password" class="form-control" required autocomplete="current-password">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">{{ __('New password') }}</label>
                            <input id="password" type="password" name="password" class="form-control" minlength="8" required autocomplete="new-password">
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">{{ __('Confirm password') }}</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" minlength="8" required autocomplete="new-password">
                        </div>
                        <button type="submit" class="btn btn-primary">{{ __('Change') }}</button>
                    </form>
                </section>

                <section class="card card-body border-danger">
                    <h2 class="h5 text-danger">{{ __('Delete account') }}</h2>
                    <p>{{ __('Your establishment, menus and uploaded files will be permanently deleted.') }}</p>
                    <x-validation-errors bag="deleteAccount" />
                    <form method="POST" action="{{ route('profile.destroy') }}" data-confirm="{{ __('This action cannot be undone. Continue?') }}">
                        @csrf
                        @method('DELETE')
                        <div class="mb-3">
                            <label for="delete-password" class="form-label">{{ __('Your account password') }}</label>
                            <input id="delete-password" type="password" name="password" class="form-control" required autocomplete="current-password">
                        </div>
                        <button type="submit" class="btn btn-danger">{{ __('Delete account') }}</button>
                    </form>
                </section>
            </div>
        </div>
    </div>
@endsection
