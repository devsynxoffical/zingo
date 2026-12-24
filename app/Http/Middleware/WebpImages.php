<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Page speed: in HTML pages, point <img src> at the smaller .webp copy of a
 * PNG/JPG under public/assets/images when that copy exists. The original file
 * stays in place (it is still used for og:image, schema and old links).
 */
class WebpImages
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $type = (string) $response->headers->get('Content-Type', '');
        if ($response->getStatusCode() !== 200 || !str_contains($type, 'text/html')) {
            return $response;
        }

        $html = $response->getContent();
        if (!is_string($html) || $html === '') {
            return $response;
        }

        $public = public_path();
        $exists = [];

        $html = preg_replace_callback('/<img\b[^>]*>/i', function ($tag) use ($public, &$exists) {
            return preg_replace_callback(
                '/(\ssrc=")([^"]*\/assets\/images\/[^"?#]+)\.(png|jpe?g)(")/i',
                function ($m) use ($public, &$exists) {
                    $url = $m[2];
                    $rel = rawurldecode(preg_replace('#^.*?/assets/images/#', 'assets/images/', $url));
                    $file = $public . '/' . $rel . '.webp';
                    if (!array_key_exists($file, $exists)) {
                        $exists[$file] = is_file($file);
                    }
                    return $exists[$file] ? $m[1] . $url . '.webp' . $m[4] : $m[0];
                },
                $tag[0]
            );
        }, $html);

        if (is_string($html)) {
            $response->setContent($html);
        }

        return $response;
    }
}
