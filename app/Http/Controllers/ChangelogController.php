<?php

namespace App\Http\Controllers;

use App\AppcastFeed;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class ChangelogController extends Controller
{
    public function __invoke(AppcastFeed $appcastFeed): Response
    {
        $cacheControl = app()->environment('local') ? 'no-store' : 'public, max-age=60, s-maxage=60';

        $releases = array_map(function (array $release): array {
            $version = preg_quote($release['version'], '/');
            $notes = preg_replace('/\A\s*#{1,6}\s+(?:Daydreaming\s+)?'.$version.'\s*(?:\R|$)/i', '', $release['notes']);

            $release['notesHtml'] = Str::markdown($notes, [
                'html_input' => 'strip',
                'allow_unsafe_links' => false,
            ]);

            return $release;
        }, $appcastFeed->releases());

        return response()->view('changelog', [
            'releases' => $releases,
        ], 200, ['Cache-Control' => $cacheControl]);
    }
}
