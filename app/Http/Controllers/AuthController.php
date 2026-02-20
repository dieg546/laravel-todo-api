<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\ProfileRequest;
use App\Http\Requests\RegistroRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //

    public function register(RegistroRequest $request){

        $data = $request->validated();

        $user = User::create([
            "name"=>$data['name'],
            "email"=>$data["email"],
            "password"=>$data["password"]
        ]);

        //Se crea un TOKEN especial para hacer la verificacion con SANCTUM de LARAVEL.

        $email = $user->email;
        $name = $user->name;

        return [
            "Message" => "Comunicando con API",
            "name" => $name,
            "email" => $email,
            "token" => $user->createToken('token')->plainTextToken
        ];

    }

    public function login(LoginRequest $request){

        $data = $request->validated();
        
        // Hacemos el attempt para verificar el usuario
        if(!Auth::attempt($data)){

            return [
                "errors" => "Credenciales incorrectas."
            ];

        }   

        //Obtenemos el usuario que ha iniciado sesion

        $user = Auth::user();
        
        //Se crea un TOKEN especial para hacer la verificacion con SANCTUM de LARAVEL.

        $apiValues["email"] = $data["email"];
        $apiValues["name"] = $user->name;
        $apiValues["token"] = $user->createToken("token")->plainTextToken;

        return [

            "Message" => "Estamos en el LOGIN, todo OK.",
            "data"=>$apiValues

        ];


    }

    public function profile(ProfileRequest $request){

        $data = $request->validated();
        
        $user = Auth::user();
        
        $user->name = $data["name"];
        $user->email = $data["email"];
        
        $user->save();

        return[
            "message"=>"Todo BIEN",
            "user"=>$user
        ];

    }


    public function logout(Request $request){

        $user = $request->user();

        $user->currentAccessToken()->delete();

        return[
            "Message"=> "Cerramos sesion del usuario",
            "user"=>$user
        ];

    }

}
