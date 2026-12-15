<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Api\BaseApiController;
use App\Models\ShopCategory;
use Illuminate\Http\JsonResponse;
use Throwable;
use Illuminate\Http\Request;
class CustomerCategoryController extends BaseApiController
{
    // public function index(): JsonResponse
    // {
    //     try {
    //         $categories = ShopCategory::query()
    //             ->where('is_active', true)
    //             ->orderBy('name')
    //             ->get(['id', 'name', 'slug', 'image_path']);
                

    //         return $this->successResponse('Data fetched successfully', [
    //             'categories' => $categories->map(fn (ShopCategory $category) => [
    //                 'id' => $category->id,
    //                 'name' => $category->name,
    //                 'slug' => $category->slug,
    //                 'image_url' => $category->image_url,
    //             ])->values(),
    //         ]);
    //     } catch (Throwable $exception) {
    //     return $this->exceptionResponse(
    //             $exception,
    //             'Unable to fetch categories right now. Please try again.'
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

            $categories = ShopCategory::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get([
                    'id',
                    'name',
                    'name_hi',
                    'slug',
                    'slug_hi',
                    'image_path'
                ]);

            return $this->successResponse(
                $lang === 'hi'
                    ? 'डेटा सफलतापूर्वक प्राप्त हुआ।'
                    : 'Data fetched successfully',
                [
                    'categories' => $categories->map(function (ShopCategory $category) use ($lang) {

                        return [
                            'id' => $category->id,
                            'name' => $lang === 'hi'
                                ? ($category->name_hi ?: $category->name)
                                : $category->name,

                            'slug' => $lang === 'hi'
                                ? ($category->slug_hi ?: $category->slug)
                                : $category->slug,

                            'image_url' => $category->image_url,
                        ];

                    })->values(),
                ]
            );

        } catch (Throwable $exception) {

            return $this->exceptionResponse(
                $exception,
                $lang === 'hi'
                    ? 'इस समय श्रेणियाँ प्राप्त नहीं की जा सकीं। कृपया पुनः प्रयास करें।'
                    : 'Unable to fetch categories right now. Please try again.'
            );
        }
    }
    
}
