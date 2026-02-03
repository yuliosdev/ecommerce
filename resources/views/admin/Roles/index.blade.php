@extends('layouts.admin')
@section('content')
    <style>

    </style>

    <div class="col-12 card pag-card">
        <h1 class="m-0">
            <i class="bi bi-shield-check me-2"></i>Gestión de Roles
        </h1>
    </div>

    <div class="card pag-card mt-4">
        <div class="row">
            <div class="col-md-12  d-flex justify-content-end align-items-center mt-3 pe-5">
                <button class="btn btn-primary" x-on:click="$dispatch('open-modal-modal-create')">
                    <i class="fas fa-plus"></i> Crear Rol
                </button>
{{-- 

                <a href="{{ route('admin.roles.create') }}" class="mt-4 me-4 botapp color-primary d-md-auto">
                    <i class="bi bi-plus bot_icocenter"></i>Crear Nuevo Rol
                </a> --}}
            </div>
        </div>
        <div class="row col-12">
            <div class="table-responsive ps-5 pe-5 pb-5">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Nombre del Rol</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $nro = ($roles->currentPage() - 1) * $roles->perPage() + 1;
                        @endphp

                        @foreach ($roles as $role)
                            <tr>
                                <td>{{ $nro++ }}</td>
                                <td>{{ $role->name }}</td>
                                <td class="d-flex">
                                    <div class="btn-circular color-success btn-content">
                                        <a href="#">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <div class="tooltip">Editar registro</div>
                                    </div>

                                    <div class="btn-circular color-primary btn-content">
                                        <a href="{{ route('admin.roles.show', $role->id) }}"
                                            onclick="openShowModal(event, {{ $role->id }})">
                                            <i class="fa-regular fa-eye thin"></i>
                                        </a>
                                        <div class="tooltip">Ver registro</div>
                                    </div>

                                    <form action="" method="POST" class="btn-content">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"class="btn-circular color-danger"
                                            onclick="return confirm('¿Estás seguro de que deseas eliminar este rol?')"><i class="far fa-trash-alt"></i>
                                        </button>
                                        <div class="tooltip">Eliminar registro</div>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if ($roles->haspages())
                    <div class="d-flex justify-content-end mt-4 me-3 text-muted">
                        <div class="me-3 align-self-center">
                            Mostrando {{ $roles->firstItem() }} a {{ $roles->lastItem() }} de
                            {{ $roles->total() }} registros
                        </div>
                        {{ $roles->links('pagination::bootstrap-4') }}

                    </div>
                @endif
            </div>
        </div>
    </div>
    {{-- Modal Create --}}
    <x-modal id="modal-create" title="Crear usuario" size="modal-lg">
        @include('admin.Roles.create')
    </x-modal>
@endsection

