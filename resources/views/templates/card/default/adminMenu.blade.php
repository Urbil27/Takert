@extends('layouts.app')
@section('mainClass', 'workspace-main')
@section('imports')
@endsection
@section('content')
    @error('image')
        <div class="alert alert-danger" role="alert">{{ $message }}</div>
    @enderror

    <script>
        function validateProductForm(edit) {
            let productForm = edit ? document.getElementById("updateProductForm") : document.getElementById("createProductForm");
            let productTitle = edit ? document.getElementById("updateProductTitleInput").value.split(',') : document.getElementById("productTitleInput").value.split(',');
            let nameRegex = RegExp(/[A-z]{1,40}/g);
            let validName = nameRegex.test(productTitle);
            if (!validName) {
                alert(@json(__('Please enter a valid product name.')));
                return;
            }
            productForm.submit();
        }

        function validateUpdateMenuForm() {
            let updateMenuForm = document.getElementById("formUpdateCarta");
            let menuName = document.getElementById("inputUpdateCarta").value.split(',');
            let nameRegex = RegExp(/[A-z]{1,40}/g);
            let validName = nameRegex.test(menuName);
            if (!validName) {
                alert(@json(__('Please enter a valid menu name.')));
                return;
            }
            updateMenuForm.submit();
        }


        function validateSectionForm(edit) {
            let sectionForm = edit ? document.getElementById("formUpdateSeccion") : document.getElementById('formCreateSeccion');
            let sectionName = edit ? document.getElementById("updateSeccionInput").value.split(",") :  document.getElementById('inputNombreSeccion').value.split(',');
            let nameRegex = RegExp(/[A-z]{1,40}/g);
            let validName = nameRegex.test(sectionName);
            if (!validName) {
                alert(@json(__('Please enter a valid section name.')));
                return;
            }
            sectionForm.submit();
        }
    </script>
    <!--Modal editar notas top-->
    <div class="modal fade" id="EditTopNotesModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">{{ __('Add a header note') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <form action="/add-top-note" method="post">
                    @csrf
                    <input type="hidden" name="menu_id" value="{{$menu->id}}">
                    <div class="modal-body">
                        <label for="name">{{ __('Enter the text you want to display in the note.') }}</label>
                        <textarea name="note" id="" cols="30" rows="10"
                                  class="form-control">{{$menu->top_notes}}</textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-goodYellow" data-bs-dismiss="modal">{{ __('Close') }}</button>
                        <button type="submit" class="btn btn-goodYellow">{{ __('Save') }}</button>
                        <a href="/delete-top-notes/{{$menu->id}}">
                            <button type="button" class="btn btn-danger">{{ __('Delete notes') }}</button>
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
                    <h5 class="modal-title" id="exampleModalLabel">{{ __('Add a header note') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <form action="/add-bottom-note" method="post">
                    @csrf
                    <input type="hidden" name="menu_id" value="{{$menu->id}}">
                    <div class="modal-body">
                        <label for="name">{{ __('Enter the text you want to display in the note.') }}</label>
                        <textarea name="note" id="" cols="30" rows="10"
                                  class="form-control">{{$menu->bottom_notes}}</textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-goodYellow" data-bs-dismiss="modal">{{ __('Close') }}</button>
                        <button type="submit" class="btn btn-goodYellow">{{ __('Save') }}</button>
                        <a href="/delete-bottom-notes/{{$menu->id}}">
                            <button type="button" class="btn btn-danger">{{ __('Delete notes') }}</button>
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
                    <h5 class="modal-title" id="exampleModalLabel">{{ __('Add a header note') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <form action="/add-top-note" method="post">
                    @csrf
                    <input type="hidden" name="menu_id" value="{{$menu->id}}">
                    <div class="modal-body">
                        <label for="name">{{ __('Enter the text you want to display in the note.') }}</label>
                        <textarea name="note" id="" cols="30" rows="10" class="form-control"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-goodYellow" data-bs-dismiss="modal">{{ __('Close') }}</button>
                        <button type="submit" class="btn btn-goodYellow">{{ __('Save') }}</button>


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
                    <h5 class="modal-title" id="exampleModalLabel">{{ __('Add a footer note') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <form action="/add-bottom-note" method="post">
                    @csrf
                    <input type="hidden" name="menu_id" value="{{$menu->id}}">
                    <div class="modal-body">
                        <label for="name">{{ __('Enter the text you want to display in the note.') }}</label>
                        <textarea name="note" id="" cols="30" rows="10" class="form-control"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-goodYellow" data-bs-dismiss="modal">{{ __('Close') }}</button>
                        <button type="submit" class="btn btn-goodYellow">{{ __('Save') }}</button>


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
                    <h5 class="modal-title" id="exampleModalLabel">{{ __('Edit menu') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <form action="/edit-menu" id="formUpdateCarta" method="post">
                    @csrf
                    <input type="hidden" name="menu_id" value="{{$menu->id}}">
                    <div class="modal-body">
                        <label for="name">{{ __('Change the menu name') }}</label>
                        <input type="text" id="inputUpdateCarta" class="form-control" name="name"
                               value="{{$menu->name}}">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-goodYellow" data-bs-dismiss="modal">{{ __('Close') }}</button>
                        <button type="button" onclick="validateUpdateMenuForm()" class="btn btn-goodYellow">{{ __('Save') }}
                        </button>
                        <a href="/delete-menu/{{$menu->id}}">
                            <button type="button" class="btn btn-danger">{{ __('Delete menu') }}</button>
                        </a>
                        @if($menu->is_active)
                            <a href="/disable-menu/{{$menu->id}}"><button type="button" class="btn btn-danger">{{ __('Unpublish menu') }}</button></a>
                        @else
                            <a href="/enable-menu/{{$menu->id}}"><button type="button" class="btn btn-success">{{ __('Publish menu') }}</button></a>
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
                    <h5 class="modal-title" id="exampleModalLabel">{{ __('Create section') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <form action="/create-section" id="formCreateSeccion" method="post">
                    @csrf
                    <input type="hidden" name="menu_id" value="{{$menu->id}}">
                    <input type="hidden" name="establishment_id" value="{{$menu->establishment_id}}">

                    <div class="modal-body">
                        <label for="inputNombreSeccion">{{ __('Name') }}</label>
                        <input name="name" id="inputNombreSeccion" type="text" class="form-control"
                               placeholder="{{ __('Section name') }}">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-goodYellow" data-bs-dismiss="modal">{{ __('Close') }}</button>
                        <button type="button" onclick="validateSectionForm(false)" class="btn btn-goodYellow">{{ __('Create') }}</button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <!-- Modal crear producto GENERAR UN MODAL DE ESTOS POR SECCION CON DATA TARGET DISTINTOS -->
    @foreach($sections as $section)
        <!-- Modal Editar seccion -->
        <div class="modal fade" id="ModalEditarSeccion{{$section['id']}}" tabindex="-1" role="dialog"
             aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">{{ __('Edit section') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                    </div>
                    <form action="/edit-section" id="formUpdateSeccion" method="post">
                        @csrf
                        <input type="hidden" value="{{$section['id']}}" name="section_id">
                        <div class="modal-body">
                            <label for="name">{{ __('Change the section name') }}</label>
                            <input type="text" id="updateSeccionInput" class="form-control" name="name"
                                   value="{{$section['name']}}">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-goodYellow" data-bs-dismiss="modal">{{ __('Close') }}
                            </button>
                            <button type="button" onclick="validateSectionForm(true)" class="btn btn-goodYellow">
                                {{ __('Save') }}
                            </button>
                            <a href="/delete-section/{{$section['id']}}">
                                <button type="button" class="btn btn-danger">{{ __('Delete section') }}</button>
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!--Modal crear producto-->
        <div class="modal fade" id="ModalCrearProducto{{$section['id']}}" tabindex="-1" role="dialog"
             aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">{{ __('Create product') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                    </div>
                    <form action="/create-product" id="createProductForm" method="post" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="section_id" value="{{$section['id']}}">
                        <input type="hidden" name="menu_id" value="{{$menu->id}}">
                        <input type="hidden" name="establishment_id" value="{{$menu->establishment_id}}">
                        <div class="modal-body">
                            <label for="image">{{ __('Image') }}</label>
                            <br>
                            <input type="file" class="form-control" name="image" id="customFileLang">
                            <br>
                            <label for="productTitleInput">{{ __('Name') }}</label>
                            <input type="text" class="form-control" name="title" id="productTitleInput"
                                   placeholder="{{ __('Product name') }}">
                            <label for="description">{{ __('Description or ingredients') }}</label>
                            <textarea name="description" class="form-control" id="" cols="30" rows="5"
                                      placeholder="{{ __('Description') }}"></textarea>
                            <label for="price">{{ __('Price') }}</label>
                            <input id="price" type="number" class="form-control" name="price" step="0.01" placeholder="{{ __('Price') }}">
                            <!--checkboxes de alergenos aqui-->
                            <p>{{ __('Allergen information:') }}</p>
                            <div class="overflow-auto" style="height: 100px; background-color: #f0f0f0;">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1" name="lupin">
                                    <label class="form-check-label" for="exampleCheck1">{{ __('Lupin') }}</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1" name="celery">
                                    <label class="form-check-label" for="exampleCheck1">{{ __('Celery') }}</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1"
                                           name="peanuts">
                                    <label class="form-check-label" for="exampleCheck1">{{ __('Peanuts') }}</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1" name="cereals">
                                    <label class="form-check-label" for="exampleCheck1">{{ __('Cereals containing gluten') }}</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1"
                                           name="tree_nuts">
                                    <label class="form-check-label" for="exampleCheck1">{{ __('Tree nuts') }}</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1" name="eggs">
                                    <label class="form-check-label" for="exampleCheck1">{{ __('Eggs') }}</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1" name="dairy">
                                    <label class="form-check-label" for="exampleCheck1">{{ __('Dairy') }}</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1" name="molluscs">
                                    <label class="form-check-label" for="exampleCheck1">{{ __('Molluscs') }}</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1" name="mustard">
                                    <label class="form-check-label" for="exampleCheck1">{{ __('Mustard') }}</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1" name="sesame">
                                    <label class="form-check-label" for="exampleCheck1">{{ __('Sesame') }}</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1" name="soy">
                                    <label class="form-check-label" for="exampleCheck1">{{ __('Soy') }}</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1" name="sulphites">
                                    <label class="form-check-label" for="exampleCheck1">{{ __('Sulphites') }}</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="exampleCheck1" name="fish">
                                    <label class="form-check-label" for="exampleCheck1">{{ __('Fish') }}</label>
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-goodYellow" data-bs-dismiss="modal">{{ __('Close') }}
                            </button>
                            <button type="button" onclick="validateProductForm(false)" class="btn btn-goodYellow">
                                {{ __('Save') }}
                            </button>

                        </div>
                    </form>
                </div>
            </div>

        </div>
        @foreach($section['products'] as $product)
            <!-- Modal Editar producto -->
            <div class="modal fade" id="ModalEditarProducto{{$product->id}}" tabindex="-1" role="dialog"
                 aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">{{ __('Edit product') }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                        </div>
                        <form action="/edit-product" method="post" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="product_id" value="{{$product->id}}">
                            <div class="modal-body">
                                <label for="image">{{ __('Image') }}</label>
                                <br>
                                <input type="file" class="form-control" name="image" id="customFileLang">
                                <br>
                                <label for="updateProductTitleInput">{{ __('Product name') }}</label>
                                <input type="text" class="form-control" id="updateProductTitleInput" name="title" value="{{$product->title}}">
                                <label for="description">{{ __('Description') }}</label>
                                <textarea name="description" class="form-control" id="" cols="30"
                                          rows="5">{{$product->description}}</textarea>
                                <label for="price">{{ __('Price') }}</label>
                                <input name="price" type="number" class="form-control" step="0.01"
                                       value="{{$product->price}}">
                                <p>{{ __('Allergen information') }}</p>
                                <div class="overflow-auto" style="height: 100px; background-color: #f0f0f0;">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1"
                                               name="lupin" @if($product->lupin == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">{{ __('Lupin') }}</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1" name="celery"
                                               @if($product->celery == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">{{ __('Celery') }}</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1"
                                               name="peanuts" @if($product->peanuts == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">{{ __('Peanuts') }}</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1"
                                               name="cereals" @if($product->cereals == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">{{ __('Cereals containing gluten') }}</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1"
                                               name="tree_nuts" @if($product->tree_nuts == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">{{ __('Tree nuts') }}</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1" name="eggs"
                                               @if($product->eggs == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">{{ __('Eggs') }}</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1"
                                               name="dairy" @if($product->dairy == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">{{ __('Dairy') }}</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1"
                                               name="molluscs" @if($product->molluscs == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">{{ __('Molluscs') }}</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1"
                                               name="mustard" @if($product->mustard == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">{{ __('Mustard') }}</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1" name="sesame"
                                               @if($product->sesame == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">{{ __('Sesame') }}</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1" name="soy"
                                               @if($product->soy == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">{{ __('Soy') }}</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1"
                                               name="sulphites" @if($product->sulphites == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">{{ __('Sulphites') }}</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="exampleCheck1"
                                               name="fish" @if($product->fish == true) checked @endif>
                                        <label class="form-check-label" for="exampleCheck1">{{ __('Fish') }}</label>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <p>{{ __('Other controls') }}</p>
                                    @if($product->is_sold_out == false)
                                        <a href="/sold-out/{{$product->id}}">
                                            <button type="button" class="btn btn-danger">{{ __('Sold out') }}</button>
                                        </a>
                                    @else
                                        <a href="/in-stock/{{$product->id}}">
                                            <button type="button" class="btn btn-success">{{ __('In stock') }}</button>
                                        </a>
                                    @endif
                                    @if($product->is_active == true)
                                        <a href="/hide/{{$product->id}}">
                                            <button type="button" class="btn btn-danger">{{ __('Hide') }}</button>
                                        </a>
                                    @else
                                        <a href="/publish-product/{{$product->id}}">
                                            <button type="button" class="btn btn-success">{{ __('Publish') }}</button>
                                        </a>

                                    @endif
                                </div>

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-goodYellow" data-bs-dismiss="modal">{{ __('Close') }}
                                </button>
                                <button type="button" onclick="validateProductForm(true)" class="btn btn-goodYellow">{{ __('Save') }}</button>
                                <a href="/delete-product/{{$product->id}}">
                                    <button type="button" class="btn btn-danger">{{ __('Delete product') }}</button>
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
                <a class="carta-editor-back" href="/my-establishments/{{$menu->establishment_id}}"><i class="fas fa-arrow-left"></i> {{ __('Back') }}</a>
                <h1>{{$menu->name}}</h1>
            </div>
            <div class="carta-editor-toolbar-actions">
                <span class="carta-editor-status @if(!$menu->is_active) is-hidden @endif">
                    <i class="fas fa-circle"></i> {{$menu->is_active ? __('Published') : __('Hidden menu')}}
                </span>
                <a class="btn carta-editor-preview" href="/establishments/{{$menu->establishment_id}}/{{$menu->id}}" target="_blank"><i class="fas fa-eye"></i><span>{{ __('Preview') }}</span></a>
                <button class="btn carta-editor-settings" type="button" data-bs-toggle="modal" data-bs-target="#ModalEditarCarta"><i class="fas fa-sliders"></i><span>{{ __('Settings') }}</span></button>
            </div>
        </header>

        <div class="carta-editor-layout">
            <aside class="carta-editor-sidebar">
                <p class="carta-editor-eyebrow">{{ __('Structure') }}</p>
                @foreach($sections as $section)
                    <button class="carta-editor-nav-item" type="button" data-bs-toggle="modal" data-bs-target="#ModalEditarSeccion{{$section['id']}}">
                        <span>{{substr($section['name'],0,1)}}</span>
                        <strong>{{$section['name']}}</strong>
                        <em>{{count($section['products'])}}</em>
                    </button>
                @endforeach
                <button class="carta-editor-add-section" type="button" data-bs-toggle="modal" data-bs-target="#ModalCrearSeccion"><i class="fas fa-plus"></i> {{ __('New section') }}</button>
            </aside>

            <main class="carta-editor-content">
                @if($menu->top_notes != null)
                    <div class="carta-editor-note">
                        <span>{{ __('Header note') }}</span>
                        <p>{{$menu->top_notes}}</p>
                        <button type="button" data-bs-toggle="modal" data-bs-target="#EditTopNotesModal" aria-label="{{ __('Edit header note') }}"><i class="fas fa-pen"></i></button>
                    </div>
                @else
                    <button class="carta-editor-note carta-editor-note-empty" type="button" data-bs-toggle="modal" data-bs-target="#TopNotesModal"><i class="fas fa-plus"></i><span>{{ __('Add header note') }}</span></button>
                @endif

                @foreach($sections as $section)
                    <section class="carta-editor-section">
                        <header>
                            <div><span>{{ __('Section') }}</span><h2>{{$section['name']}}</h2></div>
                            <button type="button" data-bs-toggle="modal" data-bs-target="#ModalEditarSeccion{{$section['id']}}"><i class="fas fa-pen"></i><span>{{ __('Edit') }}</span></button>
                        </header>
                        <div class="carta-editor-products">
                            @foreach($section['products'] as $product)
                                <article class="carta-editor-product @if(!$product->is_active) is-hidden @elseif($product->is_sold_out) is-sold-out @endif">
                                    @if($product->image != null)
                                        <img src="{{asset('storage/'.$product->image)}}" alt="{{$product->title}}">
                                    @else
                                        <div class="carta-editor-product-placeholder"><i class="fas fa-utensils"></i></div>
                                    @endif
                                    <div class="carta-editor-product-copy">
                                        <div class="carta-editor-product-name">
                                            <h3>{{$product->title}}</h3>
                                            @if($product->is_sold_out)<span>{{ __('Sold out') }}</span>@elseif(!$product->is_active)<span>{{ __('Hidden') }}</span>@endif
                                        </div>
                                        @if($product->description)<p>{{$product->description}}</p>@endif
                                    </div>
                                    <strong class="carta-editor-product-price">{{$product->price}}€</strong>
                                    <button type="button" data-bs-toggle="modal" data-bs-target="#ModalEditarProducto{{$product->id}}" aria-label="{{ __('Edit') }} {{$product->title}}"><i class="fas fa-ellipsis"></i></button>
                                </article>
                            @endforeach
                            <button class="carta-editor-add-product" type="button" data-bs-toggle="modal" data-bs-target="#ModalCrearProducto{{$section['id']}}"><i class="fas fa-plus"></i><span>{{ __('Add product') }}</span></button>
                        </div>
                    </section>
                @endforeach

                @if($menu->bottom_notes != null)
                    <div class="carta-editor-note carta-editor-note-bottom">
                        <span>{{ __('Footer note') }}</span>
                        <p>{{$menu->bottom_notes}}</p>
                        <button type="button" data-bs-toggle="modal" data-bs-target="#EditBottomNotesModal" aria-label="{{ __('Edit footer note') }}"><i class="fas fa-pen"></i></button>
                    </div>
                @else
                    <button class="carta-editor-note carta-editor-note-empty" type="button" data-bs-toggle="modal" data-bs-target="#BottomNotesModal"><i class="fas fa-plus"></i><span>{{ __('Add footer note') }}</span></button>
                @endif
            </main>
        </div>
    </div>

@endsection
