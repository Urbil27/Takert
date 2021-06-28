@extends('layouts.app')
@section('imports')
<script src="https://cdn.jsdelivr.net/npm/pselect.js@4.0.1/dist/pselect.min.js" ></script>
@endsection
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Registrar establecimiento</div>

                <div class="card-body">
                    <form method="POST" action="/crearEstablecimiento">
                        @csrf

                        <div class="form-group row">
                            <label for="nombre" class="col-md-4 col-form-label text-md-right">Nombre del establecimiento</label>

                            <div class="col-md-6">
                                <input id="nombre" type="text"  name="name" class="form-control">

                                    
              
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="cif" class="col-md-4 col-form-label text-md-right">CIF</label>

                            <div class="col-md-6">
                                <input id="cif" type="text" name="cif" class="form-control">

                                
              
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="nombre" class="col-md-4 col-form-label text-md-right">Calle y número</label>

                            <div class="col-md-6">
                                <input id="direccion" type="text" name="direccion" class="form-control">

              
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="nombre" class="col-md-4 col-form-label text-md-right">Provincia</label>

                            <div class="col-md-6">
                                <select name="provincia" id="ps-prov" class="form-control"></select>

              
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="nombre" class="col-md-4 col-form-label text-md-right">Municipio</label>

                            <div class="col-md-6">
                                <select name="municipio" id="ps-mun" class="form-control"></select>

              
                            </div>
                        </div>
                        
                        <script>
                            // Crear el selector pasandole los elementos del dom.
                            var prov = document.getElementById('ps-prov');
                            var mun = document.getElementById('ps-mun');
                            new Pselect().create(prov, mun);
                        </script>
                        
                        <div class="form-group row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-goodYellow text-white" >
                                    Registrar establecimiento
                                </button>

                               
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection