@extends('layouts.admin')
@section('content')
    <h1>Creación de un nuevo Rol</h1>
    <hr>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Llene los campos del formulario</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.roles.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name">Nombre del Rol (*)</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-person-badge-fill d-flex align-items-center"></i>
                                    </span>
                                    <input type="text" name="name" id="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        placeholder="Ingrese el nombre del rol" required value="{{ old('name') }}"
                                        oninput="this.style.textTransform = this.value ? 'uppercase' : '';this.value = this.value.toUpperCase();">
                                </div>
                                @error('name')
                                    <strong class="text-danger">{{ $message }}</strong>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6 d-flex gap-2">
                                <a href=" {{ url('/admin/roles') }}" class="btn btn-secondary mt-3">Cancelar</a>
                                <button type="submit" class="btn btn-primary mt-3">Crear Rol</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
