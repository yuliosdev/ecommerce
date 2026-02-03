@extends('layouts.admin')
@section('content')
    <h1>Bienvenido Usuario {{ Auth::User()->name }}</h1>
    <p>Bienvenido al panel de administración. Aquí puedes gestionar tu sitio de comercio electrónico.</p>
@endsection
