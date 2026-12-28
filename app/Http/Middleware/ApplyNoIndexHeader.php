<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\SeoSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApplyNoIndexHeader
{
    public static function isGlobalNoIndex(): bool
    {
        try {
            $val = SeoSetting::getValue('global_noindex', '1');
            return filter_var($val, FILTER_VALIDATE_BOOLEAN) || $val === '1' || $val === 1;
        } catch (\Throwable) {
            return true;
        }
    }

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (!$request->is('api/*', 'up') && self::isGlobalNoIndex()) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive');
        }

        return $response;
    }
}
