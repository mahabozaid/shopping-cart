<?php

namespace Modules\Product\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Product\Events\ProductViewed;
use Modules\Product\Services\ProductService;
class ProductController extends Controller
{
    public function __construct(
        private ProductService $productService
    ) {
    }

    public function index(Request $request)
    {
        $query = $request->input('q');
        
        $products = !empty($query) 
            ? $this->productService->search($query)
            : $this->productService->getAllProducts();

        return view('product::index', [
            'products' => $products,
            'searchQuery' => $query
        ]);
    }

    public function show(int $id)
    {
        $product = $this->productService->getProductById($id);

        // Dispatch event
        ProductViewed::dispatch($product->id);

        return view('product::show', [
            'product' => $product
        ]);
    }
}
