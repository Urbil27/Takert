@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row">
<h3 style="padding-top: 6px;">Carta de comidas</h3>
<button class="btn"><i class="fas fa-cog"></i></button>
    </div>
</div>
<div class="container border">
    <div class="row border">
        <h4 class="" style="padding-top:6px;">Bocadillos</h4>
        <button class="btn"><i class="fas fa-cog"></i></button>
    </div>
    <div class="row">
        <div class="container col-xl-3 col-md-4 col-xs-5 col-sm-5">
            <div class="row bg-lightGray">
               <button class="btn text-white"><i class="fas fa-cog"></i></button>
            </div>
            <div class="row">
                <img class="col-12" style="padding-top:6px;" src="/img/foto-bocata.png"  alt="Foto bocata">
            </div>
            <div class="row">
                <h4 class="col-8"style="padding-top:6px;">Vegetal</h4>
            </div>
            <div class="row">
                <p class="col-12">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Veritatis rem eaque doloribus laboriosam, similique error unde provident dolore officiis, quaerat praesentium ratione laudantium deserunt at quos ab reprehenderit molestias quo?

                </p>
            </div>
            <div class="row">
                <h4 class="col-12 text-right">8,20€</h4>
            </div>
        </div>
        
    </div>
    <div class="row">
        <div class="container col-xl-3 col-md-4 col-xs-5 col-sm-5">
            <button class="col-12 bg-white rounded shadow-sm text-center clicable" style=" border-width: 0px!important;" data-toggle="modal" data-target="#exampleModal">
           
                <div class="text-brown" style="font-size:100px;">
                    +
                </div> 
                <div class="text-lightBrown" style="font-size: 30px; padding-bottom:40px;">
                    Nuevo producto
                </div>
            </button>
        </div>
    </div>
</div>
<div class="container">
    <button class="col-12 bg-white rounded shadow-sm text-center clicable" style=" border-width: 0px!important;" data-toggle="modal" data-target="#exampleModal">
           
        <div class="text-brown" style="font-size:100px;">
            +
        </div> 
        <div class="text-lightBrown" style="font-size: 30px; padding-bottom:40px;">
            Nueva sección
        </div>
    </button>
</div>
@endsection