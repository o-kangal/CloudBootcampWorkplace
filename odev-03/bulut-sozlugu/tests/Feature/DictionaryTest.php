<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DictionaryTest extends TestCase
{
    public function test_home_page_lists_services(): void
    {
        $this->get('/')->assertOk()->assertSee('Bulut Sözlüğü')->assertSee('Compute Engine');
    }

    public function test_service_page_shows_all_three_providers(): void
    {
        $this->get('/sozluk/sanal-sunucu')->assertOk()
            ->assertSee(['Amazon EC2', 'Azure Virtual Machines', 'Compute Engine']);
    }

    public function test_unknown_service_returns_404(): void
    {
        $this->get('/sozluk/yok')->assertNotFound();
        $this->get('/api/services/yok')->assertNotFound()->assertJsonPath('message', 'Service not found.');
    }

    #[DataProvider('searches')]
    public function test_api_search(string $query, int $count, ?string $slug): void
    {
        $response = $this->getJson('/api/services?q='.urlencode($query))
            ->assertOk()->assertJsonPath('count', $count);

        if ($slug !== null) {
            $response->assertJsonPath('data.0.slug', $slug);
        }
    }

    /** @return array<string, array{string, int, ?string}> */
    public static function searches(): array
    {
        return [
            'everything' => ['', 18, 'alan-adi-sistemi'],
            'provider name' => ['ec2', 1, 'sanal-sunucu'],
            'Turkish letters' => ['YÜK DENGE', 1, 'yuk-dengeleyici'],
            'without Turkish letters' => ['yuk denge', 1, 'yuk-dengeleyici'],
            'only from the start of a word' => ['yuk', 1, 'yuk-dengeleyici'],
            'punctuation around a name' => ['aks', 1, 'kubernetes'],
            'dotless i' => ['ALAN ADI', 1, 'alan-adi-sistemi'],
            'no match' => ['xyz', 0, null],
        ];
    }

    public function test_api_returns_one_service(): void
    {
        $this->getJson('/api/services/nesne-depolama')->assertOk()->assertJsonPath('data.aws', 'Amazon S3');
    }
}
