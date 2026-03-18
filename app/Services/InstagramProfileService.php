<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class InstagramProfileService
{
    private const CACHE_MINUTES = 30;

    private const DEFAULT_LIMIT = 6;

    public function getProfile(string $handle, int $limit = self::DEFAULT_LIMIT): ?array
    {
        $normalizedHandle = ltrim(trim($handle), '@');

        if ($normalizedHandle === '') {
            return null;
        }

        $limit = max(1, min($limit, 12));

        return Cache::remember(
            sprintf('instagram.profile.%s.%d', $normalizedHandle, $limit),
            now()->addMinutes(self::CACHE_MINUTES),
            function () use ($normalizedHandle, $limit): ?array {
                try {
                    $response = Http::withHeaders([
                        'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                        'Accept-Language' => 'es-MX,es;q=0.9,en;q=0.8',
                        'Referer' => 'https://www.instagram.com/',
                        'User-Agent' => 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36',
                    ])
                        ->timeout(10)
                        ->get("https://www.instagram.com/{$normalizedHandle}/embed/");

                    if (! $response->ok()) {
                        return null;
                    }

                    return $this->parseProfileEmbedHtml($response->body(), $normalizedHandle, $limit);
                } catch (Throwable $exception) {
                    report($exception);

                    return null;
                }
            }
        );
    }

    public function parseProfileEmbedHtml(string $html, string $handle, int $limit = self::DEFAULT_LIMIT): ?array
    {
        $rawContext = $this->extractEscapedStringAfter($html, 'contextJSON":"');

        if ($rawContext === null) {
            return null;
        }

        $contextJson = json_decode('"' . $rawContext . '"');

        if (! is_string($contextJson)) {
            return null;
        }

        $payload = json_decode($contextJson, true);
        $context = is_array($payload) ? ($payload['context'] ?? null) : null;

        if (! is_array($context)) {
            return null;
        }

        $mediaItems = collect($context['graphql_media'] ?? [])
            ->map(fn ($item) => is_array($item) ? ($item['shortcode_media'] ?? null) : null)
            ->filter(fn ($item) => is_array($item))
            ->values();

        $media = $mediaItems
            ->take($limit)
            ->map(function (array $item) use ($handle): ?array {
                $shortcode = (string) ($item['shortcode'] ?? '');
                $type = (string) ($item['__typename'] ?? '');
                $isReel = ($item['product_type'] ?? null) === 'clips';
                $imageUrl = $item['thumbnail_src']
                    ?? $item['display_url']
                    ?? data_get($item, 'display_resources.0.src')
                    ?? data_get($item, 'thumbnail_resources.0.src');

                if (! $imageUrl || $shortcode === '') {
                    return null;
                }

                return [
                    'caption' => data_get($item, 'edge_media_to_caption.edges.0.node.text'),
                    'comments_count' => (int) data_get($item, 'edge_media_to_comment.count', 0),
                    'image_url' => $imageUrl,
                    'is_reel' => $isReel,
                    'likes_count' => (int) data_get($item, 'edge_liked_by.count', 0),
                    'post_url' => sprintf(
                        'https://www.instagram.com/%s/%s/',
                        $isReel ? 'reel' : 'p',
                        $shortcode
                    ),
                    'shortcode' => $shortcode,
                    'thumbnail_url' => $item['thumbnail_src'] ?? $imageUrl,
                    'timestamp' => (int) ($item['taken_at_timestamp'] ?? 0),
                    'type' => $type,
                ];
            })
            ->filter()
            ->values();

        $username = (string) ($context['username'] ?? $handle);
        $cleanHandle = ltrim($username, '@');

        return [
            'avatar' => $context['profile_pic_url'] ?? null,
            'followers_count' => (int) ($context['followers_count'] ?? 0),
            'handle' => '@' . $cleanHandle,
            'is_live_feed' => $media->isNotEmpty(),
            'is_verified' => (bool) ($context['is_verified'] ?? $context['verified'] ?? false),
            'media' => $media->all(),
            'name' => $context['full_name'] ?? '@' . $cleanHandle,
            'posts_count' => (int) ($context['posts_count'] ?? $mediaItems->count()),
            'recent_count' => $media->count(),
            'url' => "https://www.instagram.com/{$cleanHandle}/",
        ];
    }

    private function extractEscapedStringAfter(string $html, string $needle): ?string
    {
        $start = strpos($html, $needle);

        if ($start === false) {
            return null;
        }

        $cursor = $start + strlen($needle);
        $length = strlen($html);
        $buffer = '';
        $escaped = false;

        for ($i = $cursor; $i < $length; $i++) {
            $character = $html[$i];

            if ($escaped) {
                $buffer .= $character;
                $escaped = false;

                continue;
            }

            if ($character === '\\') {
                $buffer .= $character;
                $escaped = true;

                continue;
            }

            if ($character === '"') {
                return $buffer;
            }

            $buffer .= $character;
        }

        return null;
    }
}
