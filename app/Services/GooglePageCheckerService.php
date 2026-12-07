<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GooglePageCheckerService
{
    /**
     * Check which Google Search page an article appears on when searching its title.
     *
     * @return array{ok: bool, google_page: string|null, position: int|null, provider: string|null, message: string|null}
     */
    public function checkArticleTitlePage(string $title, string $articleUrl): array
    {
        $serperKey = config('services.serper.api_key');
        $cseKey = config('services.google_cse.api_key');
        $cseCx = config('services.google_cse.cx');

        if (filled($serperKey)) {
            return $this->checkViaSerper($title, $articleUrl, (string) $serperKey);
        }

        if (filled($cseKey) && filled($cseCx)) {
            return $this->checkViaGoogleCse($title, $articleUrl, (string) $cseKey, (string) $cseCx);
        }

        return [
            'ok' => false,
            'google_page' => null,
            'position' => null,
            'provider' => null,
            'message' => 'API Key belum dikonfigurasi. Tambahkan SERPER_API_KEY (atau GOOGLE_CSE_API_KEY & GOOGLE_CSE_CX) di file .env untuk menggunakan Cek Otomatis.',
        ];
    }

    protected function checkViaSerper(string $title, string $articleUrl, string $apiKey): array
    {
        $response = Http::withHeaders([
            'X-API-KEY' => $apiKey,
            'Content-Type' => 'application/json',
        ])->timeout(15)->post('https://google.serper.dev/search', [
            'q' => $title,
            'gl' => 'id',
            'hl' => 'id',
            'num' => 30,
        ]);

        if (!$response->successful()) {
            return [
                'ok' => false,
                'google_page' => null,
                'position' => null,
                'provider' => 'serper',
                'message' => 'Gagal menghubungi Serper API (HTTP ' . $response->status() . ').',
            ];
        }

        $organic = $response->json('organic', []);
        $position = $this->findMatchingPosition($organic, $articleUrl, 'link');

        return [
            'ok' => true,
            'google_page' => $this->mapPositionToPageLabel($position),
            'position' => $position,
            'provider' => 'serper',
            'message' => null,
        ];
    }

    protected function checkViaGoogleCse(string $title, string $articleUrl, string $apiKey, string $cx): array
    {
        for ($page = 0; $page < 3; $page++) {
            $start = ($page * 10) + 1;
            $response = Http::timeout(15)->get('https://www.googleapis.com/customsearch/v1', [
                'key' => $apiKey,
                'cx' => $cx,
                'q' => $title,
                'gl' => 'id',
                'hl' => 'id',
                'start' => $start,
            ]);

            if (!$response->successful()) {
                return [
                    'ok' => false,
                    'google_page' => null,
                    'position' => null,
                    'provider' => 'google_cse',
                    'message' => 'Gagal menghubungi Google Custom Search API (HTTP ' . $response->status() . ').',
                ];
            }

            $items = $response->json('items', []);
            $localPos = $this->findMatchingPosition($items, $articleUrl, 'link');
            if ($localPos !== null) {
                $absolutePos = ($page * 10) + $localPos;
                return [
                    'ok' => true,
                    'google_page' => $this->mapPositionToPageLabel($absolutePos),
                    'position' => $absolutePos,
                    'provider' => 'google_cse',
                    'message' => null,
                ];
            }

            if (count($items) < 10) {
                break;
            }
        }

        return [
            'ok' => true,
            'google_page' => 'Belum Terindeks / Tidak Ditemukan',
            'position' => null,
            'provider' => 'google_cse',
            'message' => null,
        ];
    }

    /**
     * Find 1-based position of the matching article URL in search results.
     */
    protected function findMatchingPosition(array $results, string $articleUrl, string $urlKey): ?int
    {
        $targetNormalized = $this->normalizeUrl($articleUrl);
        $targetHost = strtolower((string) parse_url($articleUrl, PHP_URL_HOST));
        $targetPath = trim((string) parse_url($articleUrl, PHP_URL_PATH), '/');

        foreach ($results as $index => $item) {
            $resultUrl = (string) ($item[$urlKey] ?? '');
            if ($resultUrl === '') {
                continue;
            }

            if ($this->normalizeUrl($resultUrl) === $targetNormalized) {
                return $index + 1;
            }

            // Fallback match: same host + same path
            $resHost = strtolower((string) parse_url($resultUrl, PHP_URL_HOST));
            $resPath = trim((string) parse_url($resultUrl, PHP_URL_PATH), '/');
            if ($targetHost !== '' && $targetPath !== '' && $resHost === $targetHost && $resPath === $targetPath) {
                return $index + 1;
            }
        }

        return null;
    }

    protected function normalizeUrl(string $url): string
    {
        $url = trim(strtolower($url));
        $url = preg_replace('#^https?://(www\.)?#', '', $url);
        return rtrim((string) $url, '/');
    }

    protected function mapPositionToPageLabel(?int $position): string
    {
        if ($position === null) {
            return 'Belum Terindeks / Tidak Ditemukan';
        }
        if ($position === 1) {
            return 'Page 1 (Teratas)';
        }
        if ($position <= 10) {
            return 'Page 1';
        }
        if ($position <= 20) {
            return 'Page 2';
        }
        if ($position <= 30) {
            return 'Page 3';
        }

        return 'Page 4+';
    }
}
