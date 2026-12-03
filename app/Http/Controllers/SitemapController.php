<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

/**
 * sitemap.xml: le pagine della D in ogni lingua pubblicata, ognuna con i rimandi alle altre lingue
 * (xhtml:link hreflang). La D2 resta fuori: è una variante grafica con noindex.
 */
class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $locales = config('site.locales');
        $default = config('site.default_locale');
        $url = fn (string $page, string $locale) => route(($locale === $default ? '' : $locale.'.').$page);
        $e = fn (string $s) => htmlspecialchars($s, ENT_XML1);

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">'."\n";

        foreach (array_keys(config('site.pages')) as $page) {
            foreach ($locales as $locale) {
                $xml .= "  <url>\n    <loc>{$e($url($page, $locale))}</loc>\n";
                if (count($locales) > 1) {
                    foreach ($locales as $alt) {
                        $xml .= "    <xhtml:link rel=\"alternate\" hreflang=\"{$alt}\" href=\"{$e($url($page, $alt))}\"/>\n";
                    }
                    $xml .= "    <xhtml:link rel=\"alternate\" hreflang=\"x-default\" href=\"{$e($url($page, $default))}\"/>\n";
                }
                $xml .= "  </url>\n";
            }
        }

        return response($xml.'</urlset>'."\n", 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
