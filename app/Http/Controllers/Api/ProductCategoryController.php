<?php

namespace App\Http\Controllers\Api;

use App\Models\ProductCategory;
use Illuminate\Http\JsonResponse;
use Throwable;

class ProductCategoryController extends BaseApiController
{
    // public function index(): JsonResponse
    // {
    //     try {
    //         $categories = ProductCategory::query()
    //             ->where('status', ProductCategory::STATUS_ACTIVE)
    //             ->orderBy('name')
    //             ->get(['id', 'name', 'slug', 'status']);

    //         return $this->successResponse('Product categories fetched successfully', [
    //             'product_categories' => $categories,
    //         ]);
    //     } catch (Throwable $exception) {
    //         return $this->exceptionResponse(
    //             $exception,
    //             'Unable to fetch product categories right now. Please try again.'
    //         );
    //     }
    // }
    public function index(Request $request): JsonResponse
    {
        try {

            $language = strtolower($request->header('Accept-Language', 'en'));

            $categories = ProductCategory::query()
                ->where('status', ProductCategory::STATUS_ACTIVE)
                ->orderBy('name')
                ->get();

            $categories->transform(function ($category) use ($language) {

                if ($language === 'hi') {
                    $category->name = $category->name_hi ?: $category->name;
                }

                // Hindi column response me mat bhejo
                unset($category->name_hi);

                return $category;
            });

            return $this->successResponse(
                $language === 'hi'
                    ? 'उत्पाद श्रेणियाँ सफलतापूर्वक प्राप्त की गईं।'
                    : 'Product categories fetched successfully',
                [
                    'product_categories' => $categories,
                ]
            );

        } catch (Throwable $exception) {

            return $this->exceptionResponse(
                $exception,
                $language === 'hi'
                    ? 'अभी उत्पाद श्रेणियाँ प्राप्त नहीं की जा सकीं। कृपया पुनः प्रयास करें।'
                    : 'Unable to fetch product categories right now. Please try again.'
            );
        }
    }
}
