<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UsuarioContoller extends Controller
{
    public function listar(){

        $usuarios = User::get();

        return view('admin.usuario.listar', compact('usuarios'));
    }

    public function crear(){
        return view('admin.usuario.crear');
    }

    public function guardar(Request $request){
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $usuario = new User();
        $usuario->name = $request->name;
        $usuario->email = $request->email;
        $usuario->password = $request->password;
        $usuario->save();

        return redirect('usuario');
        
    }

    public function mostrar($id){
        return view('admin.usuario.mostrar');
    }

    public function editar($id){
        return view('admin.usuario.editar');
    }

    public function modificar(Request $request, $id){
        
    }

    public function eliminar($id){
        
    }
}
