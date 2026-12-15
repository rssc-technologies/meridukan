<?php

namespace App\Http\Controllers\Api;

use App\Models\ShopCategory;
use Illuminate\Http\JsonResponse;
use Throwable;

class ShopCategoryController extends BaseApiController
{
    // public function index(): JsonResponse
    // {
    //     try {
    //         $categories = ShopCategory::query()
    //             ->where('is_active', true)
    //             ->orderBy('name')
    //             ->get(['id', 'name', 'slug']);

    //         return $this->successResponse('Shop categories fetched successfully', [
    //             'shop_categories' => $categories,
    //         ]);
    //     } catch (Throwable $exception) {
    //         return $this->exceptionResponse(
    //             $exception,
    //             'Unable to fetch shop categories right now. Please try again.'
    //         );
    //     }
    // }
    public function index(Request $request): JsonResponse
    {
        try {

            $language = strtolower($request->header('Accept-Language', 'en'));

            $categories = ShopCategory::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get();

            $categories->transform(function ($category) use ($language) {

                if ($language === 'hi') {
                    $category->name = $category->name_hi ?: $category->name;
                }

                unset($category->name_hi);

                return $category;
            });

            return $this->successResponse(
                $language === 'hi'
                    ? 'दुकान श्रेणियाँ सफलतापूर्वक प्राप्त की गईं।'
                    : 'Shop categories fetched successfully',
                [
                    'shop_categories' => $categories,
                ]
            );

        } catch (Throwable $exception) {

            return $this->exceptionResponse(
                $exception,
                $language === 'hi'
                    ? 'अभी दुकान श्रेणियाँ प्राप्त नहीं की जा सकीं। कृपया पुनः प्रयास करें।'
                    : 'Unable to fetch shop categories right now. Please try again.'
            );
        }
    }
}
