<?php

namespace App\Http\Controllers\Api\Public;

use App\Models\Product;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    /**
     * Index
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $products = Product::query()
            ->with('category', 'ratings.customer')
            ->withAvg('ratings', 'rating')
            ->when(request()->has('search'), function ($query) {
                $query->where('title', 'like', '%' . request()->search . '%');
            })
            ->paginate(5);

        // Format ratings_avg_rating safely to 1 decimal place as a number
        $products->getCollection()->transform(function ($product) {
            if (!is_null($product->ratings_avg_rating)) {
                $product->ratings_avg_rating = round((float) $product->ratings_avg_rating, 1);
            }
            return $product;
        });

        return response()->json([
            'success' => true,
            'message' => 'List Produk',
            'data'    => $products
        ]);
    }

    /**
     * ProductPopular
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function productPopular()
    {
        $products = Product::query()
            ->with('category', 'ratings.customer')
            ->withAvg('ratings', 'rating')
            ->withCount(['ratings' => function ($query) {
                $query->where('rating', '>=', 4);
            }])
            ->when(request()->has('search'), function ($query) {
                $query->where('title', 'like', '%' . request()->search . '%');
            })
            ->orderBy('ratings_count', 'desc')
            ->limit(5)
            ->get();

        $products->transform(function ($product) {
            if (!is_null($product->ratings_avg_rating)) {
                $product->ratings_avg_rating = round((float) $product->ratings_avg_rating, 1);
            }
            return $product;
        });

        return response()->json([
            'success' => true,
            'message' => 'List Produk Terpopuler',
            'data'    => $products
        ]);
    }

    /**
     * Show
     *
     * @param mixed $slug
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($slug)
    {
        $product = Product::query()
            ->with('category', 'ratings.customer')
            ->withCount('ratings')
            ->withAvg('ratings', 'rating')
            ->where('slug', $slug)
            ->firstOrFail();

        if (!is_null($product->ratings_avg_rating)) {
            $product->ratings_avg_rating = round((float) $product->ratings_avg_rating, 1);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail Produk',
            'data'    => $product
        ]);
    }
}