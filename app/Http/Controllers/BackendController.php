<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;


class BackendController extends Controller {

    private $name= [
        1 => [ "name" => 'ana', "edad" => 23 ],
        2 => [ "name" => 'luis', "edad" => 30 ],
        3 => [ "name" => 'maria', "edad" => 27 ],
        4 => [ "name" => 'carlos', "edad" => 35 ],
        5 => [ "name" => 'sofia', "edad" => 22 ],

    ];

    public function getAll() {
        return response()->json( $this->name);
    }

    public function get( int $id = 0 ) {
        foreach ( $this->name as $key => $value ) {
            if ( $key == $id ) {
                return response()->json( $value );
            }

        }
        return response()->json( ['error'=>'ID No existe'],Response::HTTP_NOT_FOUND );
    }
//otra manera sin usar el for
    /*public function get( int $id = 0 ) {
        
           if (isset($this-"name"$id])) {
    return $this-"name"$id];
}


        return response()->json( 'error' );
    }*/

        public function create(Request $request){
            $person=[
                "id"=>count($this->name)+1,
                "name"=>$request->input("name"),
                "edad"=>$request->input("edad"),
            ];
            $this->name[$person["id"]]=$person;
            return response()->json(['message'=>'Persona nueva Creada','persona'=>$person],Response::HTTP_CREATED);

        }

        public function update(Request $request, int $id){
            if(isset($this->name[$id])){
                $this->name[$id]["name"]=$request->input("name",$this->name[$id]["name"]);
                $this->name[$id]["edad"]=$request->input("edad");
 return response()->json(['message'=>'Persona Editada','persona'=>$this->name[$id]]);

            }

            return response()->json( ['error'=>'Persona No existe'],Response::HTTP_NOT_FOUND );

        }

        public function delete(int $id){
            if(isset($this->name[$id])){
                unset($this->name[$id]);
                return response()->json(["Message"=> "Persona Eliminada"]);

            }
                   return response()->json( ['error'=>'Persona No existe'],Response::HTTP_NOT_FOUND );
        }

}
