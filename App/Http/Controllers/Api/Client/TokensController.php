<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Exception;

class TokensController extends Controller
{

    /**
     * Retrieve or create OAuth client tokens per channel.
     * @param \Illuminate\Http\Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            //  Validate channel input
            $request->validate([
                'channel' => 'required|in:backend,app',
            ]);

            $clientName = strtolower($request->channel);

            //  Check if Passport keys exist (optional)
            $publicKeyPath = storage_path('oauth-public.key');
            $privateKeyPath = storage_path('oauth-private.key');
            if (!file_exists($publicKeyPath) || !file_exists($privateKeyPath)) {
                return response()->json([
                    'status' => 'Warning',
                    'message' => 'No Passport keys found. Please run: php artisan passport:keys',
                ], 422);
            }

            //  Find existing client for this channel
            $clientDetail = DB::table('oauth_clients')
                ->where('revoked', false)
                ->where('name', $clientName)
                ->where(function ($query) {
                    $query->whereJsonContains('grant_types', 'password')
                          ->whereJsonContains('grant_types', 'refresh_token');
                })
                ->orderByDesc('created_at')
                ->first();

            //  If client not found → create one
            if (!$clientDetail) {
                $plainSecret = Str::random(45);
                $hashedSecret = Hash::make($plainSecret);

                $clientId = DB::table('oauth_clients')->insertGetId([
                    'name' => $clientName,
                    'secret' => $hashedSecret,
                    'plain_secret' => $plainSecret,
                    'provider' => 'users',
                    'redirect_uris' => json_encode([]),
                    'grant_types' => json_encode(['password', 'refresh_token']),
                    'revoked' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $clientDetail = DB::table('oauth_clients')->where('id', $clientId)->first();
                $clientDetail->plain_secret = $plainSecret; // return plain once
            } else {
                $clientDetail = DB::table('oauth_clients')->where('id', $clientDetail->id)->first();
            }

            //  Return JSON response
            return response()->json([
                'status' => 'Success',
                'clientDetails' => [
                    'id' => $clientDetail->id,
                    'secret' => $clientDetail->secret, // hashed secret (for DB)
                    'plain_secret' => $clientDetail->plain_secret, // only on create
                    'revoked' => $clientDetail->revoked,
                    'created_at' => $clientDetail->created_at,
                ],
            ], 200);

        } catch (ValidationException $ex) {
            return response()->json([
                'status' => 'Validation Error',
                'message' => $ex->errors(),
            ], 422);

        } catch (Exception $ex) {
            return response()->json([
                'status' => 'Error',
                'message' => $ex->getMessage(),
            ], 500);
        }
    }
}
