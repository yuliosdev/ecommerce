@extends('layouts.admin')
@section('content')
    <h1>Ajustes</h1>
    <p>Gestiona la configuración de tu sitio de comercio electrónico aquí.</p>
    <hr>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Configuraciones del sistema</h4>
                </div>
                <div class="card-body">
                    <form action="{{ url('/admin/ajustes/create') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            {{-- Panel de Ajustes --}}
                            <div class="col-md-8 mb-1">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="nombre" class="form-label">Nombre (*)</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i
                                                    class="bi bi-building d-flex align-items-center"></i></span>
                                            <input type="text" name="nombre" id="nombre"
                                                class="form-control @error('nombre') is-invalid @enderror"
                                                placeholder="Nombre de la empresa..." required
                                                value ="{{ old('nombre', $ajuste->nombre ?? '') }}">
                                            @error('nombre')
                                                <div class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-8 mb-3">
                                        <label for="descripcion" class="form-label">Descripción (*)</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i
                                                    class="bi bi-tag d-flex align-items-center"></i></span>
                                            <input type="text" name="descripcion" id="descripcion"
                                                class="form-control @error('descripcion') is-invalid @enderror"
                                                placeholder="Breve descripción de la actividad o sector" required
                                                value ="{{ old('descripcion', $ajuste->descripcion ?? '') }}">
                                            @error('descripcion')
                                                <div class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="sucursal" class="form-label">Sucursal (*)</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i
                                                    class="bi bi-shop d-flex align-items-center"></i></span>
                                            <input type="text" name="sucursal" id="sucursal"
                                                class="form-control @error('sucursal') is-invalid @enderror"
                                                placeholder="Ej. Casa Matriz" required
                                                value ="{{ old('sucursal', $ajuste->sucursal ?? '') }}">
                                            @error('sucursal')
                                                <div class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="direccion" class="form-label">Dirección (*)</label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="bi bi-geo-alt d-flex align-items-center"></i>
                                            </span>
                                            <textarea name="direccion" id="direccion" rows="1" class="form-control @error('direccion') is-invalid @enderror"
                                                placeholder="Calle, Número, Ciudad y Pais" required> {{ old('direccion', trim($ajuste->direccion ?? '')) }}
                                            </textarea>
                                            @error('direccion')
                                                <div class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="telefono" class="form-label">Teléfono (*)</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i
                                                    class="bi bi-telephone d-flex align-items-center"></i></span>
                                            <input type="text" name="telefono" id="telefono"
                                                class="form-control @error('telefono') is-invalid @enderror"
                                                placeholder="Ej: +51 968745195 (073) 312545" required
                                                value ="{{ old('telefono', $ajuste->telefono ?? '') }}">
                                            @error('telefono')
                                                <div class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email (*)</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i
                                                    class="bi bi-envelope d-flex align-items-center"></i></span>
                                            <input type="email" name="email" id="email"
                                                class="form-control @error('email') is-invalid @enderror"
                                                placeholder="Ej: info@empresa.com" required
                                                value ="{{ old('email', $ajuste->email ?? '') }}">
                                            @error('email')
                                                <div class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="divisa" class="form-label">Divisa (*)</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i
                                                    class="bi bi-currency-dollar d-flex align-items-center"></i></span>
                                            <select name="divisa" id="divisa" class="form-control">
                                                <option value=""> Seleccione una divisa</option>
                                                @foreach ($divisas as $divisa)
                                                    <option value="{{ $divisa['symbol'] }}"
                                                        {{ old('divisa', $ajuste->divisa ?? '') == $divisa['symbol'] ? 'selected' : '' }}>
                                                        {{ $divisa['name'] }} ({{ $divisa['symbol'] }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('divisa')
                                                <div class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="pagina_web" class="form-label">Página Web (Opcional)</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i
                                                    class="bi bi-globe d-flex align-items-center"></i></span>
                                            <input type="url" name="pagina_web" id="pagina_web"
                                                class="form-control @error('pagina_web') is-invalid @enderror"
                                                placeholder="Ej: www.empresa.com"
                                                value ="{{ old('pagina_web', $ajuste->pagina_web ?? '') }}">
                                            @error('pagina_web')
                                                <div class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                            </div>
                            {{-- Panel de los logos: Logotipo y login --}}
                            <div class="col-md-4 mb-1">
                                <div class="row">
                                    {{-- control de la carga de la imagen del logo --}}
                                    <div class="col-md-12 mb-3">
                                        <label for="logo" class="form-label">Logo @if(!isset($ajuste) || !$ajuste->logo) (*) @endif</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i
                                                    class="bi bi-image d-flex align-items-center"></i></span>
                                            <input type="file" name="logo" id="logo"
                                                onchange="mostrarImagen(event)"
                                                class="form-control @error('logo') is-invalid @enderror" accept="image/*"
                                                @if(!isset($ajuste) || !$ajuste->logo) required @endif>
                                            @error('logo')
                                                <div class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </div>
                                            @enderror
                                        </div>
                                        <center>
                                            @if (isset($ajuste) && $ajuste->logo)
                                                <img src="{{ asset('storage/' . $ajuste->logo) }}" id="preview1" alt="Logo Actual"
                                                    class="img-fluid mb-3" style="max-height: 150px;">
                                            @else
                                                <img src="" alt="" id="preview1"
                                                    class="img-fluid mb-3" style="max-height: 150px;">
                                            @endif
                                        </center>

                                        <script>
                                            // Vista previa de la imagen seleccionada para el logo
                                            const mostrarImagen = e => document.getElementById('preview1').src = URL.createObjectURL(e.target.files[0]);
                                        </script>
                                    </div>
                                    {{-- Fin de la carga del logo --}}

                                    {{-- control de la carga de la imagen del login --}}
                                    <div class="col-md-12 mb-3">
                                        <label for="imagen_login" class="form-label">Imagen de Login @if(!isset($ajuste) || !$ajuste->imagen_login) (*) @endif</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i
                                                    class="bi bi-camera d-flex align-items-center"></i></span>
                                            <input type="file" name="imagen_login" id="imagen_login" @if(!isset($ajuste) || !$ajuste->imagen_login) required @endif
                                                onchange="mostrarImagenlogin(event)"
                                                class="form-control @error('imagen_login') is-invalid @enderror"
                                                accept="image/*">
                                            @error('imagen_login')
                                                <div class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </div>
                                            @enderror
                                        </div>
                                        <center>
                                            @if (isset($ajuste) && $ajuste->imagen_login)
                                                <img src="{{ asset('storage/' . $ajuste->imagen_login) }} " id="preview2"
                                                    alt="Imagen Login Actual" class="img-fluid mb-3"
                                                    style="max-height: 150px;">
                                            @else
                                                <img src="" alt="" id="preview2"
                                                    class="img-fluid mb-3"
                                                    style="max-height: 150px;">
                                            @endif
                                        </center>
                                        <img src="" alt="" id="preview2" class="img-fluid mb-3">
                                        <script>
                                            // Vista previa de la imagen seleccionada para el logo del login
                                            const mostrarImagenlogin = e => document.getElementById('preview2').src = URL.createObjectURL(e.target.files[0]);
                                        </script>
                                    </div>
                                    {{-- Fin de la carga del Imagen login --}}
                                </div>
                            </div>
                            <hr>
                            <div class="col-md-12 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary"><i class = "bi bi-save"></i> Guardar
                                    Cambios</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
