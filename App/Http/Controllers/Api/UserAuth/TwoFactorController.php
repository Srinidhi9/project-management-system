<?php

namespace App\Http\Controllers\Api\UserAuth;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Actions\DisableTwoFactorAuthentication;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Nette\Schema\ValidationException;
use Psr\Http\Message\ServerRequestInterface;

class TwoFactorController extends Controller
{
    protected $recovery_code = '';
    protected $verify_code = '';

    /**
     * Confirm the user's password before performing sensitive actions.
     * @param Request $request
     * @param mixed $id
     * @return JsonResponse
     */
    public function passwordConfirmation(Request $request, $id):JsonResponse
    {
        try {
            $request->validate([
                'password' => 'required',
            ]);

            $user = User::find($id);

            // Check if the authenticated user is an admin
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'No user found with the provided ID.'
                ], 404);
            }

            //Check if password matches the stored hash
            if (Hash::check($request->password, $user->password)) {
                return response()->json([
                    'success' => true,
                    'message' => 'Password confirmation successful.',
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Incorrect password. Please try again.',
                ], 400);
            }

            } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], 422);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    } // End Function

    /**
     * Display the user's Two-Factor Authentication QR code in SVG format.
     * @return JsonResponse
     */
    public function show(): JsonResponse
    {
        try {

            $user = Auth::user();

            // Check if the authenticated user is an admin
            if (!$user) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'Unauthenticated. Please log in first.',
                ], 401);
            }

            //Check if 2FA is enabled
            if (empty($user->two_factor_secret)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Two-Factor Authentication is not enabled for this user.',
                ], 404);
            }

            //Generate QR Code in SVG format
            $svg = $user->twoFactorQrCodeSvg();

            return response()->json([
                'success' => true,
                'message' => 'Two-Factor Authentication QR code retrieved successfully.',
                'data' => [
                    'qr_svg' => $svg,
                ],
            ], 200);
        } catch (Exception $exception) {
            return response()->json([
                'status' => 'false',
                'message' => $exception->getMessage(),
            ], 500);
        }
    } // End Function


    /**
     * Get the Recovery Codes of the QR Code in case of mobile loss
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {

            $user = Auth::user();

            // Check if the authenticated user is an admin
            if (!$user) {
                return response()->json([
                    'status' => 'Error',
                    'message' => 'Unauthenticated user.',
                ], 401);
            }

            //Check if 2FA is enabled
            if (empty($user->two_factor_secret)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Two-Factor Authentication is not enabled for this user.',
                ], 404);
            }

            //Decrypt recovery codes safely

            $recoveryCodes = json_decode(decrypt($user->two_factor_recovery_codes), true);

            return response()->json([
                'success' => true,
                'message' => 'Two-Factor Authentication recovery codes retrieved successfully.',
                'data' => [
                    'recovery_codes' => $recoveryCodes,
                ],
            ], 200);
        } catch (Exception $exception) {
            return response()->json([
                'status' => 'false',
                'message' => $exception->getMessage(),
            ], 500);
        }
    } // End Function


    /**
     * Enable Two-Factor Authentication (2FA) for the authenticated user
     * @param EnableTwoFactorAuthentication $enable
     * @return JsonResponse
     */
    public function store(EnableTwoFactorAuthentication $enable): JsonResponse
    {
        try {

            $user = Auth::user();

            // Check if the authenticated user exists
            if (!$user) {
                return response()->json([
                    'status' => 'Error',
                    'message' => 'Unauthenticated user.',
                ], 401);
            }

            // Check if 2FA is already enabled
            if ($user->two_factor_secret !== null) {
                return response()->json([
                    'status' => 'Error',
                    'message' => 'Two-factor authentication is already enabled.',
                ], 400);
            }

            // Enable 2FA for user
            $enable($user);

            return response()->json([
                'status' => 'Success',
                'message' => 'Two-factor authentication has been enabled successfully.',
            ], 200);

        } catch (Exception $exception) {
            return response()->json([
                'status' => 'false',
                'message' => $exception->getMessage(),
            ], 500);
        }
    } // End Function

    /**
     * Disable Two-Factor Authentication (2FA) for the authenticated user
     * @param  DisableTwoFactorAuthentication $disable
     * @return JsonResponse
     */
    public function destroy(DisableTwoFactorAuthentication $disable): JsonResponse
    {
        try {

            $user = auth()->user();

            // Check if the authenticated user exists
            if (!$user) {
                return response()->json([
                    'status' => 'Error',
                    'message' => 'Unauthenticated user.',
                ], 401);
            }
            // Check if 2FA is enabled
            if ($user->two_factor_secret === null) {
                return response()->json([
                    'status' => 'Error',
                    'message' => 'Two-factor authentication is not enabled for this user.',
                ], 404);
            }

            // Disable Two-Factor Authentication
            $disable($user);

            return response()->json([
                'status' => 'Success',
                'message' => 'Two-factor authentication has been disabled successfully.',
            ], 200);

        } catch (Exception $exception) {
            return response()->json([
                'status' => 'Error',
                'message' => $exception->getMessage(),
            ], 500);
        }
    } // End Function


    /**
     * Verify Two-Factor Authentication (2FA) using either verification code or recovery code
     * @param Request $request
     * @param mixed $id
     * @return JsonResponse
     */
    public function verify(Request $request, $id): JsonResponse
    {
        try {
            // Validate the request inputs
            $request->validate([
                'recovery_code' => 'required_without_all:verify_code',
                'verify_code' => 'required_without_all:recovery_code'
            ]);

            $user = User::find($id);

            // Check if user exists
            if (!$user) {
                return response()->json([
                    'status' => 'Error',
                    'message' => 'User not found.',
                ], 404);
            }

            // Ensure 2FA is enabled
            if ($user->two_factor_secret === null) {
                return response()->json([
                    'status' => 'Error',
                    'message' => 'Two-factor authentication is not enabled for this user.',
                ], 400);
            }

            // Verify using recovery code
            if ($request->recovery_code != null) {

                $recoveryCode = $request->input('recovery_code');

                $matchedCode = collect($user->recoveryCodes())->first(function ($code) use ($recoveryCode) {
                    return hash_equals($recoveryCode, $code);
                });

                if ($matchedCode) {
                    $user->replaceRecoveryCode($matchedCode);

                    return response()->json([
                        'status' => 'Success',
                        'message' => 'Two-factor authentication verified successfully using recovery code.',
                    ], 200);
                }

                return response()->json([
                    'status' => 'Error',
                    'message' => 'Invalid recovery code. Please try again.',
                ], 422);
            }

            // Verify using verification code
            $verifyCode = $request->input('verify_code');

            $isValid = app(TwoFactorAuthenticationProvider::class)->verify(
                decrypt($user->two_factor_secret),
                $verifyCode
            );

            if ($isValid) {
                return response()->json([
                    'status' => 'Success',
                    'message' => 'Two-factor authentication verified successfully.',
                ], 200);
            }

            return response()->json([
                'status' => 'Error',
                'message' => 'Invalid verification code. Please try again.',
            ], 422);
        } catch (Exception $exception) {
            return response()->json([
                'status' => 'Error',
                'message' => $exception->getMessage(),
            ], 500);
        }
    } // End Function
}