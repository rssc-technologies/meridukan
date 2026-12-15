<?php

namespace App\Http\Controllers\Api\Shopkeeper;

use App\Http\Controllers\Api\BaseApiController;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class ShopkeeperAccountController extends BaseApiController
{
    public function deleteAccount(Request $request): JsonResponse
    {
        DB::beginTransaction();

        try {
            /** @var User|null $user */
            $user = $request->user();

            if (! $user) {
                DB::rollBack();

                return $this->errorResponse('Unauthenticated request.', 401);
            }

            $user->tokens()->delete();
            $user->status = User::STATUS_INACTIVE;
            $user->save();
            $user->delete();

            DB::commit();

            return $this->successResponse('Account deleted successfully');
        } catch (Throwable $exception) {
            DB::rollBack();

            return $this->exceptionResponse(
                $exception,
                'Unable to delete account right now. Please try again.'
            );
        }
    }
}
