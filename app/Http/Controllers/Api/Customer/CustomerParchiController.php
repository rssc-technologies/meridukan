<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Api\Customer\ParchiImageUploadRequest;
use App\Http\Requests\Api\Customer\ParchiVoiceUploadRequest;
use App\Models\Parchi;
use App\Models\UserNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class CustomerParchiController extends BaseApiController
{
    public function uploadImage(ParchiImageUploadRequest $request): JsonResponse
    {
        return $this->storeParchi(
            customerId: (int) $request->user()->id,
            shopkeeperId: (int) $request->input('shopkeeper_id'),
            uploadedFile: $request->file('parchi_image'),
            type: Parchi::TYPE_IMAGE,
            note: $request->input('note'),
            storageDirectory: 'parchis/images'
        );
    }

    public function uploadVoice(ParchiVoiceUploadRequest $request): JsonResponse
    {
        return $this->storeParchi(
            customerId: (int) $request->user()->id,
            shopkeeperId: (int) $request->input('shopkeeper_id'),
            uploadedFile: $request->file('voice_file'),
            type: Parchi::TYPE_VOICE,
            note: $request->input('note'),
            storageDirectory: 'parchis/voices'
        );
    }

    private function storeParchi(
        int $customerId,
        int $shopkeeperId,
        mixed $uploadedFile,
        string $type,
        ?string $note,
        string $storageDirectory
    ): JsonResponse {
        DB::beginTransaction();
        $storedPath = null;

        try {
            $storedPath = $uploadedFile->store($storageDirectory, 'public');

            $parchi = Parchi::create([
                'customer_id' => $customerId,
                'shopkeeper_id' => $shopkeeperId,
                'type' => $type,
                'file_path' => $storedPath,
                'note' => $note,
                'status' => 'pending',
            ]);

            UserNotification::create([
                'user_id' => $shopkeeperId,
                'title' => 'New Parchi Received',
                'message' => 'A customer has uploaded a new '.$type.' parchi.',
                'type' => 'parchi_uploaded',
            ]);

            DB::commit();

            return $this->successResponse('Parchi uploaded successfully', [
                'parchi' => [
                    'id' => $parchi->id,
                    'customer_id' => $parchi->customer_id,
                    'shopkeeper_id' => $parchi->shopkeeper_id,
                    'type' => $parchi->type,
                    'file_url' => $parchi->file_url,
                    'note' => $parchi->note,
                    'status' => $parchi->status,
                    'created_at' => optional($parchi->created_at)->toDateTimeString(),
                ],
            ], 201);
        } catch (Throwable $exception) {
            DB::rollBack();

            if ($storedPath) {
                Storage::disk('public')->delete($storedPath);
            }

            return $this->exceptionResponse(
                $exception,
                'Unable to upload parchi right now. Please try again.'
            );
        }
    }
}

