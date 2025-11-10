@extends('adminlte::page')

@section('title', 'Crear nuevo usuario')

@section('content_header')
    <h1>Crear nuevo usuario</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <form action="/usuario" method="post">
                        @csrf
                        <label for="">Ingrese nombre:</label>
                        <input type="text" name="name" class="form-control">
                        <br>
                        <label for="">Ingrese correo:</label>
                        <input type="text" name="email" class="form-control">
                        <br>
                        <label for="">Ingrese contraseña:</label>
                        <input type="password" name="password" class="form-control">
                        <br>
                        <input type="submit" value="Guardar usuario" class="btn btn-primary">
                    </form>
                </div>
            </div>            
        </div>
    </div>
@stop