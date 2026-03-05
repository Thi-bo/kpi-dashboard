<?php

namespace App\Http\Middleware;

use App\Helpers\ApiResponseHelper;
use App\Messages\AuthMessages;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenBlacklistedException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Facades\JWTAuth;

class JwtAuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $lang = $request->query('lang', 'fr');

        try {
            $user = JWTAuth::parseToken()->authenticate();

            if (!$user) {
                return ApiResponseHelper::error(401, AuthMessages::get('token.invalid', $lang), $lang);
            }

            $request->setUserResolver(fn () => $user);
        } catch (TokenExpiredException) {
            return ApiResponseHelper::error(401, AuthMessages::get('token.expired', $lang), $lang);
        } catch (TokenBlacklistedException) {
            return ApiResponseHelper::error(401, AuthMessages::get('token.blacklisted', $lang), $lang);
        } catch (TokenInvalidException) {
            return ApiResponseHelper::error(401, AuthMessages::get('token.invalid', $lang), $lang);
        } catch (JWTException) {
            return ApiResponseHelper::error(401, AuthMessages::get('token.missing', $lang), $lang);
        }

        return $next($request);
    }
}
