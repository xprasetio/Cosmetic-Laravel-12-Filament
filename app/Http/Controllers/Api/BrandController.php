<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\BrandApiResource;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
     public function index(Request $request)
    {
        $brand = Brand::withCount(['cosmetics'])->get();
        if ($request->has('limit')){
            $brand->limit($request->input('limit'));
        }

        return BrandApiResource::collection($brand);
    }

    public function show(Brand $brand){
        $brand->load(['cosmetics','popularCosmetics']);
        $brand->loadCount(['cosmetics']);
        return new BrandApiResource($brand);
    }
}
