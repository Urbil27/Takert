@extends('layouts.app')
@section('imports')
    <link rel="stylesheet" href="/dropzone/dist/dropzone.css">
    <script src="dropzone/dist/dropzone.js"></script>


@endsection
@section('navAttrb')
    navbar-light bg-white mb-0 shadow-sm
@endsection
@section('content')


    <script>
        function validateProductForm(edit) {
            let productForm = edit ? document.getElementById("updateProductForm") : document.getElementById("createProductForm");
            let productTitle = edit ? document.getElementById("updateProductTitleInput").value.split(',') : document.getElementById("productTitleInput").value.split(',');
            let nameRegex = RegExp(/[A-z]{1,40}/g);
            let validName = nameRegex.test(productTitle);
            if (!validName) {
                alert("Por favor introduce un nombre de producto válido");
                return;
            }
            productForm.submit();
        }

        function validateUpdateCartaForm() {
            let updateCartaForm = document.getElementById("formUpdateCarta");
            let cartaName = document.getElementById("inputUpdateCarta").value.split(',');
            let nameRegex = RegExp(/[A-z]{1,40}/g);
            let validName = nameRegex.test(cartaName);
            if (!validName) {
                alert("Por favor introduce un nombre de carta válido");
                return;
            }
            updateCartaForm.submit();
        }


        function validateSeccionForm(edit) {
            let seccionForm = edit ? document.getElementById("formUpdateSeccion") : document.getElementById('formCreateSeccion');
            let seccionName = edit ? document.getElementById("updateSeccionInput").value.split(",") :  document.getElementById('inputNombreSeccion').value.split(',');
            let nameRegex = RegExp(/[A-z]{1,40}/g);
            let validName = nameRegex.test(seccionName);
            if (!validName) {
                alert("Por favor introduce un nombre de sección válido");
                return;
            }
            seccionForm.submit();
        }
    </script>
    <!--Modal editar notas top-->
    <div class="modal fade" id="EditTopNotesModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Añadir nota al encabezado</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="/add-top-note" method="post">
                    @csrf
                    <input type="hidden" name="cartaId" value="{{$carta->id}}">
                    <div class="modal-body">
                        <label for="nombre">Escribe el texto que deseas mostrar en la nota</label>
                        <textarea name="note" id="" cols="30" rows="10"
                                  class="form-control">{{$carta->topNotes}}</textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-goodYellow" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-goodYellow">Guardar</button>
                        <a href="/delete-top-notes/{{$carta->id}}">
                            <button type="button" class="btn btn-danger">Eliminar notas</button>
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <!--Modal editar notas bottom-->
    <div class="modal fade" id="EditBottomNotesModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Añadir nota al encabezado</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="/add-bottom-note" method="post">
                    @csrf
                    <input type="hidden" name="cartaId" value="{{$carta->id}}">
                    <div class="modal-body">
                        <label for="nombre">Escribe el texto que deseas mostrar en la nota</label>
                        <textarea name="note" id="" cols="30" rows="10"
                                  class="form-control">{{$carta->bottomNotes}}</textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-goodYellow" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-goodYellow">Guardar</button>
                        <a href="/delete-bottom-notes/{{$carta->id}}">
                            <button type="button" class="btn btn-danger">Eliminar notas</button>
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <!--Modal notas top-->
    <div class="modal fade" id="TopNotesModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Añadir nota al encabezado</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="/add-top-note" method="post">
                    @csrf
                    <input type="hidden" name="cartaId" value="{{$carta->id}}">
                    <div class="modal-body">
                        <label for="nombre">Escribe el texto que deseas mostrar en la nota</label>
                        <textarea name="note" id="" cols="30" rows="10" class="form-control"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-goodYellow" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-goodYellow">Guardar</button>


                    </div>
                </form>
            </div>

        </div>
    </div>


    <!--Modal notas bottom-->
    <div class="modal fade" id="BottomNotesModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Añadir nota al pie</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="/add-bottom-note" method="post">
                    @csrf
                    <input type="hidden" name="cartaId" value="{{$carta->id}}">
                    <div class="modal-body">
                        <label for="nombre">Escribe el texto que deseas mostrar en la nota</label>
                        <textarea name="note" id="" cols="30" rows="10" class="form-control"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-goodYellow" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-goodYellow">Guardar</button>


                    </div>
                </form>
            </div>

        </div>
    </div>


    <!-- Modal Editar carta-->
    <div class="modal fade" id="ModalEditarCarta" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Editar carta</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="/editarCarta" id="formUpdateCarta" method="post">
                    @csrf
                    <input type="hidden" name="cartaId" value="{{$carta->id}}">
                    <div class="modal-body">
                        <label for="nombre">Modificar el nombre de la carta</label>
                        <input type="text" id="inputUpdateCarta" class="form-control" name="nombre"
                               value="{{$carta->nombre}}">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-goodYellow" data-dismiss="modal">Cerrar</button>
                        <button type="button" onclick="validateUpdateCartaForm()" class="btn btn-goodYellow">Guardar
                        </button>
                        <a href="/borrarCarta/{{$carta->id}}">
                            <button type="button" class="btn btn-danger">Eliminar carta</button>
                        </a>
                        @if($carta->activado)
                            <a href="/disable-menu/{{$carta->id}}"><button type="button" class="btn btn-danger">Ocultar carta</button></a>
                        @else
                            <a href="/enable-menu/{{$carta->id}}"><button type="button" class="btn btn-success">Publicar carta</button></a>
                        @endif

                    </div>
                </form>
            </div>

        </div>
    </div>


    <!-- Modal Crear Sección -->
    <div class="modal fade" id="ModalCrearSeccion" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Crear sección</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="/crearSeccion" id="formCreateSeccion" method="post">
                    @csrf
                    <input type="hidden" name="cartaId" value="{{$carta->id}}">
                    <input type="hidden" name="establecimientoId" value="{{$carta->establecimientoId}}">

                    <div class="modal-body">
                        <label for="">Nombre</label>
                        <input name="nombre" id="inputNombreSeccion" type="text" class="form-control"
                               placeholder="Nombre de la sección">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-goodYellow" data-dismiss="modal">Cerrar</button>
                        <button type="button" onclick="validateSeccionForm(false)" class="btn btn-goodYellow">Crear</button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <!-- Modal crear producto GENERAR UN MODAL DE ESTOS POR SECCION CON DATA TARGET DISTINTOS -->
    @foreach($secciones as $seccion)
        <!-- Modal Editar seccion -->
        <div class="modal fade" id="ModalEditarSeccion{{$seccion['id']}}" tabindex="-1" role="dialog"
             aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Editar seccion</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="/editarSeccion" id="formUpdateSeccion" method="post">
                        @csrf
                        <input type="hidden" value="{{$seccion['id']}}" name="seccionId">
                        <div class="modal-body">
                            <label for="nombre">Modificar el nombre de la sección</label>
                            <input type="text" id="updateSeccionInput" class="form-control" name="nombre"
                                   value="{{$seccion['nombre']}}">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-goodYellow" data-dismiss="modal">Cerrar
                            </button>
                            <button type="button" onclick="validateSeccionForm(true)" class="btn btn-goodYellow">
                                Guardar
                            </button>
                            <a href="/borrarSeccion/{{$seccion['id']}}">
                                <button type="button" class="btn btn-danger">Eliminar sección</button>
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!--Modal crear producto-->
        <div class="modal fade" id="ModalCrearProducto{{$seccion['id']}}" tabindex="-1" role="dialog"
             aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Crear producto</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="/crearProducto" id="createProductForm" method="post" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="seccionId" value="{{$seccion['id']}}">
                        <input type="hidden" name="id" value="{{$carta->id}}">
                        <input type="hidden" name="establecimientoId" value="{{$carta->establecimientoId}}">
                        <div class="modal-body">
                            <label for="imagen">Imagen</label>
                            <br>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" name="imagen" id="customFileLang"
                                       lang="es">
                                <label class="custom-file-label" for="customFileLang">Seleccionar Imagen</label>
                            </div>
                            <br>
                            <label for="nombre">Nombre</label>
                            <input type="text" class="form-control" name="titulo" id="productTitleInput"
                                   placeholder="Nombre del producto">
                            <label for="">Descripcion o ingredientes</label>
                            <textarea name="descripcion" class="form-control" id="" cols="30" rows="5"
                                      placeholder="Descripción"></textarea>
                            <label for="">Precio</label>
                            <input type="number" class="form-control" name="precio" step="0.01" placeholder="Precio">
                            <!--checkboxes de alergenos aqui-->
                            <p>Información de alérgenos:</p>
                            <div class="overflow-auto" style="height: 100px; background-color: #f0f0f0;">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1" name="altramuz">
                                    <label class="form-check-label" for="exampleCheck1">Altramuz</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1" name="apio">
                                    <label class="form-check-label" for="exampleCheck1">Apio</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1"
                                           name="cacahuetes">
                                    <label class="form-check-label" for="exampleCheck1">Cacahuetes</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1" name="cereales">
                                    <label class="form-check-label" for="exampleCheck1">Cereales</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1"
                                           name="frutosSecos">
                                    <label class="form-check-label" for="exampleCheck1">Frutos secos</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1" name="huevos">
                                    <label class="form-check-label" for="exampleCheck1">Huevos</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1" name="lacteos">
                                    <label class="form-check-label" for="exampleCheck1">Lacteos</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1" name="moluscos">
                                    <label class="form-check-label" for="exampleCheck1">Moluscos</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1" name="mostaza">
                                    <label class="form-check-label" for="exampleCheck1">Mostaza</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1" name="sesamo">
                                    <label class="form-check-label" for="exampleCheck1">Sesamo</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1" name="soja">
                                    <label class="form-check-label" for="exampleCheck1">Soja</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1" name="sulfitos">
                                    <label class="form-check-label" for="exampleCheck1">Sulfitos</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1" name="pescado">
                                    <label class="form-check-label" for="exampleCheck1">Pescado</label>
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-goodYellow" data-dismiss="modal">Cerrar
                            </button>
                            <button type="button" onclick="validateProductForm(false)" class="btn btn-goodYellow">
                                Guardar
                            </button>

                        </div>
                    </form>
                </div>
            </div>

        </div>
        @foreach($seccion['productos'] as $producto)
            <!-- Modal Editar producto -->
            <div class="modal fade" id="ModalEditarProducto{{$producto->id}}" tabindex="-1" role="dialog"
                 aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Editar producto</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form action="/editarProducto" method="post" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="productoId" value="{{$producto->id}}">
                            <div class="modal-body">
                                <label for="imagen">Imagen</label>
                                <br>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" name="imagen" id="customFileLang"
                                           lang="es">
                                    <label class="custom-file-label" for="customFileLang">Seleccionar Imagen</label>
                                </div>
                                <br>
                                <label for="nombre">Nombre del producto</label>
                                <input type="text" class="form-control" id="updateProductTitleInput" name="nombre" value="{{$producto->titulo}}">
                                <label for="">Descripcion</label>
                                <textarea name="descripcion" class="form-control" id="" cols="30"
                                          rows="5">{{$producto->descripcion}}</textarea>
                                <label for="">Precio</label>
                                <input name="precio" type="number" class="form-control" step="0.01"
                                       value="{{$producto->precio}}">
                                <p>Información de alérgenos</p>
                                <div class="overflow-auto" style="height: 100px; background-color: #f0f0f0;">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1"
                                               name="altramuz" @if($producto->altramuz == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">Altramuz</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1" name="apio"
                                               @if($producto->apio == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">Apio</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1"
                                               name="cacahuetes" @if($producto->cacahuetes == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">Cacahuetes</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1"
                                               name="cereales" @if($producto->cereales == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">Cereales</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1"
                                               name="frutosSecos" @if($producto->frutosSecos == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">Frutos secos</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1" name="huevos"
                                               @if($producto->huevos == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">Huevos</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1"
                                               name="lacteos" @if($producto->lacteos == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">Lacteos</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1"
                                               name="moluscos" @if($producto->moluscos == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">Moluscos</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1"
                                               name="mostaza" @if($producto->mostaza == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">Mostaza</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1" name="sesamo"
                                               @if($producto->sesamo == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">Sesamo</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1" name="soja"
                                               @if($producto->soja == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">Soja</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1"
                                               name="sulfitos" @if($producto->sulfitos == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">Sulfitos</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1"
                                               name="pescado" @if($producto->pescado == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">Pescado</label>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <p>Otros controles</p>
                                    @if($producto->agotado == false)
                                        <a href="/agotado/{{$producto->id}}">
                                            <button type="button" class="btn btn-danger">Agotado</button>
                                        </a>
                                    @else
                                        <a href="/enStock/{{$producto->id}}">
                                            <button type="button" class="btn btn-success">En stock</button>
                                        </a>
                                    @endif
                                    @if($producto->activado == true)
                                        <a href="/ocultar/{{$producto->id}}">
                                            <button type="button" class="btn btn-danger">Ocultar</button>
                                        </a>
                                    @else
                                        <a href="/publicarProducto/{{$producto->id}}">
                                            <button type="button" class="btn btn-success">Publicar</button>
                                        </a>

                                    @endif
                                </div>

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-goodYellow" data-dismiss="modal">Cerrar
                                </button>
                                <button type="button" onclick="validateProductForm(true)" class="btn btn-goodYellow">Guardar</button>
                                <a href="/borrarProducto/{{$producto->id}}">
                                    <button type="button" class="btn btn-danger">Eliminar producto</button>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    @endforeach
    <div class="container">
        <div class="row">
            <h3 style="padding-top: 6px;">{{$carta->nombre}}</h3>

            <button class="btn" data-toggle="modal" data-target="#ModalEditarCarta"><i class="fas fa-cog"></i></button>
        </div>

        <div class="row">
            @if($carta->topNotes != null)
                <div class="col-11 shadow-lg bg-white"
                     style="min-height: 100px; border-radius: 30px; padding: 30px; margin-top: 20px;">
                    {{$carta->topNotes}}

                </div>
                <button class="btn col-1" data-toggle="modal" data-target="#EditTopNotesModal"><i
                        class="fas fa-cog"></i></button>
            @else
                <div class="container  pt-xl-5 pb-xl-5 pt-sm-2 pb-sm-2">
                    <button class="col-12 bg-white shadow text-center clicable"
                            style=" border-width: 0px!important; border-radius: 30px;" data-toggle="modal"
                            data-target="#TopNotesModal">

                        <div class="text-brown" style="font-size:100px;">
                            +
                        </div>
                        <div class="text-lightBrown" style="font-size: 30px; padding-bottom:40px;">
                            Añadir notas
                        </div>
                    </button>
                </div>
            @endif

        </div>
    </div>
    @foreach($secciones as $seccion)
        <div class="container shadow-lg bg-white" style="margin-top: 50px; border-radius: 30px; padding:30px;">
            <div class="row ">
                <h4 class="" style="padding-top:6px;">{{$seccion['nombre']}}</h4>
                <button class="btn" data-toggle="modal" data-target="#ModalEditarSeccion{{$seccion['id']}}"><i
                        class="fas fa-cog"></i></button>
            </div>

            @foreach($seccion['productos'] as $producto)
                <div class="row">
                    <div class="container col-12 col-xl-6 col-md-6 col-xs-9 col-sm-7">
                        <div class="row @if($producto->activado == true) bg-lightGray @else bg-danger @endif ">
                            <button class="btn text-white col-1" data-toggle="modal"
                                    data-target="#ModalEditarProducto{{$producto->id}}"><i class="fas fa-cog"></i>
                            </button>
                            @if($producto->activado == false)
                                <p class="text-white col-5 " style="margin-button:0px!important;">Producto oculto</p>
                            @endif
                        </div>
                        @if($producto->imagen != null)
                            <div class="row">
                                <img class="col-12" style="padding-top:6px;"
                                     src="{{asset('storage/'.$producto->imagen)}}" alt="{{$producto->titulo}}">
                            </div>
                        @endif
                        <div class="row">
                            <h4 class="col-8"
                                style="padding-top:6px; font-size:30px;">{{$producto->titulo}} @if($producto->agotado == true)
                                    <span class="text-danger">(Agotado)</span> @endif</h4>


                        </div>

                        <div class="row">
                            <p class="col-12">
                                {{$producto->descripcion}}

                            </p>
                        </div>
                        @if($producto->altramuz==true || $producto->apio==true || $producto->cacahuetes==true || $producto->cereales==true || $producto->crustaceo==true || $producto->frutosSecos==true || $producto->huevos==true || $producto->lacteos==true || $producto->moluscos==true || $producto->mostaza==true || $producto->sesamo==true || $producto->soja==true || $producto->sulfitos==true || $producto->pescado==true)
                            <div class="row">
                                <p class="col-12">Información de alérgenos:</p>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    @if($producto->altramuz==true)
                                        <img src="/img/alergenos/ALTRAMUZ.png" style="height: 45px;" alt="Altramuz">
                                    @endif
                                    @if($producto->apio==true)
                                        <img src="/img/alergenos/APIO.png" style="height: 45px;" alt="Apio">
                                    @endif
                                    @if($producto->cacahuetes==true)
                                        <img src="/img/alergenos/CACAHUETES.png" style="height: 45px;"
                                             altalt="Cacahuetes">
                                    @endif
                                    @if($producto->cereales==true)
                                        <img src="/img/alergenos/CEREALES.png" style="height: 45px;" altalt="Cereales">
                                    @endif
                                    @if($producto->crustaceo==true)
                                        <img src="/img/alergenos/CRUSTACEOS.png" style="height: 45px;"
                                             altalt="Crustaceo">
                                    @endif
                                    @if($producto->frutosSecos==true)
                                        <img src="/img/alergenos/FRUTOS SECOS.png" style="height: 45px;"
                                             altalt="Frutos secos">
                                    @endif
                                    @if($producto->huevos==true)
                                        <img src="/img/alergenos/HUEVOS.png" style="height: 45px;" altalt="Huevos">
                                    @endif
                                    @if($producto->lacteos==true)
                                        <img src="/img/alergenos/LACTEOS.png" style="height: 45px;" altalt="Lacteos">
                                    @endif
                                    @if($producto->moluscos==true)
                                        <img src="/img/alergenos/MOLUSCOS.png" style="height: 45px;" altalt="Moluscos">
                                    @endif
                                    @if($producto->mostaza==true)
                                        <img src="/img/alergenos/MOSTAZA.png" style="height: 45px;" altalt="Mostaza">
                                    @endif
                                    @if($producto->sesamo==true)
                                        <img src="/img/alergenos/SESAMO.png" style="height: 45px;" altalt="Sesamo">
                                    @endif
                                    @if($producto->soja==true)
                                        <img src="/img/alergenos/SOJA.png" style="height: 45px;" altalt="Soja">
                                    @endif
                                    @if($producto->sulfitos==true)
                                        <img src="/img/alergenos/SULFITOS.png" style="height: 45px;" altalt="Sulfitos">
                                    @endif
                                    @if($producto->pescado==true)
                                        <img src="/img/alergenos/PESCADO.png" style="height: 45px;" altalt="Pescado">
                                    @endif
                                </div>
                            </div>

                        @endif
                        <div class="row">
                            <h4 class="col-12 text-right" style=" font-size:30px;">{{$producto->precio}}€</h4>
                        </div>
                    </div>

                </div>
            @endforeach
            <div class="row">
                <div class="container col-12 col-xl-6 col-md-6 col-xs-9 col-sm-7 pt-xl-3 pb-xl-3 pt-2 pb-2">
                    <button class="col-12 bg-white shadow text-center clicable"
                            style=" border-width: 0px!important; border-radius:30px;" data-toggle="modal"
                            data-target="#ModalCrearProducto{{$seccion['id']}}">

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
    @endforeach
    <div class="container  pt-xl-5 pb-xl-5  pt-sm-2 pb-sm-2">
        <button class="col-12 bg-white shadow text-center clicable"
                style=" border-width: 0px!important; border-radius: 30px; margin-top: 50px;" data-toggle="modal"
                data-target="#ModalCrearSeccion">

            <div class="text-brown" style="font-size:100px;">
                +
            </div>

            <div class="text-lightBrown" style="font-size: 30px; padding-bottom:40px;">
                Nueva sección
            </div>
        </button>
    </div>
    <div class="container" style="margin-top: 50px;">
        <div class="row">
            @if($carta->bottomNotes != null)
                <div class="col-11 shadow-lg bg-white" style="min-height: 100px; border-radius: 30px; padding: 30px;">
                    {{$carta->bottomNotes}}


                </div>

                <button class="btn col-1" data-toggle="modal" data-target="#EditBottomNotesModal"><i
                        class="fas fa-cog"></i></button>

            @else
                <div class="container  pt-xl-5 pb-xl-5  pt-sm-2 pb-sm-2">
                    <button class="col-12 bg-white shadow text-center clicable"
                            style=" border-width: 0px!important; border-radius: 30px;" data-toggle="modal"
                            data-target="#BottomNotesModal">

                        <div class="text-brown" style="font-size:100px;">
                            +
                        </div>
                        <div class="text-lightBrown" style="font-size: 30px; padding-bottom:40px;">
                            Añadir notas
                        </div>
                    </button>
                </div>
            @endif
        </div>
    </div>

@endsection
