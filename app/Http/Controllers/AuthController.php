<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller {

    public function register( UserRequest $request ) {
        $validatedData = $request->validated();
        $user = User::create( [
            'name'=>$validatedData[ 'name' ],
            'email'=>$validatedData[ 'email' ],
            'password'=>bcrypt( $validatedData[ 'password' ] )
        ] );

        return response()->json( [ 'message'=>'Usuario registrado correctamente' ], Response::HTTP_CREATED );
    }

    public function login( LoginRequest $request ) {
        $validateData = $request->validated();
        $credentials = [
            'email'=>$validateData[ 'email' ],
            'password'=>$validateData[ 'password' ] ];
            try {
                if ( !$token = JWTAuth::attempt( $credentials ) ) {
                    return response()->json( [ 'error'=>'Usuario o Contraseña invalida' ], Response::HTTP_UNAUTHORIZED );
                }

            } catch( JWTException ) {
                return response()->json( [ 'error'=>'No se pudo generar el token' ], Response::HTTP_INTERNAL_SERVER_ERROR );

            }
            return response()->json( [ 'token'=>$token ] );

        }

        public function who() {
            $user = auth()->user();
            return response()->json( $user );
        }
    }
