<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class ProductController extends Controller {

    public function index( Request $request ) {
        $par_page = $request->query( 'par_page', 10 );
        $page = $request->query( 'page', 0 );
        $offSet = $page*$par_page;

        $product = Product::skip( $offSet )->take( $par_page )->get();

        return response()->json( $product );

    }

    public function store( Request $request ) {
        try {
            $validateData = $request->validate( [
                'name'=>'required|string|max:255',
                'description'=>'required|max:2000',
                'precio'=>'required|numeric',
                'category_id'=>'required|exists:category,id'

            ] );
            $product = Product::create( $validateData );

            return response()->json( $product );
        } catch( ValidationException $e ) {

            return response()->json( [ 'error'=>$e ->errors() ], Response::HTTP_UNPROCESSABLE_ENTITY );

        }
    }

    public function update( UpdateProductRequest $request, Product $product ) {
        try {
            $validateData = $request->validated();
            $product->update( $validateData );
            return response()->json( [
                'message' => 'Producto actualizado correctamente',
                'data' => $product
            ] );
        } catch( Exception $e ) {
            return response()->json( [ 'error'=>$e ], Response::HTTP_INTERNAL_SERVER_ERROR );

        }

    }

    public function destroy(Product $product){
        $product->delete();
         return response()->json( [
                'message' => 'Producto se elimino correctamete',
                'data' => $product
            ] );
    }
}
