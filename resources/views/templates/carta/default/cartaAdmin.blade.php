@extends('layouts.app')
@section('mainClass', 'workspace-main')
@section('imports')
@endsection
@section('content')
    @error('imagen')
        <div class="alert alert-danger" role="alert">{{ $message }}</div>
    @enderror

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
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
                        <button type="button" class="btn btn-outline-goodYellow" data-bs-dismiss="modal">Cerrar</button>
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
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
                        <button type="button" class="btn btn-outline-goodYellow" data-bs-dismiss="modal">Cerrar</button>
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
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/add-top-note" method="post">
                    @csrf
                    <input type="hidden" name="cartaId" value="{{$carta->id}}">
                    <div class="modal-body">
                        <label for="nombre">Escribe el texto que deseas mostrar en la nota</label>
                        <textarea name="note" id="" cols="30" rows="10" class="form-control"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-goodYellow" data-bs-dismiss="modal">Cerrar</button>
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
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/add-bottom-note" method="post">
                    @csrf
                    <input type="hidden" name="cartaId" value="{{$carta->id}}">
                    <div class="modal-body">
                        <label for="nombre">Escribe el texto que deseas mostrar en la nota</label>
                        <textarea name="note" id="" cols="30" rows="10" class="form-control"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-goodYellow" data-bs-dismiss="modal">Cerrar</button>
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
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
                        <button type="button" class="btn btn-outline-goodYellow" data-bs-dismiss="modal">Cerrar</button>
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
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
                        <button type="button" class="btn btn-outline-goodYellow" data-bs-dismiss="modal">Cerrar</button>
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
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
                            <button type="button" class="btn btn-outline-goodYellow" data-bs-dismiss="modal">Cerrar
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
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="/crearProducto" id="createProductForm" method="post" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="seccionId" value="{{$seccion['id']}}">
                        <input type="hidden" name="id" value="{{$carta->id}}">
                        <input type="hidden" name="establecimientoId" value="{{$carta->establecimientoId}}">
                        <div class="modal-body">
                            <label for="imagen">Imagen</label>
                            <br>
                            <input type="file" class="form-control" name="imagen" id="customFileLang">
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
                            <button type="button" class="btn btn-outline-goodYellow" data-bs-dismiss="modal">Cerrar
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
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="/editarProducto" method="post" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="productoId" value="{{$producto->id}}">
                            <div class="modal-body">
                                <label for="imagen">Imagen</label>
                                <br>
                                <input type="file" class="form-control" name="imagen" id="customFileLang">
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
                                <button type="button" class="btn btn-outline-goodYellow" data-bs-dismiss="modal">Cerrar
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
    <div class="container carta-editor-shell">
        <header class="carta-editor-toolbar">
            <div>
                <a class="carta-editor-back" href="/misEstablecimientos/{{$carta->establecimientoId}}"><i class="fas fa-arrow-left"></i> Volver</a>
                <h1>{{$carta->nombre}}</h1>
            </div>
            <div class="carta-editor-toolbar-actions">
                <span class="carta-editor-status @if(!$carta->activado) is-hidden @endif">
                    <i class="fas fa-circle"></i> {{$carta->activado ? 'Publicada' : 'Oculta'}}
                </span>
                <a class="btn carta-editor-preview" href="/establecimientos/{{$carta->establecimientoId}}/{{$carta->id}}" target="_blank"><i class="fas fa-eye"></i><span>Vista previa</span></a>
                <button class="btn carta-editor-settings" type="button" data-bs-toggle="modal" data-bs-target="#ModalEditarCarta"><i class="fas fa-sliders"></i><span>Configuración</span></button>
            </div>
        </header>

        <div class="carta-editor-layout">
            <aside class="carta-editor-sidebar">
                <p class="carta-editor-eyebrow">Estructura</p>
                @foreach($secciones as $seccion)
                    <button class="carta-editor-nav-item" type="button" data-bs-toggle="modal" data-bs-target="#ModalEditarSeccion{{$seccion['id']}}">
                        <span>{{substr($seccion['nombre'],0,1)}}</span>
                        <strong>{{$seccion['nombre']}}</strong>
                        <em>{{count($seccion['productos'])}}</em>
                    </button>
                @endforeach
                <button class="carta-editor-add-section" type="button" data-bs-toggle="modal" data-bs-target="#ModalCrearSeccion"><i class="fas fa-plus"></i> Nueva sección</button>
            </aside>

            <main class="carta-editor-content">
                @if($carta->topNotes != null)
                    <div class="carta-editor-note">
                        <span>Nota superior</span>
                        <p>{{$carta->topNotes}}</p>
                        <button type="button" data-bs-toggle="modal" data-bs-target="#EditTopNotesModal" aria-label="Editar nota superior"><i class="fas fa-pen"></i></button>
                    </div>
                @else
                    <button class="carta-editor-note carta-editor-note-empty" type="button" data-bs-toggle="modal" data-bs-target="#TopNotesModal"><i class="fas fa-plus"></i><span>Añadir nota superior</span></button>
                @endif

                @foreach($secciones as $seccion)
                    <section class="carta-editor-section">
                        <header>
                            <div><span>Sección</span><h2>{{$seccion['nombre']}}</h2></div>
                            <button type="button" data-bs-toggle="modal" data-bs-target="#ModalEditarSeccion{{$seccion['id']}}"><i class="fas fa-pen"></i><span>Editar</span></button>
                        </header>
                        <div class="carta-editor-products">
                            @foreach($seccion['productos'] as $producto)
                                <article class="carta-editor-product @if(!$producto->activado) is-hidden @elseif($producto->agotado) is-sold-out @endif">
                                    @if($producto->imagen != null)
                                        <img src="{{asset('storage/'.$producto->imagen)}}" alt="{{$producto->titulo}}">
                                    @else
                                        <div class="carta-editor-product-placeholder"><i class="fas fa-utensils"></i></div>
                                    @endif
                                    <div class="carta-editor-product-copy">
                                        <div class="carta-editor-product-name">
                                            <h3>{{$producto->titulo}}</h3>
                                            @if($producto->agotado)<span>Agotado</span>@elseif(!$producto->activado)<span>Oculto</span>@endif
                                        </div>
                                        @if($producto->descripcion)<p>{{$producto->descripcion}}</p>@endif
                                    </div>
                                    <strong class="carta-editor-product-price">{{$producto->precio}}€</strong>
                                    <button type="button" data-bs-toggle="modal" data-bs-target="#ModalEditarProducto{{$producto->id}}" aria-label="Editar {{$producto->titulo}}"><i class="fas fa-ellipsis"></i></button>
                                </article>
                            @endforeach
                            <button class="carta-editor-add-product" type="button" data-bs-toggle="modal" data-bs-target="#ModalCrearProducto{{$seccion['id']}}"><i class="fas fa-plus"></i><span>Añadir producto</span></button>
                        </div>
                    </section>
                @endforeach

                @if($carta->bottomNotes != null)
                    <div class="carta-editor-note carta-editor-note-bottom">
                        <span>Nota inferior</span>
                        <p>{{$carta->bottomNotes}}</p>
                        <button type="button" data-bs-toggle="modal" data-bs-target="#EditBottomNotesModal" aria-label="Editar nota inferior"><i class="fas fa-pen"></i></button>
                    </div>
                @else
                    <button class="carta-editor-note carta-editor-note-empty" type="button" data-bs-toggle="modal" data-bs-target="#BottomNotesModal"><i class="fas fa-plus"></i><span>Añadir nota inferior</span></button>
                @endif
            </main>
        </div>
    </div>

@endsection
