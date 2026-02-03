<form class="form-submit" action="{{ route('admin.roles.store') }}" method="POST">
    @csrf
    <div class="row">
        <div class="form-group col-md-6">
            <label for="name" class="fw-normal">Nombre del Rol *</label>
            <div class="input-group pt-1">
                <input type="text" name="name" id="name"
                    class="form-control @error('name') is-invalid @enderror" placeholder="Ingrese el nombre del rol"
                    required value="{{ old('name') }}"
                    oninput="this.style.textTransform = this.value ? 'uppercase' : '';this.value = this.value.toUpperCase();">
            </div>
            @error('name')
                <strong class="text-danger">{{ $message }}</strong>
            @enderror
        </div>
    </div>

    <div class="form-group col-12 d-flex  justify-content-end gap-2">
        <button type="submit" class="btn btn-primary border-primary mt-3"><i
            class="fas fa-user"></i>
            Sin vuelta
    </button>
        
        <button type="submit" class="btn btn-primary border-primary mt-3 btn-submit"><i
                class="btn-icon fas fa-save"></i>
                Crear Rol
        </button>
        <button type="button" class="btn btn-light border mt-3 " x-on:click="open = false">
            Cerrar
        </button>
        {{-- <x-slot name="footer">
                
    
            </x-slot> --}}
    </div>

</form>
