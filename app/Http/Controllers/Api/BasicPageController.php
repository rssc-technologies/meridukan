<?php

namespace App\Http\Controllers\Api;

use App\Models\BasicPage;
use Illuminate\Http\JsonResponse;
use Throwable;
use Illuminate\Http\Request;

class BasicPageController extends BaseApiController
{
    private const ALLOWED_SLUGS = [
        'privacy-policy',
        'terms-conditions',
        'faq',
        'help',
        'about-us',
    ];

    // public function show(string $slug): JsonResponse
    // {
    //     try {
    //         if (! in_array($slug, self::ALLOWED_SLUGS, true)) {
    //             return $this->errorResponse('Invalid page slug.', 422);
    //         }

    //         $page = BasicPage::query()
    //             ->where('slug', $slug)
    //             ->where('is_active', true)
    //             ->first();

    //         if (! $page) {
    //             return $this->errorResponse('Requested page is not available.', 404);
    //         }

    //         return $this->successResponse('Page fetched successfully', [
    //             'title' => $page->title,
    //             'slug' => $page->slug,
    //             'content' => $page->content,
    //         ]);
    //     } catch (Throwable $exception) {
    //         return $this->exceptionResponse(
    //             $exception,
    //             'Unable to fetch page right now. Please try again.'
    //         );
    //     }
    // }
    public function show(Request $request, string $slug): JsonResponse
    {
        $language = strtolower($request->header('lang', 'en'));

        try {

            if (!in_array($slug, self::ALLOWED_SLUGS, true)) {
                return $this->errorResponse(
                    $language === 'hi'
                        ? 'अमान्य पेज स्लग।'
                        : 'Invalid page slug.',
                    422
                );
            }

            $page = BasicPage::query()
                ->where('slug', $slug)
                ->where('is_active', true)
                ->first();

            if (!$page) {
                return $this->errorResponse(
                    $language === 'hi'
                        ? 'अनुरोधित पेज उपलब्ध नहीं है।'
                        : 'Requested page is not available.',
                    404
                );
            }

            return $this->successResponse(
                $language === 'hi'
                    ? 'पेज सफलतापूर्वक प्राप्त किया गया।'
                    : 'Page fetched successfully',
                [
                    'title' =>$language === 'hi'
                        ? ($page->title_hi ?: $page->title)
                        : $page->title,
                    'slug' => $page->slug,
                    'content' => $language === 'hi'
                        ? ($page->content_hi ?: $page->content)
                        : $page->content,
                    'meta_title' => $language === 'hi'
                        ? ($page->meta_title_hi ?: $page->meta_title)
                        : $page->meta_title,
                    'meta_description' => $language === 'hi'
                        ? ($page->meta_description_hi ?: $page->meta_description)
                        : $page->meta_description,
                    'status' => $language === 'hi'
                        ? ($page->status_hi ?: $page->status)
                        : $page->status,
                ]
            );

        } catch (Throwable $exception) {

            return $this->exceptionResponse(
                $exception,
                $language === 'hi'
                    ? 'अभी पेज प्राप्त नहीं किया जा सका। कृपया पुनः प्रयास करें।'
                    : 'Unable to fetch page right now. Please try again.'
            );
        }
    }
}
