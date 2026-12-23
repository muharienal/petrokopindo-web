<?php

namespace App\Http\Middleware;

use App\Support\Tr;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Menampilkan situs dalam bahasa Inggris (/en) atau Mandarin (/zh). */
class Localize
{
    public function handle(Request $request, Closure $next, string $lang)
    {
        Tr::use($lang);
        $response = $next($request);

        if ($response instanceof RedirectResponse) {
            $root = $request->root();
            $to = $response->getTargetUrl();
            if (str_starts_with($to, $root.'/')) {
                $response->setTargetUrl($root.Tr::url(substr($to, strlen($root))));
            }
        } elseif (str_contains((string) $response->headers->get('Content-Type', 'text/html'), 'text/html') && is_string($html = $response->getContent())) {
            $response->setContent(Tr::html($html));
        }
        Tr::use('id');

        return $response;
    }
}
