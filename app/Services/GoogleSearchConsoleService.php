<?php

namespace App\Services;

use App\Models\Keyword;
use App\Models\KeywordRanking;
use App\Models\WordpressSite;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleSearchConsoleService
{
    /**
     * Parse and retrieve service account credentials for a site.
     */
    public function getCredentials(WordpressSite $site, ?string $rawJsonInput = null): ?array
    {
        $json = $rawJsonInput ?? $site->gsc_service_account_json;

        // If not stored on site, check global file in storage
        if (empty($json)) {
            $globalFile = storage_path('app/google-service-account.json');
            if (file_exists($globalFile)) {
                $json = file_get_contents($globalFile);
            }
        }

        if (empty($json)) {
            return null;
        }

        // Try decrypting if it was stored encrypted
        try {
            $decrypted = Crypt::decryptString($json);
            $json = $decrypted;
        } catch (Exception $e) {
            // Raw JSON string
        }

        $data = json_decode($json, true);
        if (!is_array($data) || empty($data['client_email']) || empty($data['private_key'])) {
            return null;
        }

        return $data;
    }

    /**
     * Generate or fetch cached OAuth2 Access Token using Google Service Account JWT.
     */
    public function getAccessToken(array $credentials): string
    {
        $clientEmail = $credentials['client_email'];
        $cacheKey = 'gsc_oauth_token_' . md5($clientEmail);

        if ($cachedToken = Cache::get($cacheKey)) {
            return $cachedToken;
        }

        $now = time();
        $header = ['alg' => 'RS256', 'typ' => 'JWT'];
        $claimSet = [
            'iss' => $clientEmail,
            'scope' => 'https://www.googleapis.com/auth/webmasters.readonly',
            'aud' => 'https://oauth2.googleapis.com/token',
            'exp' => $now + 3600,
            'iat' => $now,
        ];

        $encodedHeader = $this->base64UrlEncode(json_encode($header));
        $encodedClaimSet = $this->base64UrlEncode(json_encode($claimSet));
        $payload = $encodedHeader . '.' . $encodedClaimSet;

        $privateKey = $credentials['private_key'];
        $signature = '';
        $success = openssl_sign($payload, $signature, $privateKey, OPENSSL_ALGO_SHA256);

        if (!$success) {
            throw new Exception("Gagal menandatangani JWT Service Account. Periksa format private_key pada file JSON.");
        }

        $jwt = $payload . '.' . $this->base64UrlEncode($signature);

        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $jwt,
        ]);

        if (!$response->successful()) {
            $errorMsg = $response->json('error_description') ?? $response->json('error') ?? $response->body();
            throw new Exception("Otentikasi Google OAuth gagal: {$errorMsg}");
        }

        $tokenData = $response->json();
        $accessToken = $tokenData['access_token'];
        $expiresIn = (int) ($tokenData['expires_in'] ?? 3600);

        // Cache for slightly less than expiration time (e.g. 50 minutes)
        Cache::put($cacheKey, $accessToken, max(60, $expiresIn - 600));

        return $accessToken;
    }

    /**
     * Test connection to Google Search Console API.
     */
    public function testConnection(WordpressSite $site, ?string $rawJsonInput = null): array
    {
        try {
            $credentials = $this->getCredentials($site, $rawJsonInput);
            if (!$credentials) {
                return [
                    'success' => false,
                    'message' => 'File kredensial JSON Service Account tidak ditemukan atau formatnya tidak valid.',
                ];
            }

            $token = $this->getAccessToken($credentials);
            $clientEmail = $credentials['client_email'];

            // Query user's verified sites in Search Console
            $response = Http::withToken($token)
                ->get('https://searchconsole.googleapis.com/webmasters/v3/sites');

            if (!$response->successful()) {
                return [
                    'success' => false,
                    'message' => 'Gagal mengakses daftar situs di Search Console: ' . $response->body(),
                    'client_email' => $clientEmail,
                ];
            }

            $sitesList = $response->json('siteEntry') ?? [];
            $targetUrl = $site->getGscTargetSiteUrl();
            $matched = false;

            foreach ($sitesList as $entry) {
                $entryUrl = rtrim($entry['siteUrl'] ?? '', '/');
                $compareTarget = rtrim($targetUrl, '/');
                if (strcasecmp($entryUrl, $compareTarget) === 0 || str_contains($entryUrl, parse_url($site->url, PHP_URL_HOST))) {
                    $matched = true;
                    break;
                }
            }

            return [
                'success' => true,
                'message' => 'Koneksi ke Google Search Console API berhasil!',
                'client_email' => $clientEmail,
                'target_property' => $targetUrl,
                'site_verified' => $matched,
                'accessible_sites' => array_column($sitesList, 'siteUrl'),
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Query search analytics from Search Console API.
     */
    public function querySearchAnalytics(WordpressSite $site, string $startDate, string $endDate, int $limit = 50): array
    {
        $credentials = $this->getCredentials($site);
        if (!$credentials) {
            throw new Exception("Kredensial Google Service Account belum dikonfigurasi untuk website ini.");
        }

        $token = $this->getAccessToken($credentials);
        $targetSiteUrl = $site->getGscTargetSiteUrl();
        $encodedSiteUrl = rawurlencode($targetSiteUrl);

        $endpoint = "https://searchconsole.googleapis.com/webmasters/v3/sites/{$encodedSiteUrl}/searchAnalytics/query";

        $response = Http::withToken($token)
            ->timeout(20)
            ->post($endpoint, [
                'startDate' => $startDate,
                'endDate' => $endDate,
                'dimensions' => ['query', 'page'],
                'rowLimit' => $limit,
            ]);

        if (!$response->successful()) {
            $status = $response->status();
            $body = $response->json();
            $errMessage = $body['error']['message'] ?? $response->body();

            if ($status === 403) {
                throw new Exception("Izin ditolak (403). Pastikan email Service Account '{$credentials['client_email']}' telah ditambahkan sebagai Pengguna (User/Owner) pada Google Search Console situs '{$targetSiteUrl}'.");
            }

            if ($status === 404) {
                throw new Exception("Properti situs '{$targetSiteUrl}' tidak ditemukan di Search Console. Periksa URL properti (URL Prefix atau sc-domain:).");
            }

            throw new Exception("Google Search Console Error ({$status}): {$errMessage}");
        }

        return $response->json('rows') ?? [];
    }

    /**
     * Sync and update keywords and rankings from Search Console into database.
     */
    public function syncKeywordsFromGsc(WordpressSite $site, ?int $month = null, ?int $year = null): array
    {
        $now = Carbon::now();
        $month = $month ?? $now->month;
        $year = $year ?? $now->year;

        // Search Console data has a 2-3 day latency
        // If syncing current month, query from start of month up to 3 days ago (or last 28 days)
        if ($month === $now->month && $year === $now->year) {
            $endDate = $now->copy()->subDays(3)->format('Y-m-d');
            $startDate = $now->copy()->subDays(30)->format('Y-m-d');
            if ($startDate > $endDate) {
                $startDate = $now->copy()->startOfMonth()->format('Y-m-d');
            }
        } else {
            $monthDate = Carbon::createFromDate($year, $month, 1);
            $startDate = $monthDate->startOfMonth()->format('Y-m-d');
            $endDate = $monthDate->endOfMonth()->format('Y-m-d');
        }

        $rows = $this->querySearchAnalytics($site, $startDate, $endDate, 50);

        if (empty($rows)) {
            return [
                'synced_count' => 0,
                'message' => "Tidak ada data kueri pencarian Google ditemukan untuk periode {$startDate} s/d {$endDate}.",
            ];
        }

        $syncedCount = 0;
        $top3 = 0;
        $top10 = 0;

        foreach ($rows as $row) {
            $query = trim($row['keys'][0] ?? '');
            $pageUrl = trim($row['keys'][1] ?? '');
            $position = (float) ($row['position'] ?? 0);
            $clicks = (int) ($row['clicks'] ?? 0);
            $impressions = (int) ($row['impressions'] ?? 0);

            if (empty($query)) {
                continue;
            }

            $roundedRank = max(1, min(100, (int) round($position)));

            // 1. Find or create target keyword
            $keyword = Keyword::firstOrCreate(
                [
                    'wordpress_site_id' => $site->id,
                    'keyword_phrase' => $query,
                ],
                [
                    'target_url' => $pageUrl ?: null,
                ]
            );

            // If target URL was empty, update with newly discovered page
            if (empty($keyword->target_url) && !empty($pageUrl)) {
                $keyword->update(['target_url' => $pageUrl]);
            }

            // 2. Update ranking for this month/year
            KeywordRanking::updateOrCreate(
                [
                    'keyword_id' => $keyword->id,
                    'month' => $month,
                    'year' => $year,
                ],
                [
                    'google_rank' => $roundedRank,
                    'clicks' => $clicks,
                    'impressions' => $impressions,
                ]
            );

            $syncedCount++;
            if ($roundedRank <= 3) {
                $top3++;
            }
            if ($roundedRank <= 10) {
                $top10++;
            }
        }

        // Mark site as GSC connected and updated
        $site->update([
            'gsc_connected' => true,
            'gsc_last_synced_at' => now(),
        ]);

        return [
            'synced_count' => $syncedCount,
            'top3_count' => $top3,
            'top10_count' => $top10,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'message' => "Berhasil menarik {$syncedCount} kata kunci riil dari Google Search Console.",
        ];
    }

    /**
     * Base64Url encode helper according to RFC 7515.
     */
    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
