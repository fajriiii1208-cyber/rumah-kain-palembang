<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\CatalogService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Panel internal pengembang.
 *
 * Tidak memiliki rute tetap: hanya dapat dibuka bila APP_ENV=local DAN path
 * permintaan sama persis dengan rahasia di .env (RK_INTERNAL_SECRET_PATH).
 * Di luar itu, fallback selalu menjawab 404 seperti alamat yang tidak ada.
 */
class InternalStudioController extends Controller
{
    public function __invoke(Request $request, CatalogService $catalogService): Response
    {
        $secret = config('rumahkain.internal_secret_path');
        $secret = is_string($secret) ? trim($secret, '/') : '';
        $requested = trim($request->path(), '/');

        if (
            ! app()->environment('local')
            || $secret === ''
            || $requested === ''
            || ! hash_equals($secret, $requested)
        ) {
            abort(404);
        }

        return response()
            ->view('dev.tokens', [
                'catalogPayload' => $catalogService->getPublicPayload(),
            ])
            ->header('X-Robots-Tag', 'noindex, nofollow, noarchive')
            ->header('Cache-Control', 'no-store, private');
    }
}
