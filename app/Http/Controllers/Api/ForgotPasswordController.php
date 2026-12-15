<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\ForgotPasswordRequest;
use App\Http\Requests\Api\ResetPasswordRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ForgotPasswordController extends BaseApiController
{
    // public function sendOtp(ForgotPasswordRequest $request): JsonResponse
    // {
    //     try {
    //         $email = $request->string('email')->value();
    //         $user = User::query()->where('email', $email)->first();

    //         if (! $user) {
    //             return $this->errorResponse('No active account found for this email address.', 404);
    //         }

    //         $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

    //         DB::table('password_reset_tokens')->updateOrInsert(
    //             ['email' => $email],
    //             [
    //                 'token' => Hash::make($otp),
    //                 'created_at' => now(),
    //             ]
    //         );

    //         try {
    //             Mail::raw(
    //                 'Your MeriDukan password reset OTP is '.$otp.'. It is valid for 15 minutes.',
    //                 function ($message) use ($email): void {
    //                     $message->to($email)->subject('MeriDukan Password Reset OTP');
    //                 }
    //             );
    //         } catch (Throwable $mailException) {
    //             return $this->exceptionResponse(
    //                 $mailException,
    //                 'OTP generated but email delivery failed. Please verify mail configuration and try again.'
    //             );
    //         }

    //         $data = [];
    //         if (config('app.env') === 'local') {
    //             $data['otp'] = $otp;
    //             $data['token'] = $otp;
    //         }

    //         return $this->successResponse('Password reset OTP sent successfully', $data);
    //     } catch (Throwable $exception) {
    //         return $this->exceptionResponse(
    //             $exception,
    //             'Unable to process forgot password request right now. Please try again.'
    //         );
    //     }
    // }
    public function sendOtp(ForgotPasswordRequest $request): JsonResponse
    {
        try {
    
            $lang = strtolower(
                $request->header('lang')
                ?? $request->header('Accept-Language', 'en')
            );
    
            $email = $request->string('email')->value();
    
            $user = User::query()
                ->where('email', $email)
                ->first();
    
            if (! $user) {
                return $this->errorResponse(
                    $lang === 'hi'
                        ? 'इस ईमेल पते के लिए कोई सक्रिय खाता नहीं मिला।'
                        : 'No active account found for this email address.',
                    404
                );
            }
    
            $otp = str_pad(
                (string) random_int(0, 999999),
                6,
                '0',
                STR_PAD_LEFT
            );
    
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $email],
                [
                    'token' => Hash::make($otp),
                    'created_at' => now(),
                ]
            );
            $data = [];
    
            if (config('app.env') === 'local') {
                $data['otp'] = $otp;
                $data['token'] = $otp;
            }
    
           try {

                    Mail::raw(
                        "Your MeriDukan password reset OTP is: {$otp}\n\nThis OTP is valid for 15 minutes.\n\nPlease do not share this OTP with anyone.",
                        function ($message) use ($email) {
                
                            $message->from(config('mail.from.address'), config('mail.from.name'))
                                    ->to($email)
                                    ->subject('MeriDukan Password Reset OTP');
                        }
                    );
                
                } catch (\Throwable $mailException) {
                
                    return response()->json([
                        'success' => false,
                        'message' => $mailException->getMessage(),
                        'line' => $mailException->getLine(),
                    ], 500);
                }
    
            
            return $this->successResponse(
                $lang === 'hi'
                    ? 'पासवर्ड रीसेट OTP सफलतापूर्वक भेज दिया गया।'
                    : 'Password reset OTP sent successfully',
                $data
            );
    
        } catch (Throwable $exception) {
    
            return $this->exceptionResponse(
                $exception,
                $lang === 'hi'
                    ? 'अभी पासवर्ड रीसेट अनुरोध पूरा नहीं किया जा सका। कृपया कुछ समय बाद पुनः प्रयास करें।'
                    : 'Unable to process forgot password request right now. Please try again.'
            );
        }
    }
    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        DB::beginTransaction();

        try {
            $email = $request->string('email')->value();
            $token = (string) ($request->input('token') ?? $request->input('otp'));

            $resetRow = DB::table('password_reset_tokens')->where('email', $email)->first();

            if (! $resetRow) {
                DB::rollBack();

                return $this->errorResponse('Reset token not found. Please request a new OTP.', 404);
            }

            $createdAt = Carbon::parse($resetRow->created_at);
            if ($createdAt->diffInMinutes(now()) > 15) {
                DB::table('password_reset_tokens')->where('email', $email)->delete();
                DB::rollBack();

                return $this->errorResponse('Reset token has expired. Please request a new OTP.', 422);
            }

            if (! Hash::check($token, $resetRow->token)) {
                DB::rollBack();

                return $this->errorResponse('Invalid reset token.', 422);
            }

            $user = User::query()->where('email', $email)->first();

            if (! $user) {
                DB::rollBack();

                return $this->errorResponse('No active account found for this email address.', 404);
            }

            $user->password = $request->string('password')->value();
            $user->save();
            $user->tokens()->delete();

            DB::table('password_reset_tokens')->where('email', $email)->delete();

            DB::commit();

            return $this->successResponse('Password reset successful');
        } catch (Throwable $exception) {
            DB::rollBack();

            return $this->exceptionResponse(
                $exception,
                'Unable to reset password right now. Please try again.'
            );
        }
    }
}
