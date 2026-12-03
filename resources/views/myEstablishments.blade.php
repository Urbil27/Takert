@extends('layouts.app')
@section('imports')
    <script src="https://cdn.jsdelivr.net/npm/pselect.js@4.0.1/dist/pselect.min.js">
    </script>
    <script>
        var errorText = '';
        var validName, validPhone, validAddress, validCityAndProvince;
        var validForm = false;

        function validateSelect (selectItem) {
            return parseInt(selectItem.value) !== -1;
        }

        function validatePhone() {
            let phoneNumber = document.getElementById('phone').value.split(',');
            let phoneRegex = RegExp(/\d{9}/g);
            let validPhone = phoneRegex.test(phoneNumber);
            if(!validPhone) {
                errorText += @json(__('Please enter a valid phone number.')) + '\n';
            }
            return validPhone;
        }

        function validateName() {
            let name = document.getElementById('name').value.split(',');
            let nameRegex = RegExp(/[A-z]{1,40}/g);
            let validName = nameRegex.test(name);
            if(!validName) {
                errorText += @json(__('Please enter a valid name.')) + '\n';
            }
            return validName;
        }

        function validateAddress() {
            let address = document.getElementById('address').value.split(',');
            let addressRegex = RegExp(/[A-z]{1,150}/g);
            let validAddress = addressRegex.test(address);
            if(!validAddress) {
                errorText += @json(__('Please enter a valid address.')) + '\n';
            }
            return validAddress;
        }

        function validateCityAndProvince() {
            let city = document.getElementById('ps-mun');
            let province = document.getElementById('ps-prov');
            let validCity = validateSelect(city);
            let validProvince = validateSelect(province);
            if(validCity === false || validProvince === false){
                errorText += @json(__('Please select a province and a city.')) + '\n';
            }
            return validCity && validProvince;
        }

        function validateEstablishment() {
            if(errorText !== ''){
                errorText = '';
            }

            validName = validateName();
            validPhone = validatePhone();
            validAddress = validateAddress();
            validCityAndProvince = validateCityAndProvince();

            validForm =
                validName &&
                validPhone &&
                validAddress &&
                validCityAndProvince;

            if (!validForm) {
                alert(errorText);
                return;
            }
            let formulario = document.getElementById("formulario");
            formulario.submit();
        }

        @if ($errors->any())
            document.addEventListener('DOMContentLoaded', function () {
                const modal = document.getElementById('exampleModal');
                if (modal) {
                    window.bootstrap.Modal.getOrCreateInstance(modal).show();
                }
            });
        @endif
    </script>

@endsection

@section('mainClass', 'workspace-main')
@section('content')
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">{{ __('My establishment') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                    </div>
                    <form action="{{route('createEstablishment')}}" id="formulario" method="post">
                        @csrf
                        <div class="modal-body container">
                            <div class="mb-3 row">
                                <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Establishment name') }}</label>
                                <div class="col-md-6">
                                    <input id="name" type="text" name="name" class="form-control">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="phone" class="col-md-4 col-form-label text-md-end">{{ __('Phone') }}</label>
                                <div class="col-md-6">
                                    <input id="phone" type="text" name="phone" class="form-control">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="address" class="col-md-4 col-form-label text-md-end">{{ __('Street address') }}</label>
                                <div class="col-md-6">
                                    <input id="address" type="text" name="address" class="form-control">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="ps-prov" class="col-md-4 col-form-label text-md-end">{{ __('Province') }}</label>
                                <div class="col-md-6">
                                    <select name="province_id" id="ps-prov" class="form-control"></select>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="ps-mun" class="col-md-4 col-form-label text-md-end">{{ __('City') }}</label>
                                <div class="col-md-6">
                                    <select name="municipality_id" id="ps-mun" class="form-control"></select>
                                </div>
                            </div>
                            <script>
                                // Create the selector and pass in the DOM elements.
                                var provinceSelect = document.getElementById('ps-prov');
                                var municipalitySelect = document.getElementById('ps-mun');
                                new Pselect().create(provinceSelect, municipalitySelect);
                            </script>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-goodYellow" data-bs-dismiss="modal">{{ __('Close') }}
                            </button>
                            <button type="button" onclick="validateEstablishment()" class="btn btn-goodYellow">{{ __('Create establishment') }}</button>
                        </div>
                    </form>
                </div>
            </div>
    </div>
    <div class="container">
        <header class="page-heading">
            <h1>{{ __('My establishment') }}</h1>
            <p>{{ __('Register the establishment associated with your account.') }}</p>
        </header>
        @if (session('status'))
            <div class="alert alert-info" role="status">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="text-center">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                {{ __('Create establishment') }}
            </button>
        </div>
    </div>
@endsection
