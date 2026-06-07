<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse 
    {
        $foods = Product::all();

        return $this->successResponse(ProductResource::collection($foods));
    }
}
