@extends('layouts.app')

@section('title', __('My establishment'))

@section('content')
    <div class="container">
        <header class="page-heading">
            <h1>{{ __('My establishment') }}</h1>
            <p>{{ __('Register the establishment associated with your account.') }}</p>
        </header>

        <div class="row justify-content-center">
            <div class="col-lg-6">
                <x-validation-errors />

                <form action="{{ route('establishment.store') }}" method="POST" class="card card-body">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">{{ __('Establishment name') }}</label>
                        <input id="name" type="text" name="name" class="form-control" value="{{ old('name') }}" maxlength="255" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">{{ __('Phone') }}</label>
                        <input id="phone" type="tel" name="phone" class="form-control" value="{{ old('phone') }}" maxlength="20" required>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">{{ __('Street address') }}</label>
                        <input id="address" type="text" name="address" class="form-control" value="{{ old('address') }}" maxlength="255" required>
                    </div>

                    <x-province-select />

                    <button type="submit" class="btn btn-primary">{{ __('Create establishment') }}</button>
                </form>
            </div>
        </div>
    </div>
@endsection
