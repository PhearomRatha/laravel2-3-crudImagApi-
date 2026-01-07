<?php

// ProductController
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Exists;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $product = Product::all();
            return response()->json($product, 200);
        } catch (\Throwable $th) {
            return response()->json([
                "message" => $th->getMessage(),
            ], 500);
        }
    }
    public function store(Request $request)
    {
        try {
            $request->validate([
                "name"  => ["required"],
                "price" => ["required", "numeric"],
                "image" => ["required", "image", "mimes:png,jpg"],
            ]);

            $fileName = null;
            if ($request->hasFile("image")) {
                // tmp file
                $file = $request->file("image");
                // xammp/ love.jpg
                // 12345_love.jpg
                $fileName = time() . "_" . $file->getClientOriginalName();
                $file->storeAs("Product", $fileName, "public");
                // generate url
                $image_url = asset("storage/Product/" . $fileName);
            }

            //make object
            $product        = new Product();
            $product->name  = request("name");
            $product->price = request("price");
            $product->image = $image_url;

            $product->save();

            return response()->json($product, 201);
        } catch (\Throwable $th) {
            return response()->json([
                "message" => $th->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $product = Product::findOrFail($id);
            $request->validate([
                "name"  => ["sometimes"],
                "price" => ['sometimes', "numeric"],
                "image" => ["sometimes", "image", "mimes:png,jpg"],
            ]);
            $product->name=request("name");
            $product->price=request("price");
            $fileName = $product->image;
            if ($request->hasFile("image")) {
                // remove old image before upload
                if ($product->image && Storage::disk('public') ->exists('Product/' . basename($fileName))) {
                  Storage::disk("public")->delete("Product/".basename($fileName));
                }
                // store new Image 
                $file = $request->file("image");
                $fileName= time()."_". $file->getClientOriginalName();
                   $file->storeAs("Product", $fileName, "public");
                // generate url
                $product->image = asset("storage/Product/" . $fileName);

            }
            $product->save();
            return response()->json($product,200);
        } catch (\Throwable $th) {
            return response()->json([
                "message"=>$th->getMessage()
            ],500);

        }
    }

    public function destroy($id)
    {
          try {
            $product = Product::destroy($id);
            if($product){
                return response()->json([
                    "message"=>"remove successfully"
                ],status: 200);

            }
             return response()->json([
                    "message"=>"no product found"
                ],404);   
            
          } catch (\Throwable $th) {
                  return response()->json([
                "message"=>$th->getMessage()
            ],500);
          }
    }
}
