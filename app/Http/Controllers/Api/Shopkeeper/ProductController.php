<?php

namespace App\Http\Controllers\Api\Shopkeeper;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Api\Shopkeeper\StoreProductRequest;
use App\Http\Requests\Api\Shopkeeper\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use App\Http\Requests\Api\Shopkeeper\ImportProductRequest;

class ProductController extends BaseApiController
{
    // public function index(Request $request): JsonResponse
    // {
    //     try {
    //         $shopkeeperId = (int) $request->user()->id;
    //         $perPage = (int) $request->integer('per_page', 10);
    //         $perPage = max(1, min($perPage, 100));

    //         $products = Product::query()
    //             ->with('category:id,name')
    //             ->where('shopkeeper_id', $shopkeeperId)
    //             ->latest('id')
    //             ->paginate($perPage);

    //         return $this->successResponse('Products fetched successfully', [
    //             'products' => ProductResource::collection($products->getCollection())->resolve(),
    //             'pagination' => [
    //                 'current_page' => $products->currentPage(),
    //                 'last_page' => $products->lastPage(),
    //                 'per_page' => $products->perPage(),
    //                 'total' => $products->total(),
    //             ],
    //         ]);
    //     } catch (Throwable $exception) {
    //         return $this->exceptionResponse(
    //             $exception,
    //             'Unable to fetch products right now. Please try again.'
    //         );
    //     }
    // }
    public function index(Request $request): JsonResponse
    {
        try {

            $lang = strtolower(
                $request->header('lang')
                ?? $request->header('Accept-Language', 'en')
            );

            $shopkeeperId = (int) $request->user()->id;

            $perPage = (int) $request->integer('per_page', 10);
            $perPage = max(1, min($perPage, 100));

            $products = Product::query()
                ->with('category:id,name,name_hi')
                ->where('shopkeeper_id', $shopkeeperId)
                ->latest('id')
                ->paginate($perPage);

            $products->getCollection()->transform(function ($product) use ($lang) {

                $product->product_name = $lang === 'hi'
                    ? ($product->product_name_hi ?: $product->product_name)
                    : $product->product_name;

                $product->name = $lang === 'hi'
                    ? ($product->name_hi ?: $product->name)
                    : $product->name;

                $product->description = $lang === 'hi'
                    ? ($product->description_hi ?: $product->description)
                    : $product->description;

                $product->status = $lang === 'hi'
                    ? ($product->status_hi ?: $product->status)
                    : $product->status;
                    
                

                //Stock Status
                $stockQuantity = (int) $product->product_stock;
                $lowStockThreshold = (int) $product->low_stock_threshold;
    
                if ($stockQuantity <= 0) {
    
                    $product->stock_status = $lang === 'hi'
                        ? 'स्टॉक में नहीं'
                        : 'Out of Stock';
    
                } elseif ($stockQuantity <= $lowStockThreshold) {
    
                    $product->stock_status = $lang === 'hi'
                        ? 'कम स्टॉक'
                        : 'Low Stock';
    
                } else {
    
                    $product->stock_status = $lang === 'hi'
                        ? 'स्टॉक में'
                        : 'In Stock';
                }


                if ($product->relationLoaded('category') && $product->category) {

                    $product->category->name = $lang === 'hi'
                        ? ($product->category->name_hi ?: $product->category->name)
                        : $product->category->name;
                }

                return $product;
            });

            return $this->successResponse(
                $lang === 'hi'
                    ? 'उत्पाद सफलतापूर्वक प्राप्त हुए।'
                    : 'Products fetched successfully',
                [
                    'products' => ProductResource::collection($products->getCollection())->resolve(),

                    'pagination' => [
                        'current_page' => $products->currentPage(),
                        'last_page' => $products->lastPage(),
                        'per_page' => $products->perPage(),
                        'total' => $products->total(),
                    ],
                ]
            );

        } catch (Throwable $exception) {

            return $this->exceptionResponse(
                $exception,
                $lang === 'hi'
                    ? 'इस समय उत्पाद प्राप्त नहीं किए जा सके। कृपया पुनः प्रयास करें।'
                    : 'Unable to fetch products right now. Please try again.'
            );
        }
    }
    

    public function store(StoreProductRequest $request): JsonResponse
    {
        $storedImagePath = null;
        DB::beginTransaction();
        $product_stock = 50;
        try {
            //$storedImagePath = $request->file('product_image')->store('products', 'public');
            
            $splitQuantity = $this->splitQuantity($request->input('unit'));
            
            $productName = $request->string('product_name')->value();
            $product = Product::create([
                'shopkeeper_id' => (int) $request->user()->id,
                //'product_category_id' => (int) $request->input('product_category_id'),
                //'product_image' => $storedImagePath,
                'product_name' => $productName,
                'slug' => Str::slug($productName),
                'name' => $productName,
                'description' => $productName,
                'product_price' => $request->input('product_price'),
                'price' => $request->input('product_price'),
                'product_stock' => $request->input('product_stock') ? (int) $request->input('product_stock') : $product_stock,
                'stock_quantity' => $request->input('product_stock') ? (int) $request->input('product_stock') : $product_stock,
                //'unit' => '1 Piece',
                'unit' => $splitQuantity['unit'],
                'unit_value' => $splitQuantity['unit_value'],
                'status' => Product::STATUS_ACTIVE,
            ]);

            $product->load('category:id,name');

            DB::commit();

            return $this->successResponse('Product added successfully', [
                'product' => (new ProductResource($product))->resolve(),
            ], 201);
        } catch (Throwable $exception) {
            DB::rollBack();

            if ($storedImagePath) {
                Storage::disk('public')->delete($storedImagePath);
            }
            dd($exception);

            return $this->exceptionResponse(
                $exception,
                'Unable to add product. Please verify submitted data and try again.'
            );
        }
    }

    // public function update(UpdateProductRequest $request, int $id): JsonResponse
    // {
    //     $shopkeeperId = (int) $request->user()->id;
    //     $product = $this->findShopkeeperProduct($shopkeeperId, $id);

    //     if (! $product) {
    //         return $this->errorResponse('Product not found or unauthorized', 404);
    //     }

    //     $newImagePath = null;
    //     $oldImagePath = $product->product_image;
    //     DB::beginTransaction();

    //     try {
    //         if ($request->hasFile('product_image')) {
    //             $newImagePath = $request->file('product_image')->store('products', 'public');
    //         }

    //         $product->fill([
    //             'product_category_id' => (int) $request->input('product_category_id'),
    //             'product_name' => $request->string('product_name')->value(),
    //             'product_price' => $request->input('product_price'),
    //             'product_stock' => (int) $request->input('product_stock'),
    //         ]);

    //         if ($newImagePath) {
    //             $product->product_image = $newImagePath;
    //         }

    //         $product->save();
    //         $product->load('category:id,name');

    //         DB::commit();

    //         if ($newImagePath && $oldImagePath) {
    //             Storage::disk('public')->delete($oldImagePath);
    //         }

    //         return $this->successResponse('Product updated successfully', [
    //             'product' => (new ProductResource($product))->resolve(),
    //         ]);
    //     } catch (Throwable $exception) {
    //         DB::rollBack();

    //         if ($newImagePath) {
    //             Storage::disk('public')->delete($newImagePath);
    //         }

    //         return $this->exceptionResponse(
    //             $exception,
    //             'Unable to update product. Please verify submitted data and try again.'
    //         );
    //     }
    // }
    
    
    public function update(UpdateProductRequest $request, int $id): JsonResponse
    {
        $shopkeeperId = (int) $request->user()->id;
        //$shopkeeperId = 22;
    
        $product = $this->findShopkeeperProduct(
            $shopkeeperId,
            $id
        );
    
        if (! $product) {
            return $this->errorResponse(
                'Product not found or unauthorized',
                404
            );
        }
    
        DB::beginTransaction();
    
        try {
            $productName = $request->string('product_name')->value();
            $productPrice = $request->input('product_price');
            $productStock = $request->input('product_stock') ? (int) $request->input('product_stock') : 50;
            
            $splitQuantity = $this->splitQuantity($request->input('unit'));
    
            $product->fill([
                'product_name' => $productName,
                'slug' => Str::slug($productName),
                'name' => $productName,
                'description' => $productName,
    
                'product_price' => $productPrice,
                'price' => $productPrice,
    
                'product_stock' => $productStock,
                'stock_quantity' => $productStock,
    
                // 'unit' => '1 Piece',
                
                'unit' => $splitQuantity['unit'],
                'unit_value' => $splitQuantity['unit_value'],
    
                'status' => Product::STATUS_ACTIVE,
            ]);
    
            $product->save();
    
            $product->load('category:id,name');
    
            DB::commit();
    
            return $this->successResponse(
                'Product updated successfully',
                [
                    'product' => (new ProductResource($product))->resolve(),
                ]
            );
        } catch (Throwable $exception) {
            DB::rollBack();
    
            return $this->exceptionResponse(
                $exception,
                'Unable to update product. Please verify submitted data and try again.'
            );
        }
    }
        
    // public function import(ImportProductRequest $request): JsonResponse
    // {
    //     DB::beginTransaction();
    
    //     try {
    //         $createdProducts = [];
    
    //         foreach ($request->input('products', []) as $index => $item) {
    
    //             $productName = trim($item['product_name']);
    
    //             $product = Product::create([
    //                 'shopkeeper_id' => (int) $request->user()->id,
    
    //                 'product_name' => $productName,
    
    //                 'slug' => Str::slug($productName),
    
    //                 'name' => $productName,
    
    //                 'description' => $productName,
    
    //                 'product_price' => $item['product_price'],
    
    //                 'price' => $item['product_price'],
    
    //                 'product_stock' => (int) $item['product_stock'],
    
    //                 'unit' => '1 Piece',
    
    //                 'stock_quantity' => (int) $item['product_stock'],
    
    //                 'status' => Product::STATUS_ACTIVE,
    //             ]);
    
    //             $createdProducts[] = $product;
    //         }
    
    //         DB::commit();
    
    //         return $this->successResponse(
    //             'Products imported successfully',
    //             [
    //                 'count' => count($createdProducts),
    //                 'products' => ProductResource::collection(
    //                     collect($createdProducts)
    //                 )->resolve(),
    //             ],
    //             201
    //         );
    
    //     } catch (Throwable $exception) {
    
    //         DB::rollBack();
    
    //         return $this->exceptionResponse(
    //             $exception,
    //             'Unable to import products. Please verify submitted data and try again.'
    //         );
    //     }
    // }
    
    private function splitQuantity($quantity): array
    {
        if ($quantity === null || trim((string) $quantity) === '') {
            return [
                'unit_value' => null,
                'unit' => null,
            ];
        }
    
        $quantity = trim((string) $quantity);
    
        if (preg_match('/^([\d.]+)\s*(.*)$/u', $quantity, $matches)) {
            return [
                'unit_value' => (float) $matches[1],
                'unit' => !empty(trim($matches[2])) ? trim($matches[2]) : null,
            ];
        }
    
        return [
            'unit_value' => null,
            'unit' => null,
        ];
    }
    
    public function import(ImportProductRequest $request): JsonResponse
    {
        DB::beginTransaction();
    
        try {
            $shopkeeperId = (int) $request->user()->id;
    
            $created = 0;
            $updated = 0;
    
            $products = [];
    
            $product_stock = 50;
            
            foreach ($request->input('products', []) as $item) {
    
                $productName = trim($item['product_name']);
                $slug = Str::slug($productName);
    
                // $existingProduct = Product::where('shopkeeper_id', $shopkeeperId)
                //     ->where('slug', $slug)
                //     ->first();
                
                // $existingProduct = Product::where('shopkeeper_id', $shopkeeperId)
                // ->where('product_name', strtolower($productName))
                // ->first();
                
                $existingProduct = Product::where('shopkeeper_id', $shopkeeperId)
                ->where('slug', $slug)
                ->first();
                            
                $splitQuantity = $this->splitQuantity($item['unit']);
    
                if ($existingProduct) {
    
                    $existingProduct->update([
                        'product_name' => $productName,
                        'name' => $productName,
                        'description' => $productName,
    
                        'product_price' => $item['product_price'],
                        'price' => $item['product_price'],
    
                        'product_stock' => $item['product_stock'] ? (int) $item['product_stock'] : $product_stock,
                        'stock_quantity' => $item['product_stock'] ? (int) $item['product_stock'] : $product_stock,                      
    
                        // 'unit' => '1 Piece',
                        'unit' => $splitQuantity['unit'],
                        'unit_value' => $splitQuantity['unit_value'],
                        'status' => Product::STATUS_ACTIVE,
                    ]);
    
                    $product = $existingProduct;
    
                    $updated++;
    
                } else {
    
                    $product = Product::create([
                        'shopkeeper_id' => $shopkeeperId,
    
                        'product_name' => $productName,
                        'slug' => $slug,
    
                        'name' => $productName,
                        'description' => $productName,
    
                        'product_price' => $item['product_price'],
                        'price' => $item['product_price'],
    
                        'product_stock' => $item['product_stock'] ? (int) $item['product_stock'] : $product_stock,
                        'stock_quantity' => $item['product_stock'] ? (int) $item['product_stock'] : $product_stock,
    
                        // 'unit' => '1 Piece',
                        'unit' => $splitQuantity['unit'],
                        'unit_value' => $splitQuantity['unit_value'],
                        'status' => Product::STATUS_ACTIVE,
                    ]);
    
                    $created++;
                }
    
                $products[] = $product;
            }
    
            DB::commit();
    
            return $this->successResponse(
                'Products imported successfully',
                [
                    'summary' => [
                        'total' => count($products),
                        'created' => $created,
                        'updated' => $updated,
                    ],
    
                    'products' => ProductResource::collection(
                        collect($products)
                    )->resolve(),
                ],
                200
            );
    
        } catch (Throwable $exception) {
    
            DB::rollBack();
    
            return $this->exceptionResponse(
                $exception,
                'Unable to import products. Please verify submitted data and try again.'
            );
        }
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $shopkeeperId = (int) $request->user()->id;
        $product = $this->findShopkeeperProduct($shopkeeperId, $id);

        if (! $product) {
            return $this->errorResponse('Product not found or unauthorized', 404);
        }

        DB::beginTransaction();

        try {
            $imagePath = $product->product_image;
            $product->delete();

            DB::commit();

            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            return $this->successResponse('Product deleted successfully');
        } catch (Throwable $exception) {
            DB::rollBack();

            return $this->exceptionResponse(
                $exception,
                'Unable to delete product right now. Please try again.'
            );
        }
    }

    public function search(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'keyword' => ['required', 'string', 'max:255'],
            ]);

            if ($validator->fails()) {
                return $this->errorResponse('Validation failed', 422, $validator->errors()->toArray());
            }

            $shopkeeperId = (int) $request->user()->id;
            $keyword = trim((string) $request->query('keyword'));
            $perPage = (int) $request->integer('per_page', 10);
            $perPage = max(1, min($perPage, 100));

            $products = Product::query()
                ->with('category:id,name')
                ->where('shopkeeper_id', $shopkeeperId)
                ->where(function ($query) use ($keyword): void {
                    $query->where('product_name', 'like', '%'.$keyword.'%')
                        ->orWhereHas('category', function ($categoryQuery) use ($keyword): void {
                            $categoryQuery->where('name', 'like', '%'.$keyword.'%');
                        });
                })
                ->latest('id')
                ->paginate($perPage);

            return $this->successResponse('Products fetched successfully', [
                'products' => ProductResource::collection($products->getCollection())->resolve(),
                'pagination' => [
                    'current_page' => $products->currentPage(),
                    'last_page' => $products->lastPage(),
                    'per_page' => $products->perPage(),
                    'total' => $products->total(),
                ],
            ]);
        } catch (Throwable $exception) {
            return $this->exceptionResponse(
                $exception,
                'Unable to search products right now. Please try again.'
            );
        }
    }

    public function export(Request $request): StreamedResponse|JsonResponse
    {
        try {
            $shopkeeperId = (int) $request->user()->id;
            $products = Product::query()
                ->with('category:id,name')
                ->where('shopkeeper_id', $shopkeeperId)
                ->latest('id')
                ->get();

            $fileName = 'shopkeeper-products-'.now()->format('Ymd_His').'.csv';

            return response()->streamDownload(function () use ($products): void {
                $handle = fopen('php://output', 'wb');

                fputcsv($handle, [
                    'Product ID',
                    'Category',
                    'Product Name',
                    'Product Price',
                    'Product Stock',
                    'Status',
                    'Created Date',
                ]);

                foreach ($products as $product) {
                    fputcsv($handle, [
                        $product->id,
                        $product->category?->name,
                        $product->product_name,
                        $product->product_price,
                        $product->product_stock,
                        $product->status,
                        optional($product->created_at)->toDateTimeString(),
                    ]);
                }

                fclose($handle);
            }, $fileName, [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]);
        } catch (Throwable $exception) {
            return $this->exceptionResponse(
                $exception,
                'Unable to export products right now. Please try again.'
            );
        }
    }

    private function findShopkeeperProduct(int $shopkeeperId, int $productId): ?Product
    {
        return Product::query()
            ->where('shopkeeper_id', $shopkeeperId)
            ->where('id', $productId)
            ->first();
    }
}
