<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\AiGeneration;

class AiContentService
{
    /**
     * Generate article content using AI.
     *
     * This method abstracts the AI provider so that we can swap
     * OpenAI, Gemini, or other providers easily.
     */
    public function generateArticle(int $userId, array $params): array
    {
        $prompt = $this->buildPrompt($params);
        $providers = ['gemini', 'groq', 'openai'];
        $lastError = '';

        foreach ($providers as $provider) {
            // Log the generation attempt
            $generation = AiGeneration::create([
                'user_id' => $userId,
                'type' => 'article',
                'provider' => $provider,
                'prompt' => $prompt,
                'status' => 'processing',
            ]);

            try {
                $result = match ($provider) {
                    'gemini' => $this->callGemini($prompt, $params['keyword'] ?? '', $params),
                    'groq' => $this->callGroq($prompt, $params['keyword'] ?? '', $params),
                    'openai' => $this->callOpenAI($prompt, $params['keyword'] ?? '', $params),
                };

                $generation->update([
                    'response' => $result['content'],
                    'status' => 'success',
                ]);

                return [
                    'status' => 'success',
                    'title' => $result['title'] ?? $params['title'] ?? 'Untitled',
                    'content' => $result['content'],
                    'meta_description' => $result['meta_description'] ?? '',
                    'tags' => $result['tags'] ?? '',
                    'focus_keyword' => !empty($result['focus_keyword']) ? $result['focus_keyword'] : ($params['keyword'] ?? ''),
                    'featured_image_url' => $result['featured_image_url'] ?? '',
                    'generation_id' => $generation->id,
                ];

            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("AI Provider $provider failed: " . $e->getMessage());
                $lastError = $e->getMessage();
                
                $generation->update([
                    'response' => $lastError,
                    'status' => 'failed',
                ]);
            }
        }

        return [
            'status' => 'error',
            'message' => 'Semua provider AI gagal memproses permintaan. Error terakhir: ' . $lastError,
        ];
    }

    /**
     * Build the prompt string based on user params.
     */
    protected function buildPrompt(array $params): string
    {
        $keyword = $params['keyword'] ?? 'topik umum';
        $categoryNames = $params['category_names'] ?? [];
        $context = trim($params['context'] ?? $params['instructions'] ?? '');
        $seoPlugin = ($params['seo_plugin'] ?? 'yoast') === 'aioseo' ? 'aioseo' : 'yoast';

        // Directives for categories and context / angle
        $contextDirectives = '';
        if (!empty($categoryNames)) {
            $catStr = is_array($categoryNames) ? implode(', ', $categoryNames) : $categoryNames;
            $contextDirectives .= "\n- Kategori / rubrik website target: '{$catStr}'. Wajib sesuaikan sudut pandang dan ranah pembahasannya agar sangat relevan dengan kategori tersebut.";
        }
        if (!empty($context)) {
            $contextDirectives .= "\n- PENTING / ARAHAN SUDUT PANDANG KHUSUS: {$context}. Wajib jadikan arahan ini sebagai fokus utama artikel. JANGAN beralih ke peristiwa lampau atau topik lain yang tidak relevan dengan arahan sudut pandang ini!";
        }

        if ($seoPlugin === 'aioseo') {
            $prompt = "buatkan saya artikel berbahasa Indonesia untuk di post di web menggunakan standar optimasi AIOSEO (All in One SEO - TruSEO & Headline Analyzer) dengan focus keyphrase '{$keyword}' (ringkas 1-4 kata).
Aturan WAJIB khusus AIOSEO:
1. JUDUL (Page Title Width & Headline Analyzer): Panjang judul WAJIB sangat ringkas sekitar 35-48 karakter (JANGAN lebih dari 48 karakter agar lebar piksel Google aman dan tidak terpotong di AIOSEO!) dan usahakan sekitar 5-6 kata saja. Gunakan gaya judul List (angka) atau How-To (Cara/Panduan) dengan kata emosional/power word yang kuat agar skor AIOSEO Headline Analyzer hijau.
2. KONTEN: Buat artikel lengkap, mendalam, dan komprehensif minimal 600-800 kata.
3. KEYWORDS: Buatkan 12 keyword terkait dalam bentuk koma yang spesifik sesuai topik.
4. META DESCRIPTION: Panjang ideal 120-140 karakter (WAJIB kurang dari 140 karakter agar aman dari batas 160 karakter AIOSEO), WAJIB memuat focus keyphrase di dalamnya. Jika berkaitan dengan daerah/kota tertentu di Indonesia, sebutkan di bagian ---LOCATION--- dan di meta description.";
        } else {
            $prompt = "buatkan saya artikel berbahasa Indonesia untuk di post di web dengan focus keywordnya '{$keyword}' (pastikan focus keywordnya ringkas maksimal 4 kata). dan kembangkan judulnya agar support dan keindeks di pencarian AI/support GEO dan support SEO dengan maksimal 60 karakter (jangan lebih!). buat artikel yang lengkap, mendalam, dan komprehensif dengan panjang minimal 600 sampai 800 kata (WAJIB minimal 600 kata, jangan kurang dari 600 kata!). dan buatkan 12 keywordnya dalam bentuk koma (buat keyword yang sesuai dengan isi materi dan topik artikel (jangan yang out of topic, dan jangan yang melebar. jadi spesifik sesuai focus keyphrase)). buatkan meta descriptionnya maksimal 139 karakter/huruf (jangan lebih dari 139 karakter!) dan WAJIB memuat focus keyword di dalamnya. Jika artikel membahas atau berkaitan dengan suatu daerah/kota tertentu di Indonesia (misalnya Surakarta, Solo, Sukoharjo, Yogyakarta, Semarang, Jakarta, Surabaya, dll), sebutkan nama daerah/kota tersebut di bagian ---LOCATION--- dan WAJIB sebutkan nama daerah/kota tersebut dalam penulisan meta description. Buat format artikelnya agar support GEO dan SEO.";
        }

        if (!empty($contextDirectives)) {
            $prompt .= "\n\nKonteks & Sudut Pandang Pembahasan:" . $contextDirectives;
        }

        $subHeadingDirective = $seoPlugin === 'aioseo'
            ? "- Semua sub-judul atau sub-bab pembahasan materi di bawahnya WAJIB menggunakan tag H4 + Bold + Rata Kiri (<h4 style=\"text-align: left;\"><strong>...</strong></h4>), dan MINIMAL 1 sub-judul WAJIB memuat frasa focus keyphrase untuk memenuhi syarat TruSEO AIOSEO."
            : "- Semua sub-judul atau sub-bab pembahasan materi di bawahnya WAJIB menggunakan tag H4 + Bold + Rata Kiri (<h4 style=\"text-align: left;\"><strong>...</strong></h4>).";

        $titleLimitLabel = $seoPlugin === 'aioseo' ? 'max 48 karakter (5-6 kata)' : 'max 60 karakter';
        $metaLimitLabel = $seoPlugin === 'aioseo' ? '120-140 karakter (max 140 karakter)' : 'maksimal 139 karakter';

        $prompt .= "\n\nKetentuan struktur dan styling HTML konten artikel:
- Pada baris paling pertama di dalam isi konten artikel, awali dengan judul artikel yang diformat H2 + Bold + Center: <h2 style=\"text-align: center;\"><strong>[Judul Artikel]</strong></h2>.
- HANYA judul di baris paling pertama tersebut yang menggunakan tag H2. JANGAN gunakan tag H2 lain di bagian bawahnya!
- Paragraf pertama (<p>) WAJIB langsung memuat frasa focus keyword pada kalimat pertamanya secara persis (exact match). JANGAN membuka dengan basa-basi tanpa menyebutkan focus keyword di kalimat pertama agar lolos audit SEO (Keyphrase in introduction).
{$subHeadingDirective}
- Paragraf isi artikel menggunakan tag <p>. Jika ada daftar poin gunakan <ul> dan <li>.
- JANGAN gunakan tag <!DOCTYPE>, <html>, <head>, atau <body>, dan JANGAN membungkusnya dengan blok kode markdown seperti ```html.

Format output yang WAJIB (STRICT) Anda ikuti:
---FOCUS_KEYWORD---
[focus keyphrase 1-4 kata]
---LOCATION---
[1 nama kota/kabupaten/daerah Indonesia yang dibahas jika ada, contoh: Surakarta, Solo, Sukoharjo, Yogyakarta, dsb. Jika tidak ada nama daerah spesifik, tuliskan topik utama artikel]
---TITLE---
[judul artikel {$titleLimitLabel}, tanpa tanda petik]
---META_DESCRIPTION---
[meta description {$metaLimitLabel}, wajib memuat focus keyword, sebutkan nama daerah/kota jika ada, tanpa tanda petik]
---KEYWORDS---
[12 keyword terpisahkan koma]
---CONTENT---
<h2 style=\"text-align: center;\"><strong>[judul artikel yang sama persis dengan ---TITLE---]</strong></h2>
<p>[paragraf pembuka dimana kalimat pertama langsung memuat focus keyword persis] ... isi artikel lengkap mendalam minimal 600 kata, dengan sub judul H4 bold rata kiri <h4 style=\"text-align: left;\"><strong>...</strong></h4>]";

        return $prompt;
    }

    /**
     * Call the Gemini API.
     */
    protected function callGemini(string $prompt, string $fallbackKeyword = '', array $extraParams = []): array
    {
        $apiKey = config('services.gemini.api_key');
        
        if (!$apiKey) {
            throw new \Exception('API Key Gemini belum dikonfigurasi. Tambahkan GEMINI_API_KEY di file .env');
        }

        $models = array_unique([
            config('services.gemini.model', 'gemini-3.8-flash'),
            'gemini-3.8-flash',
            'gemini-3.5-flash',
            'gemini-flash-latest',
            'gemini-2.5-flash'
        ]);

        $safetySettings = [
            ['category' => 'HARM_CATEGORY_HARASSMENT', 'threshold' => 'BLOCK_NONE'],
            ['category' => 'HARM_CATEGORY_HATE_SPEECH', 'threshold' => 'BLOCK_NONE'],
            ['category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT', 'threshold' => 'BLOCK_NONE'],
            ['category' => 'HARM_CATEGORY_DANGEROUS_CONTENT', 'threshold' => 'BLOCK_NONE'],
            ['category' => 'HARM_CATEGORY_CIVIC_INTEGRITY', 'threshold' => 'BLOCK_NONE'],
        ];

        $lastError = '';
        foreach ($models as $model) {
            try {
                $response = Http::timeout(60)
                    ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}", [
                        'contents' => [
                            [
                                'parts' => [
                                    ['text' => $prompt]
                                ]
                            ]
                        ],
                        'safetySettings' => $safetySettings,
                        'generationConfig' => [
                            'temperature' => 0.7,
                            'maxOutputTokens' => 8192,
                        ],
                    ]);

                if ($response->successful()) {
                    $candidate = $response->json('candidates.0');
                    $finishReason = $candidate['finishReason'] ?? 'STOP';
                    $text = $candidate['content']['parts'][0]['text'] ?? '';

                    if (!empty($text)) {
                        try {
                            return $this->parseResponse($text, $fallbackKeyword, $extraParams);
                        } catch (\Exception $e) {
                            $lastError = $e->getMessage() . " (finishReason: {$finishReason})";
                            Log::warning("Gemini model {$model} parsed with error: {$lastError}");
                        }
                    } else {
                        $lastError = "Response Gemini kosong (finishReason: {$finishReason})";
                        Log::warning("Gemini model {$model}: {$lastError}");
                    }
                } else {
                    $lastError = $response->body();
                    Log::warning("Gemini model {$model} returned error: {$lastError}");
                }
            } catch (\Exception $e) {
                $lastError = $e->getMessage();
                Log::warning("Gemini model {$model} exception: {$lastError}");
            }
        }

        throw new \Exception('Gemini API error: ' . $lastError);
    }

    /**
     * Call the OpenAI API.
     */
    protected function callOpenAI(string $prompt, string $fallbackKeyword = '', array $extraParams = []): array
    {
        $apiKey = config('services.openai.api_key');

        if (!$apiKey) {
            throw new \Exception('API Key OpenAI belum dikonfigurasi. Tambahkan OPENAI_API_KEY di file .env');
        }

        $response = Http::withToken($apiKey)
            ->timeout(60)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'system', 'content' => 'Kamu adalah penulis konten SEO profesional berbahasa Indonesia.'],
                    ['role' => 'user', 'content' => $prompt],
                ],
                'temperature' => 0.7,
                'max_tokens' => 4096,
            ]);

        if (!$response->successful()) {
            throw new \Exception('OpenAI API error: ' . $response->body());
        }

        $text = $response->json('choices.0.message.content', '');
        return $this->parseResponse($text, $fallbackKeyword, $extraParams);
    }

    /**
     * Call the Groq API.
     */
    protected function callGroq(string $prompt, string $fallbackKeyword = '', array $extraParams = []): array
    {
        $apiKey = config('services.groq.api_key');

        if (!$apiKey) {
            throw new \Exception('API Key Groq belum dikonfigurasi. Tambahkan GROQ_API_KEY di file .env');
        }

        $response = Http::withToken($apiKey)
            ->timeout(60)
            ->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => 'openai/gpt-oss-120b',
                'messages' => [
                    ['role' => 'system', 'content' => 'Kamu adalah penulis konten SEO profesional berbahasa Indonesia.'],
                    ['role' => 'user', 'content' => $prompt],
                ],
                'temperature' => 0.7,
                'max_tokens' => 4096,
            ]);

        if (!$response->successful()) {
            throw new \Exception('Groq API error: ' . $response->body());
        }

        $text = $response->json('choices.0.message.content', '');
        return $this->parseResponse($text, $fallbackKeyword, $extraParams);
    }

    /**
     * Parse the AI response text into structured data.
     */
    protected function parseResponse(string $text, string $fallbackKeyword = '', array $extraParams = []): array
    {
        $title = '';
        $metaDescription = '';
        $focusKeyword = '';
        $location = '';
        $content = $text; // Default fallback

        if (preg_match('/---FOCUS_KEYWORD---\s*\n(.+?)(?=\n---|$)/is', $text, $matches)) {
            $focusKeyword = trim($matches[1]);
        }

        if (preg_match('/---LOCATION---\s*\n(.+?)(?=\n---|$)/is', $text, $matches)) {
            $location = trim($matches[1]);
        }

        if (preg_match('/---TITLE---\s*\n(.+)/i', $text, $matches)) {
            $title = trim($matches[1]);
        }

        if (preg_match('/---META_DESCRIPTION---\s*\n(.+?)(?=\n---|$)/is', $text, $matches)) {
            $metaDescription = trim($matches[1]);
        }
        
        $keywords = '';
        if (preg_match('/---KEYWORDS---\s*\n(.+?)(?=\n---|$)/is', $text, $matches)) {
            $keywords = trim($matches[1]);
        }

        if (preg_match('/---CONTENT---\s*\n([\s\S]+)$/i', $text, $matches)) {
            $content = trim($matches[1]);
        }

        // Clean up markdown code blocks if the AI wrapped content in ```html ... ```
        $content = preg_replace('/^```(?:html)?\s*/i', '', $content);
        $content = preg_replace('/\s*```$/', '', $content);

        // Strip full HTML document boilerplate (<!DOCTYPE html>, <html>, <head>, <body>) if generated
        if (preg_match('/<body[^>]*>([\s\S]*?)<\/body>/i', $content, $bodyMatches)) {
            $content = trim($bodyMatches[1]);
        } else {
            $content = preg_replace('/<!DOCTYPE[^>]*>/i', '', $content);
            $content = preg_replace('/<\/?(html|head)[^>]*>/i', '', $content);
        }

        // Clean up title (remove outer quotes if AI wrapped it in quotes)
        $title = trim($title, " \t\n\r\0\x0B\"'“”«»");

        // Clean up meta description and enforce max 139 characters
        $metaDescription = trim($metaDescription, " \t\n\r\0\x0B\"'“”«»");
        if (mb_strlen($metaDescription) > 139) {
            $truncated = mb_substr($metaDescription, 0, 136);
            $lastSpace = mb_strrpos($truncated, ' ');
            if ($lastSpace !== false && $lastSpace > 100) {
                $metaDescription = mb_substr($truncated, 0, $lastSpace) . '...';
            } else {
                $metaDescription = $truncated . '...';
            }
        }

        // Clean up focus keyword (fallback to user param if empty)
        $focusKeyword = trim($focusKeyword, " \t\n\r\0\x0B\"'“”«»");
        if (empty($focusKeyword)) {
            $focusKeyword = $fallbackKeyword;
        }

        // Standardize heading hierarchy:
        // Strip any leading H2 from body so we control the exact opening H2 title with internal link
        if (preg_match('/^\s*<h2[^>]*>[\s\S]*?<\/h2>\s*/i', $content, $h2Match)) {
            $body = substr($content, strlen($h2Match[0]));
        } else {
            $body = $content;
        }

        // All other headings (H2, H3) inside the body are converted to H4 + Bold + Left
        $body = preg_replace_callback('/<h[23][^>]*>([\s\S]*?)<\/h[23]>/i', function ($m) {
            $inner = strip_tags($m[1], '<strong><b><em><i>');
            $innerClean = preg_replace('/^\s*<strong[^>]*>([\s\S]*?)<\/strong>\s*$/i', '$1', trim($inner));
            return '<h4 style="text-align: left;"><strong>' . trim($innerClean) . '</strong></h4>';
        }, $body);

        // Ensure existing H4 tags have style="text-align: left;" and bold
        $body = preg_replace_callback('/<h4(?![^>]*style=)[^>]*>([\s\S]*?)<\/h4>/i', function ($m) {
            $inner = trim($m[1]);
            if (!str_contains($inner, '<strong')) {
                $inner = '<strong>' . $inner . '</strong>';
            }
            return '<h4 style="text-align: left;">' . $inner . '</h4>';
        }, $body);

        // Guarantee Keyphrase in Introduction (Yoast SEO requirement):
        // Yoast requires the exact focus keyphrase to appear in the first paragraph (<p>) of the post.
        if (!empty($focusKeyword)) {
            if (preg_match('/<p[^>]*>([\s\S]*?)<\/p>/i', $body, $pMatch)) {
                $firstPContent = $pMatch[1];
                if (stripos(strip_tags($firstPContent), $focusKeyword) === false) {
                    $cleanFirstP = ltrim($firstPContent);
                    $replacementP = '<p>Membahas mengenai <strong>' . htmlspecialchars($focusKeyword, ENT_QUOTES, 'UTF-8') . '</strong>, ' . lcfirst($cleanFirstP) . '</p>';
                    $body = preg_replace('/<p[^>]*>[\s\S]*?<\/p>/i', $replacementP, $body, 1);
                }
            } else {
                $body = '<p>Ulasan lengkap mengenai <strong>' . htmlspecialchars($focusKeyword, ENT_QUOTES, 'UTF-8') . '</strong>.</p>' . "\n\n" . $body;
            }
        }

        // ========================================================
        // 1. OUTBOUND LINK (Tautan Eksternal Wikipedia Daerah/Kota)
        // ========================================================
        $wikiLink = $this->resolveWikipediaLink($location, $focusKeyword, $title);
        $metaDescWithLink = htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8');
        if ($wikiLink && !empty($wikiLink['url']) && !empty($wikiLink['term'])) {
            $injected = $this->injectOutboundLink($metaDescription, $wikiLink['term'], $wikiLink['url']);
            if ($injected !== $metaDescription) {
                $metaDescWithLink = $injected;
            } else {
                // Term was not in meta description, inject into first occurrence in body
                $body = $this->injectOutboundLink($body, $wikiLink['term'], $wikiLink['url']);
            }
        }
        $metaParagraph = '<p>' . $metaDescWithLink . '</p>';

        // 2. Judul H2 Bold Center (link permalink akan ditempelkan setelah artikel dipublish ke WordPress)
        $escapedTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
        $expectedH2 = '<h2 style="text-align: center;"><strong>' . $escapedTitle . '</strong></h2>';

        // Final Structured Content:
        // 1. Paragraph Meta Description (with Outbound Link)
        // 2. Judul H2 Bold Center (with Internal Link)
        // 3. Body paragraphs & H4 subheadings
        $content = $metaParagraph . "\n\n" . $expectedH2 . "\n\n" . trim($body);

        // Validate that content is sufficiently complete (minimum 250 words)
        $cleanContent = strip_tags($content);
        $wordCount = str_word_count($cleanContent);
        if ($wordCount < 250) {
            throw new \Exception("Hasil generasi AI terpotong atau tidak lengkap (hanya {$wordCount} kata). Perlu dicoba ulang atau beralih ke provider cadangan.");
        }

        // Featured image is set to null during AI generation so user can upload/input manually
        $featuredImageUrl = null;

        return [
            'title' => $title,
            'meta_description' => $metaDescription,
            'content' => trim($content),
            'tags' => $keywords,
            'focus_keyword' => $focusKeyword,
            'featured_image_url' => $featuredImageUrl,
            'wiki_link' => $wikiLink,
        ];
    }

    /**
     * Resolve official Wikipedia URL for a location or keyword.
     */
    public function resolveWikipediaLink(?string $location, string $focusKeyword = '', string $title = ''): ?array
    {
        $candidates = [];
        if (!empty($location)) {
            $candidates[] = trim($location);
        }

        // Also check for known Indonesian regions in keyword or title
        $commonRegions = [
            'Surakarta', 'Solo', 'Sukoharjo', 'Boyolali', 'Klaten', 'Karanganyar', 'Wonogiri', 'Sragen',
            'Semarang', 'Yogyakarta', 'Jogja', 'Magelang', 'Salatiga', 'Kudus', 'Jepara', 'Pati',
            'Jakarta', 'Bandung', 'Surabaya', 'Malang', 'Sidoarjo', 'Banyuwangi', 'Bali', 'Denpasar',
            'Medan', 'Palembang', 'Padang', 'Makassar', 'Manado', 'Balikpapan', 'Samarinda', 'Pontianak'
        ];
        $combinedText = $focusKeyword . ' ' . $title . ' ' . ($location ?? '');
        foreach ($commonRegions as $reg) {
            if (stripos($combinedText, $reg) !== false && !in_array($reg, $candidates)) {
                $candidates[] = $reg;
            }
        }

        // Fallback candidates: focus keyword
        if (!empty($focusKeyword) && !in_array($focusKeyword, $candidates)) {
            $candidates[] = $focusKeyword;
        }

        foreach ($candidates as $term) {
            $url = $this->queryWikipediaApi($term);
            if ($url) {
                return [
                    'term' => $term,
                    'url' => $url,
                ];
            }
        }

        return null;
    }

    /**
     * Query Wikipedia Indonesia OpenSearch REST API.
     */
    protected function queryWikipediaApi(string $term): ?string
    {
        $term = trim($term);
        if (empty($term)) {
            return null;
        }

        try {
            $response = Http::timeout(6)
                ->withHeaders([
                    'User-Agent' => 'BSWGeneratorBot/1.0 (WordPress Automation; support@portalsoloraya.com)'
                ])
                ->get('https://id.wikipedia.org/w/api.php', [
                    'action' => 'opensearch',
                    'search' => $term,
                    'limit' => 1,
                    'namespace' => 0,
                    'format' => 'json'
                ]);

            if ($response->successful()) {
                $data = $response->json();
                $url = $data[3][0] ?? null;
                if (!empty($url)) {
                    return $url;
                }
            }
        } catch (\Throwable $e) {
            Log::warning("Wikipedia search failed for '{$term}': " . $e->getMessage());
        }

        return null;
    }

    /**
     * Inject an outbound link into the first occurrence of a term in text.
     */
    public function injectOutboundLink(string $text, string $term, string $url): string
    {
        if (empty($term) || empty($url)) {
            return $text;
        }

        // First attempt: match term case-insensitively using word boundary
        $escaped = preg_quote($term, '/');
        $pattern = '/\b(' . $escaped . ')\b/iu';

        $replaced = false;
        $result = preg_replace_callback($pattern, function ($matches) use ($url, &$replaced) {
            if (!$replaced) {
                $replaced = true;
                return '<a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener noreferrer">' . $matches[1] . '</a>';
            }
            return $matches[0];
        }, $text);

        // Fallback attempt: simple case-insensitive substring replace if regex didn't match
        if (!$replaced) {
            $pos = mb_stripos($text, $term);
            if ($pos !== false) {
                $len = mb_strlen($term);
                $matchedText = mb_substr($text, $pos, $len);
                $link = '<a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener noreferrer">' . $matchedText . '</a>';
                $result = mb_substr($text, 0, $pos) . $link . mb_substr($text, $pos + $len);
            }
        }

        return $result ?: $text;
    }
}
