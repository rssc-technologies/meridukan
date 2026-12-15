<?php

namespace App\Http\Controllers\Api\Shopkeeper;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Resources\ShopkeeperNotificationResource;
use App\Models\UserNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class ShopkeeperNotificationController extends BaseApiController
{
    // public function index(Request $request): JsonResponse
    // {
    //     try {

    //         $lang = strtolower(
    //             $request->header('lang')
    //             ?? $request->header('Accept-Language', 'en')
    //         );

    //         $perPage = max(1, min((int) $request->integer('per_page', 10), 100));

    //         $notifications = UserNotification::query()
    //             ->where('user_id', (int) $request->user()->id)
    //             ->latest('id')
    //             ->paginate($perPage);

    //         return $this->successResponse(
    //             $lang === 'hi'
    //                 ? 'डेटा सफलतापूर्वक प्राप्त हुआ।'
    //                 : 'Data fetched successfully',
    //             [
    //                 'notifications' => ShopkeeperNotificationResource::collection(
    //                     $notifications->getCollection()
    //                 )->resolve(),

    //                 'pagination' => [
    //                     'current_page' => $notifications->currentPage(),
    //                     'last_page'    => $notifications->lastPage(),
    //                     'per_page'     => $notifications->perPage(),
    //                     'total'        => $notifications->total(),
    //                 ],
    //             ]
    //         );

    //     } catch (Throwable $exception) {

    //         return $this->exceptionResponse(
    //             $exception,
    //             $lang === 'hi'
    //                 ? 'इस समय सूचनाएँ प्राप्त नहीं की जा सकीं। कृपया पुनः प्रयास करें।'
    //                 : 'Unable to fetch notifications right now. Please try again.'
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

        $perPage = max(1, min((int) $request->integer('per_page', 10), 100));

        $notifications = UserNotification::query()
            ->where('user_id', (int) $request->user()->id)
            ->latest('id')
            ->paginate($perPage);

        // Language wise response
        $notifications->getCollection()->transform(function ($notification) use ($lang) {

            $notification->title = $lang === 'hi'
                ? ($notification->title_hi ?: $notification->title)
                : $notification->title;

            $notification->message = $lang === 'hi'
                ? ($notification->message_hi ?: $notification->message)
                : $notification->message;

            $notification->type = $lang === 'hi'
                ? ($notification->type_hi ?: $notification->type)
                : $notification->type;

            return $notification;
        });

        return $this->successResponse(
            $lang === 'hi'
                ? 'डेटा सफलतापूर्वक प्राप्त हुआ।'
                : 'Data fetched successfully',
            [
                'notifications' => ShopkeeperNotificationResource::collection(
                    $notifications->items()
                )->resolve(),

                'pagination' => [
                    'current_page' => $notifications->currentPage(),
                    'last_page'    => $notifications->lastPage(),
                    'per_page'     => $notifications->perPage(),
                    'total'        => $notifications->total(),
                ],
            ]
        );

    } catch (Throwable $exception) {

        return $this->exceptionResponse(
            $exception,
            $lang === 'hi'
                ? 'इस समय सूचनाएँ प्राप्त नहीं की जा सकीं। कृपया पुनः प्रयास करें।'
                : 'Unable to fetch notifications right now. Please try again.'
        );
    }
}
    

    public function markAsRead(Request $request): JsonResponse
    {
        $lang = strtolower(
            $request->header('lang')
            ?? $request->header('Accept-Language', 'en')
        );
    
        $request->validate([
            'notification_id' => 'required|integer',
        ]);
    
        try {
    
            $notification = UserNotification::query()
                ->where('user_id', (int) $request->user()->id)
                ->where('id', $request->notification_id)
                ->first();
    
            if (! $notification) {
    
                return $this->errorResponse(
                    $lang === 'hi'
                        ? 'नोटिफिकेशन नहीं मिला।'
                        : 'Notification not found',
                    404
                );
            }
    
            $notification->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    
            return $this->successResponse(
                $lang === 'hi'
                    ? 'नोटिफिकेशन को पढ़ा हुआ चिन्हित कर दिया गया।'
                    : 'Notification marked as read',
                [
                    'notification' => (new ShopkeeperNotificationResource($notification))->resolve(),
                ]
            );
    
        } catch (Throwable $exception) {
    
            return $this->exceptionResponse(
                $exception,
                $lang === 'hi'
                    ? 'इस समय नोटिफिकेशन अपडेट नहीं किया जा सका। कृपया पुनः प्रयास करें।'
                    : 'Unable to mark notification as read right now. Please try again.'
            );
        }
    }
}
