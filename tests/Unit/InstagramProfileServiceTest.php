<?php

namespace Tests\Unit;

use App\Services\InstagramProfileService;
use Tests\TestCase;

class InstagramProfileServiceTest extends TestCase
{
    public function test_it_parses_embedded_profile_html(): void
    {
        $payload = [
            'context' => [
                'followers_count' => 3504,
                'full_name' => 'Zal Marina',
                'graphql_media' => [
                    [
                        'shortcode_media' => [
                            '__typename' => 'GraphVideo',
                            'display_url' => 'https://cdn.example.com/reel-cover.jpg',
                            'edge_liked_by' => ['count' => 14],
                            'edge_media_to_caption' => [
                                'edges' => [
                                    ['node' => ['text' => 'Cocteles frente al mar']],
                                ],
                            ],
                            'product_type' => 'clips',
                            'shortcode' => 'ABC123',
                            'taken_at_timestamp' => 1771081215,
                            'thumbnail_src' => 'https://cdn.example.com/reel-thumb.jpg',
                        ],
                    ],
                    [
                        'shortcode_media' => [
                            '__typename' => 'GraphImage',
                            'display_url' => 'https://cdn.example.com/post.jpg',
                            'edge_media_to_caption' => [
                                'edges' => [
                                    ['node' => ['text' => 'Sabores de costa']],
                                ],
                            ],
                            'shortcode' => 'XYZ789',
                            'taken_at_timestamp' => 1771081216,
                        ],
                    ],
                ],
                'is_verified' => false,
                'posts_count' => 161,
                'profile_pic_url' => 'https://cdn.example.com/avatar.jpg',
                'username' => 'zalmarinamx',
            ],
        ];

        $embeddedJson = substr(json_encode(json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)), 1, -1);
        $html = '<div data-profile="1">contextJSON":"' . $embeddedJson . '","contextTitle":"Profile"</div>';

        $service = new InstagramProfileService();
        $profile = $service->parseProfileEmbedHtml($html, 'zalmarinamx');

        $this->assertNotNull($profile);
        $this->assertSame('@zalmarinamx', $profile['handle']);
        $this->assertSame('Zal Marina', $profile['name']);
        $this->assertSame(3504, $profile['followers_count']);
        $this->assertSame(161, $profile['posts_count']);
        $this->assertSame(2, $profile['recent_count']);
        $this->assertSame('https://www.instagram.com/zalmarinamx/', $profile['url']);
        $this->assertSame('https://cdn.example.com/avatar.jpg', $profile['avatar']);
        $this->assertCount(2, $profile['media']);
        $this->assertTrue($profile['media'][0]['is_reel']);
        $this->assertSame('https://www.instagram.com/reel/ABC123/', $profile['media'][0]['post_url']);
        $this->assertSame('https://www.instagram.com/p/XYZ789/', $profile['media'][1]['post_url']);
        $this->assertSame('Sabores de costa', $profile['media'][1]['caption']);
    }
}
