<?php

namespace App\Http\Controllers;

use App\Models\Ajuste;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AjusteController extends Controller
{
    /**
     * Mostrar la vista de ajustes
     */
     
    public function index()
    {
        // Pasar datos del primer registro de la tabla ajustes a la vista
        $ajuste = Ajuste::first();
        // Si lo quisiera cargar desde un archivo JSON que esta en una API externa:
        // $jsonData = file_get_contents('https://api.example.com/divisas');
        // $divisas = json_decode($jsonData, true);
        $jsonData = file_get_contents(storage_path('app/public/divisas.json'));
        $divisas = json_decode($jsonData, true);
        return view('admin.ajustes.index',compact('divisas', 'ajuste'));
    }

    /**
     * Mostrar el formulario para crear un nuevo ajuste.
     */
     
    public function create()
    {
        //
    }

    /**
     * Almacenar un ajuste recién creado en el almacenamiento.
     */
     
    public function store(Request $request)
    {
        // Buscar el primer registro de ajustes
        $ajuste = Ajuste::first();
        
        //  $request->validate([
        $rules = [
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string|max:255',
            'sucursal' => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'divisa' => 'required|string|max:10',
            'pagina_web' => 'nullable|url|max:255',
        ];

        // Si ya existe un ajuste, el logo y la imagen de login no son obligatorios
        if ($ajuste) {
            $rules['logo'] = 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048';
            $rules['imagen_login'] = 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048';
        } else {
            $rules['logo'] = 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048';
            $rules['imagen_login'] = 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048';
        }

        $request->validate($rules);

        if (!$ajuste) { // Si no existe un ajuste
            $ajuste = new Ajuste(); // Crear una nueva instancia de Ajuste
        }

        // Asignar los datos recibidos del formulario al modelo Ajuste
        $ajuste->nombre = $request->nombre;
        $ajuste->descripcion = $request->descripcion;
        $ajuste->sucursal = $request->sucursal;
        $ajuste->direccion = $request->direccion;
        $ajuste->telefono = $request->telefono;
        $ajuste->email = $request->email;
        $ajuste->divisa = $request->divisa;
        $ajuste->pagina_web = $request->pagina_web;   
        
        // Manejar la carga del logo
        if ($request->hasFile('logo')) { // Valida si el archivo regsitrado en el campo logo fue subido
            // Validar si existe un logo previo para eliminarlo
            if ($ajuste->logo && Storage::disk('public')->exists($ajuste->logo)) {
                // Eliminar el logo anterior si existe
                Storage::disk('public')->delete($ajuste->logo);
            }
            // Guardar el nuevo logo
            $ajuste->logo = $request->file('logo')->store('logos', 'public');
        }

        // Manejar la carga del logo de login
        // Validar si se ha subido una nueva imagen de login
        if ($request->hasFile('imagen_login')) {
            // Validar si existe una imagen de login previa para eliminarla
            if ($ajuste->imagen_login && Storage::disk('public')->exists($ajuste->imagen_login)) {
                // Eliminar la imagen de login anterior si existe
                Storage::disk('public')->delete($ajuste->imagen_login);
            }
            // Guardar la nueva imagen de login
            $ajuste->imagen_login = $request->file('imagen_login')->store('imagenes_login', 'public');
        }
        
        $ajuste->save();
        
        
    }

    /**
     * Mostrar el ajuste especificado.
     */
    public function show(Ajuste $ajuste)
    {
        //
    }

    /**
     * Mostrar el formulario para editar el ajuste especificado.
     */
    public function edit(Ajuste $ajuste)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     * Actualizar el ajuste especificado en el almacenamiento.
     */
    public function update(Request $request, Ajuste $ajuste)
    {
        //
    }

    /**
     * Eliminar el ajuste especificado del almacenamiento.
     */
    public function destroy(Ajuste $ajuste)
    {
        //
    }
}
