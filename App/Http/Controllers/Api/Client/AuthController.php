<?php

namespace App\Http\Controllers\Api\Client;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\JsonResponse;
use Laravel\Passport\Http\Controllers\HandlesOAuthErrors;
use Laravel\Passport\Http\Controllers\ConvertsPsrResponses;
use League\OAuth2\Server\AuthorizationServer;
use Laravel\Passport\TokenRepository;
use Laravel\Passport\Token;
use Laravel\Passport\RefreshToken;
use Nyholm\Psr7\Response as Psr7Response;
use Psr\Http\Message\ServerRequestInterface;
use App\Models\User;
use Exception;

class AuthController extends Controller
{
    use HandlesOAuthErrors, ConvertsPsrResponses;

    protected $server;
    protected $tokens;

    /**
     * Summary of __construct
     * @param AuthorizationServer $server
     * @param TokenRepository $tokens
     */
    public function __construct(AuthorizationServer $server, TokenRepository $tokens)
    {
        $this->server = $server;
        $this->tokens = $tokens;
    }

    /**
     * Issue OAuth access token via Passport.
     * @param ServerRequestInterface $request
     * @return JsonResponse
     */
    public function issueToken(ServerRequestInterface $request): JsonResponse
    {
        return $this->withErrorHandling(function () use ($request) {
            $response = $this->server->respondToAccessTokenRequest($request, new Psr7Response);
            $token = json_decode($response->getBody()->__toString(), true);

            return response()->json([
                'status' => 'Success',
                'token' => $token
            ], 200);
        });
    }

    /**
     * User login using email/password and issue OAuth token.
     * @param ServerRequestInterface $request
     * @return JsonResponse
     */
    public function login(ServerRequestInterface $request): JsonResponse
    {
        try {
            $params = $request->getParsedBody();
            $email = $params['username'];
            $password = $params['password'];
            $client_id = $params['client_id'];
            $client_secret = $params['client_secret'];

            // Authenticate user
            $this->authenticate($email, $password);
            $user = Auth::user();

            $user->update(['last_login' => now()]);


            //  Validate client credentials
            $client = DB::table('oauth_clients')
                ->where('id', $client_id)
                ->where('revoked', false)
                ->first();

            if (!$client) {
                return response()->json([
                    'status' => 'Error',
                    'message' => 'Invalid client ID.'
                ], 404);
            }

            //  Ensure grant types include "password"
            $grantTypes = json_decode($client->grant_types, true);
            if (!in_array('password', $grantTypes)) {
                return response()->json([
                    'status' => 'Error',
                    'message' => 'This client is not authorized for password grants.'
                ], 403);
            }

            //  Issue OAuth token
            $tokenResponse = $this->issueToken($request);

            //  Return token + user info
            return response()->json([
                'status' => 'Success',
                'user' => $user->only(['id', 'first_name', 'last_name', 'email', 'phone_number', 'is_admin', 'is_active', 'last_login']),
                'token' => $tokenResponse->getData()->token
            ], 200);
        } catch (ValidationException $ex) {
            return response()->json([
                'status' => 'Validation Error',
                'message' => $ex->errors(),
            ], 422);
        } catch (\Throwable $ex) {
            return response()->json([
                'status' => 'Error',
                'message' => $ex->getMessage(),
                'line' => $ex->getLine(),
            ], 500);
        }
    }// End Function

    /**
     * Authenticate user credentials.
     * @param mixed $email
     * @param mixed $password
     */
    public function authenticate($email, $password): void
    {
        $this->ensureIsNotRateLimited($email);

        if (!Auth::attempt(['email' => $email, 'password' => $password])) {
            RateLimiter::hit($this->throttleKey($email));

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey($email));
    }

    /**
     * Check Login Rate Limit
     * @param mixed $email
     * @return void
     */
    protected function ensureIsNotRateLimited($email)
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey($email), 5)) {
            return;
        }

        event(new Lockout(new Request()));

        $seconds = RateLimiter::availableIn($this->throttleKey($email));

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Generate Throttle Key
     * @param mixed $email
     * @return string
     */
    protected function throttleKey($email)
    {
        return Str::lower($email);
    }

    /**
     * Summary of logout
     * @return JsonResponse
     */
    public function logout(Request $request)
    {
        try {
            $user = Auth::guard('api')->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated.'
                ], 401);
            }

            $token = $user->token();

            if ($token) {
                // Revoke access token
                $token->revoke();

                // Revoke associated refresh tokens
                \DB::table('oauth_refresh_tokens')
                    ->where('access_token_id', $token->id)
                    ->update(['revoked' => true]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Logout successful and tokens revoked.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Logout failed.',
                'error' => $e->getMessage()
            ], 500);
        }
    }// End Function



    /**
     * Refresh OAuth token using an existing refresh token.
     * @param ServerRequestInterface $request
     * @return JsonResponse
     */
    public function refreshToken(ServerRequestInterface $request): JsonResponse
    {
        try {
            $params = $request->getParsedBody();
            $refresh_token = $params['refresh_token'];
            $client_id = $params['client_id'];
            $client_secret = $params['client_secret'];

            if (!$refresh_token || !$client_id || !$client_secret) {
                return response()->json([
                    'status' => 'Error',
                    'message' => 'Missing required parameters: refresh_token, client_id, or client_secret.',
                ], 422);
            }

            //  Validate OAuth client
            $client = DB::table('oauth_clients')
                ->where('id', $client_id)
                ->where('revoked', false)
                ->first();

            if (!$client) {
                return response()->json([
                    'status' => 'Error',
                    'message' => 'Invalid client ID.',
                ], 404);
            }

            // If you stored plain secret, compare directly; if hashed, use Hash::check()
            if ($client->secret !== $client_secret && !Hash::check($client_secret, $client->secret)) {
                return response()->json([
                    'status' => 'Error',
                    'message' => 'Invalid client secret.',
                ], 401);
            }

            //  Check grant type
            $grantTypes = json_decode($client->grant_types, true);
            if (!in_array('refresh_token', $grantTypes)) {
                return response()->json([
                    'status' => 'Error',
                    'message' => 'This client is not authorized for refresh token grants.',
                ], 403);
            }

            //  Manually build refresh token request
            $psrRequest = $request->withParsedBody([
                'grant_type' => 'refresh_token',
                'refresh_token' => $refresh_token,
                'client_id' => $client_id,
                'client_secret' => $client_secret,
                'scope' => '',
            ]);

            //  Issue new access token
            $response = $this->server->respondToAccessTokenRequest($psrRequest, new Psr7Response);
            $token = json_decode($response->getBody()->__toString(), true);

            return response()->json([
                'status' => 'Success',
                'token' => $token
            ], 200);

        } catch (\Throwable $ex) {
            return response()->json([
                'status' => 'Error',
                'message' => $ex->getMessage(),
                'line' => $ex->getLine(),
            ], 500);
        }
    }// End Function
}