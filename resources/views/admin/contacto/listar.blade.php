@extends('adminlte::page')

@section('title', 'Lista de contactos')

@section('content_header')
    <h1>Lista de contactos</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <a href="/contacto/crear" class="btn btn-primary">Nuevo contacto</a>    
            <table class="table table-striped table-hover">
                <thead>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Nro Whatsapp</th>
                    <th>Acción</th>
                </thead>
                <tbody>
                    @foreach($contactos AS $contacto)
                        <tr>
                            <td>{{$contacto->id}}</td>
                            <td>{{$contacto->nombre}}</td>
                            <td>{{$contacto->nro_whatsapp}}</td>
                            <td>
                                <a href="" class="btn btn-warning"><i class="fa fa-edit"></i></a>
                                <button class="btn btn-danger"><i class="fa fa-trash"></i></button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@stop