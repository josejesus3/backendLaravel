<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class QueriesController extends Controller {
    public function getAll() {
        $product = Product::all();
        return response()->json( $product );
    }

    public function getId( int $id = 0 ) {

        $product = Product::find( $id );

        if ( !$product ) {
            return response()->json( [
                'message' => 'Producto no encontrado'
            ], 404 );

        }

        return response()->json( $product );

    }

    public function getNames() {
        $product = Product::select( 'name' )
        ->orderBy( 'name' )->get();

        return response()->json( $product );
    }

    public function searchName( string $name, float $precio ) {
        $products = Product::where( 'name', $name )->where( 'precio', '>', $precio )->select('name','description')->orderBy('name','desc')->get();
        return response()->json( $products );

    }

    public function searchString(string $value){
        $products=Product::where('description','like',"%{$value}%")
        ->orWhere('name','like',"%{$value}%")
        ->get();

        return response()->json($products);
    }
    public function avancedSearch(Request $request){
        $product=Product::where(function($query)use ($request){
            if($request->input('name')){
                $query->where('name','like',"%{$request->input("name")}%");
            }
        })
        ->where(function($query)use ($request){
            if($request->input('description')){
                $query->where('description','like',"%{$request->input("description")}%");
            }
        })->get();

        return response()->json($product);

    }


    public function join(){
        $product=Product::join('category', 'product.category_id','=','category.id')
        ->select('product.*','category.name as category')
        ->get();
         return response()->json($product);

    }

    public function create( Request $request ) {
        $product = Product::create( $request->all() );
        return response()->json( [
            'message' => 'Producto creado correctamente',
            'data' => $product
        ], 201 );
    }

    public function update( Request $request, int $id ) {
        $product = Product::find( $id );
        if ( !$product ) {
            return response()->json( [
                'message' => 'Producto no encontrado'
            ], 404 );
        }
        $product->update( $request->all() );
        return response()->json( [
            'message' => 'Producto actualizado correctamente',
            'data' => $product
        ] );

    }
}
