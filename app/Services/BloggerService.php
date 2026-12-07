<?php

namespace App\Services;

use App\Models\BloggerSite;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BloggerService
{
    protected ?string $clientId;
    protected ?string $clientSecret;
    protected ?string $redirectUri;

    public function __construct()
    {
        $this->clientId = config('services.google_blogger.client_id');
        $this->clientSecret = config('services.google_blogger.client_secret');
        $this->redirectUri = config('services.google_blogger.redirect_uri', url('/blogger/callback'));
    }

    /**
     * Periksa apakah kredensial Google API sudah dikonfigurasi di .env
     */
    public function isConfigured(): bool
    {
        return !empty($this->clientId) && !empty($this->clientSecret);
    }

    /**
     * Dapatkan URL login Google OAuth 2.0 untuk izin Blogger
     */
    public function getAuthUrl(?string $state = null): string
    {
        $params = [
            'client_id' => $this->clientId,
            'redirect_uri' => $this->redirectUri,
            'response_type' => 'code',
            'scope' => 'https://www.googleapis.com/auth/blogger https://www.googleapis.com/auth/userinfo.email',
            'access_type' => 'offline',
            'prompt' => 'consent',
            'state' => $state ?: csrf_token(),
        ];

        return 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params);
    }

    /**
     * Tukar authorization code Google menjadi Access & Refresh Token
     */
    public function exchangeCodeForTokens(string $code): array
    {
        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'code' => $code,
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'redirect_uri' => $this->redirectUri,
            'grant_type' => 'authorization_code',
        ]);

        if (!$response->successful()) {
            Log::error('Blogger OAuth token exchange failed', [
                'status' => $response->status(),
                'body' => $response->json(),
            ]);
            throw new \RuntimeException($response->json('error_description') ?: 'Gagal menukarkan kode otentikasi Google.');
        }

        return $response->json();
    }

    /**
     * Ambil email akun Google yang sedang terhubung
     */
    public function getUserEmail(string $accessToken): ?string
    {
        try {
            $response = Http::withToken($accessToken)
                ->get('https://www.googleapis.com/oauth2/v2/userinfo');

            if ($response->successful()) {
                return $response->json('email');
            }
        } catch (\Throwable $e) {
            Log::warning('Failed to fetch Google user email: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Ambil daftar seluruh blogspot milik akun Google tersebut
     */
    public function fetchUserBlogs(string $accessToken): array
    {
        $response = Http::withToken($accessToken)
            ->get('https://www.googleapis.com/blogger/v3/users/self/blogs');

        if (!$response->successful()) {
            Log::error('Failed to fetch user blogs from Blogger API', [
                'status' => $response->status(),
                'body' => $response->json(),
            ]);
            throw new \RuntimeException($response->json('error.message') ?: 'Gagal mengambil daftar blog dari Blogger.');
        }

        return $response->json('items') ?: [];
    }

    /**
     * Pastikan token akses masih aktif; jika kadaluarsa, refresh menggunakan refresh_token
     */
    public function getValidAccessToken(BloggerSite $site): string
    {
        // Jika token masih berlaku lebih dari 2 menit ke depan, gunakan yang ada
        if ($site->token_expires_at && $site->token_expires_at->isFuture() && $site->token_expires_at->diffInMinutes(now()) > 2) {
            return $site->access_token;
        }

        if (empty($site->refresh_token)) {
            return $site->access_token;
        }

        // Lakukan refresh token
        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'refresh_token' => $site->refresh_token,
            'grant_type' => 'refresh_token',
        ]);

        if (!$response->successful()) {
            Log::error('Failed to refresh Blogger token', [
                'site_id' => $site->id,
                'status' => $response->status(),
                'body' => $response->json(),
            ]);
            $site->update(['status' => 'disconnected']);
            throw new \RuntimeException('Sesi akses Google Blogger telah kadaluarsa. Silakan sambungkan ulang akun Anda.');
        }

        $data = $response->json();
        $newAccessToken = $data['access_token'];
        $expiresIn = $data['expires_in'] ?? 3600;

        $site->update([
            'access_token' => $newAccessToken,
            'token_expires_at' => now()->addSeconds($expiresIn),
            'status' => 'active',
        ]);

        return $newAccessToken;
    }

    /**
     * Publikasikan artikel ke Blogger / Blogspot
     *
     * @param BloggerSite $site
     * @param array $data ['title' => ..., 'content' => ..., 'labels' => [...], 'is_draft' => bool, 'featured_image' => url]
     * @return array ['status' => 'success|error', 'post_id' => ..., 'url' => ..., 'message' => ...]
     */
    public function publishPost(BloggerSite $site, array $data): array
    {
        try {
            $accessToken = $this->getValidAccessToken($site);

            $content = $this->convertLocalImagesToDataUri((string) ($data['content'] ?? ''));
            $featuredImage = $data['featured_image'] ?? null;

            // Jika ada featured image dan belum ada tag img di awal konten, sematkan gambar rapi di atas
            if ($featuredImage && !str_contains($content, $featuredImage)) {
                $resolvedFeatured = $this->resolveImageSrcForBlogger((string) $featuredImage);
                if (!str_contains($content, $resolvedFeatured)) {
                    $imgHtml = '<div class="separator" style="clear: both; text-align: center; margin-bottom: 1.5em;">' .
                        '<img border="0" src="' . htmlspecialchars($resolvedFeatured) . '" style="max-width: 100%; height: auto; border-radius: 8px;" alt="' . htmlspecialchars($data['title']) . '" />' .
                        '</div>';
                    $content = $imgHtml . $content;
                }
            }

            $payload = [
                'kind' => 'blogger#post',
                'title' => $data['title'],
                'content' => $content,
            ];

            if (!empty($data['labels']) && is_array($data['labels'])) {
                // Filter string labels
                $payload['labels'] = array_values(array_filter(array_map('trim', $data['labels'])));
            }

            $isDraft = !empty($data['is_draft']);
            $url = "https://www.googleapis.com/blogger/v3/blogs/{$site->blog_id}/posts/";
            if ($isDraft) {
                $url .= '?isDraft=true';
            }

            $response = Http::withToken($accessToken)
                ->post($url, $payload);

            if (!$response->successful()) {
                $errorMsg = $response->json('error.message') ?: 'Gagal mempublikasikan ke Blogger (HTTP ' . $response->status() . ')';
                Log::error('Blogger publish failed', [
                    'site_id' => $site->id,
                    'status' => $response->status(),
                    'body' => $response->json(),
                ]);

                return [
                    'status' => 'error',
                    'message' => $errorMsg,
                ];
            }

            $resData = $response->json();

            // Update hitungan total posting di database lokal
            $site->increment('posts_count');

            return [
                'status' => 'success',
                'post_id' => $resData['id'] ?? null,
                'url' => $resData['url'] ?? null,
                'title' => $resData['title'] ?? $data['title'],
                'published' => $resData['published'] ?? now()->toIso8601String(),
                'raw' => $resData,
            ];
        } catch (\Throwable $e) {
            Log::error('BloggerService publishPost exception: ' . $e->getMessage());

            return [
                'status' => 'error',
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Ambil daftar label unik yang sudah pernah dipakai di blog Blogger.
     *
     * @return array<int, string>
     */
    public function getLabels(BloggerSite $site): array
    {
        return \Illuminate\Support\Facades\Cache::remember("blogger_labels_{$site->id}", 3600, function () use ($site) {
            try {
                $accessToken = $this->getValidAccessToken($site);
                $response = Http::withToken($accessToken)
                    ->timeout(5)
                    ->get("https://www.googleapis.com/blogger/v3/blogs/{$site->blog_id}/posts", [
                        'maxResults' => 50,
                        'fetchBodies' => 'false',
                        'fields' => 'items(labels)',
                    ]);

                if (!$response->successful()) {
                    return [];
                }

                $labels = [];
                foreach ($response->json('items', []) as $item) {
                    if (!empty($item['labels']) && is_array($item['labels'])) {
                        foreach ($item['labels'] as $lbl) {
                            $clean = trim((string) $lbl);
                            if ($clean !== '') {
                                $labels[$clean] = $clean;
                            }
                        }
                    }
                }

                $list = array_values($labels);
                natcasesort($list);
                return array_values($list);
            } catch (\Throwable $e) {
                Log::warning("BloggerService getLabels skipped for site {$site->id}: " . $e->getMessage());
                return [];
            }
        });
    }

    /**
     * Convert any local/localhost image URLs in HTML content to Base64 data URIs for Blogger.
     */
    protected function convertLocalImagesToDataUri(string $html): string
    {
        if ($html === '') {
            return $html;
        }

        return (string) preg_replace_callback(
            '/(<img\b[^>]*\bsrc=["\'])([^"\']+)(["\'])/i',
            function ($matches) {
                $resolved = $this->resolveImageSrcForBlogger($matches[2]);
                return $matches[1] . $resolved . $matches[3];
            },
            $html
        );
    }

    /**
     * If an image URL points to localhost or /storage/, read the local file and encode it as Base64 Data URI.
     */
    protected function resolveImageSrcForBlogger(string $src): string
    {
        $trimmed = trim($src);
        if ($trimmed === '' || str_starts_with($trimmed, 'data:')) {
            return $src;
        }

        $parsed = parse_url($trimmed);
        $host = strtolower((string) ($parsed['host'] ?? ''));
        $path = (string) ($parsed['path'] ?? '');

        $isLocalHost = $host === '' || in_array($host, ['localhost', '127.0.0.1', '::1'], true);
        if (!$isLocalHost || $path === '') {
            return $src;
        }

        $relativePath = ltrim($path, '/');
        $candidates = [
            public_path($relativePath),
        ];

        if (str_starts_with($relativePath, 'storage/')) {
            $storageRelative = substr($relativePath, 8);
            $candidates[] = storage_path('app/public/' . $storageRelative);
        }

        foreach ($candidates as $filePath) {
            if (is_file($filePath) && is_readable($filePath)) {
                $raw = @file_get_contents($filePath);
                if ($raw !== false && $raw !== '') {
                    $mime = @mime_content_type($filePath) ?: 'image/jpeg';
                    [$encodedRaw, $encodedMime] = $this->compressImageForBlogger($raw, $mime);
                    return 'data:' . $encodedMime . ';base64,' . base64_encode($encodedRaw);
                }
            }
        }

        return $src;
    }

    /**
     * Resize and compress large local images to JPEG so Base64 payloads stay within Blogger API limits.
     *
     * @return array{0: string, 1: string}
     */
    protected function compressImageForBlogger(string $raw, string $mime): array
    {
        if (strlen($raw) <= 150000 || !function_exists('imagecreatefromstring')) {
            return [$raw, $mime];
        }

        $img = @imagecreatefromstring($raw);
        if (!$img) {
            return [$raw, $mime];
        }

        $origW = imagesx($img);
        $origH = imagesy($img);
        $maxW = 1000;

        if ($origW > $maxW && $origH > 0) {
            $newW = $maxW;
            $newH = (int) round(($origH / $origW) * $newW);
            $resized = imagecreatetruecolor($newW, $newH);
            $white = imagecolorallocate($resized, 255, 255, 255);
            imagefill($resized, 0, 0, $white);
            imagecopyresampled($resized, $img, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
            imagedestroy($img);
            $img = $resized;
        }

        ob_start();
        imagejpeg($img, null, 75);
        $jpegData = ob_get_clean();
        imagedestroy($img);

        if ($jpegData !== false && $jpegData !== '') {
            return [$jpegData, 'image/jpeg'];
        }

        return [$raw, $mime];
    }

    /**
     * Sinkronisasi data info blog (nama, url, total post) langsung dari Google
     */
    public function syncBlog(BloggerSite $site): array
    {
        try {
            $accessToken = $this->getValidAccessToken($site);

            $response = Http::withToken($accessToken)
                ->get("https://www.googleapis.com/blogger/v3/blogs/{$site->blog_id}");

            if (!$response->successful()) {
                return [
                    'status' => 'error',
                    'message' => $response->json('error.message') ?: 'Gagal sinkronisasi data blogspot.',
                ];
            }

            $data = $response->json();
            $postsCount = $data['posts']['totalItems'] ?? $site->posts_count;

            $site->update([
                'name' => $data['name'] ?? $site->name,
                'url' => $data['url'] ?? $site->url,
                'posts_count' => $postsCount,
                'status' => 'active',
            ]);

            return [
                'status' => 'success',
                'site' => $site->fresh(),
            ];
        } catch (\Throwable $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Ambil daftar artikel terbit beserta metrik analisis SEO dari Google Blogger API v3.
     */
    public function getPublishedPostsWithAnalytics(BloggerSite $site, int $maxResults = 25): array
    {
        try {
            $accessToken = $this->getValidAccessToken($site);

            $response = Http::withToken($accessToken)
                ->timeout(25)
                ->get("https://www.googleapis.com/blogger/v3/blogs/{$site->blog_id}/posts", [
                    'status' => 'live',
                    'maxResults' => min($maxResults, 50),
                    'fetchImages' => 'true',
                ]);

            if (!$response->successful()) {
                return [
                    'status' => 'error',
                    'message' => $response->json('error.message') ?: 'Gagal mengambil daftar postingan dari Google Blogger.',
                    'posts' => [],
                ];
            }

            $items = $response->json('items') ?? [];
            $posts = [];

            foreach ($items as $p) {
                $id = $p['id'] ?? '';
                $title = trim(strip_tags($p['title'] ?? 'Tanpa Judul'));
                $link = $p['url'] ?? '';
                $slug = $link ? (basename(parse_url($link, PHP_URL_PATH) ?: '') ?: '') : '';
                $date = $p['published'] ?? null;

                $rawContent = $p['content'] ?? '';
                $cleanContent = trim(preg_replace('/\s+/', ' ', strip_tags($rawContent)));
                $wordCount = str_word_count($cleanContent);
                $readingTimeMinutes = max(1, (int) ceil($wordCount / 200));

                // Extract featured image from Blogger images payload or first <img> tag in content
                $featuredImage = $p['images'][0]['url'] ?? null;
                if (!$featuredImage && preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $rawContent, $imgMatch)) {
                    $featuredImage = $imgMatch[1];
                }

                $labels = is_array($p['labels'] ?? null) ? array_values($p['labels']) : [];
                $metaDescription = \Illuminate\Support\Str::limit($cleanContent, 150);

                $commentsCount = (int) ($p['replies']['totalItems'] ?? 0);
                $views = 0; // Blogger API v3 does not expose public view counts natively
                $shares = 0;
                $engagementRate = '0.0';

                $hasTitleGood = mb_strlen($title) <= 65;
                $hasMeta = !empty($metaDescription);
                $hasImage = !empty($featuredImage);
                $seoScore = 70 + ($hasTitleGood ? 10 : 0) + ($hasMeta ? 10 : 0) + ($hasImage ? 10 : 0);

                $historyLabels = [];
                for ($d = 6; $d >= 0; $d--) {
                    $historyLabels[] = date('d M', strtotime("-{$d} days"));
                }

                $posts[] = [
                    'id' => $id,
                    'title' => $title,
                    'slug' => $slug,
                    'link' => $link,
                    'date' => $date ? date('d M Y, H:i', strtotime($date)) : '-',
                    'word_count' => $wordCount,
                    'reading_time' => $readingTimeMinutes,
                    'featured_image' => $featuredImage,
                    'categories' => !empty($labels) ? $labels : ['Uncategorized'],
                    'tags' => $labels,
                    'meta_description' => $metaDescription,
                    'content_snippet' => \Illuminate\Support\Str::limit($cleanContent, 220),
                    'analytics' => [
                        'views' => $views,
                        'shares' => $shares,
                        'comments' => $commentsCount,
                        'seo_score' => $seoScore,
                        'engagement_rate' => $engagementRate,
                        'history' => [
                            'labels' => $historyLabels,
                            'views' => [0, 0, 0, 0, 0, 0, 0],
                            'comments' => [0, 0, 0, 0, 0, 0, $commentsCount],
                            'shares' => [0, 0, 0, 0, 0, 0, 0],
                        ],
                    ],
                ];
            }

            return [
                'status' => 'success',
                'posts' => $posts,
            ];
        } catch (\Throwable $e) {
            Log::error('BloggerService getPublishedPostsWithAnalytics exception: ' . $e->getMessage());

            return [
                'status' => 'error',
                'message' => $e->getMessage(),
                'posts' => [],
            ];
        }
    }

    /**
     * Sinkronisasi daftar artikel terbit dari Blogger API v3 ke tabel wp_posts untuk Portal SEO.
     */
    public function syncPostsToDatabase(BloggerSite $site, int $maxResults = 50): array
    {
        try {
            $accessToken = $this->getValidAccessToken($site);

            $response = Http::withToken($accessToken)
                ->timeout(25)
                ->get("https://www.googleapis.com/blogger/v3/blogs/{$site->blog_id}/posts", [
                    'status' => 'live',
                    'maxResults' => min($maxResults, 50),
                ]);

            if (!$response->successful()) {
                return [
                    'status' => 'error',
                    'message' => $response->json('error.message') ?: 'Gagal sinkronisasi artikel dari Google Blogger.',
                    'synced' => 0,
                ];
            }

            $items = $response->json('items') ?? [];
            $syncedCount = 0;

            foreach ($items as $p) {
                $bloggerPostId = (string) ($p['id'] ?? '');
                if ($bloggerPostId === '') {
                    continue;
                }

                $title = trim(strip_tags($p['title'] ?? 'Tanpa Judul'));
                $url = $p['url'] ?? '';
                $publishedAt = !empty($p['published']) ? \Carbon\Carbon::parse($p['published']) : now();
                $cleanContent = trim(preg_replace('/\s+/', ' ', strip_tags($p['content'] ?? '')));
                $metaDesc = \Illuminate\Support\Str::limit($cleanContent, 160);

                \App\Models\WpPost::updateOrCreate(
                    [
                        'blogger_site_id' => $site->id,
                        'blogger_post_id' => $bloggerPostId,
                    ],
                    [
                        'wordpress_site_id' => null,
                        'wp_post_id' => null,
                        'title' => $title,
                        'url' => $url,
                        'seo_title' => $title,
                        'meta_desc' => $metaDesc,
                        'published_at' => $publishedAt,
                    ]
                );

                $syncedCount++;
            }

            $site->update([
                'last_synced_at' => now(),
                'posts_count' => max((int) $site->posts_count, $syncedCount),
                'status' => 'active',
            ]);

            return [
                'status' => 'success',
                'synced' => $syncedCount,
            ];
        } catch (\Throwable $e) {
            Log::error('BloggerService syncPostsToDatabase exception: ' . $e->getMessage());

            return [
                'status' => 'error',
                'message' => $e->getMessage(),
                'synced' => 0,
            ];
        }
    }
}
