<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * Read-only access to the service list in resources/data/services.json.
 */
class ServiceDictionary
{
    private const array SEARCHABLE = ['term', 'short', 'category', 'aws', 'azure', 'gcp', 'definition'];

    private const array FOLD = [
        'İ' => 'i', 'I' => 'i', 'ı' => 'i', 'Ş' => 's', 'ş' => 's', 'Ğ' => 'g', 'ğ' => 'g',
        'Ü' => 'u', 'ü' => 'u', 'Ö' => 'o', 'ö' => 'o', 'Ç' => 'c', 'ç' => 'c',
    ];

    /** @return Collection<int, array<string, string>> */
    public function all(): Collection
    {
        return collect(json_decode(
            file_get_contents(resource_path('data/services.json')),
            associative: true,
            flags: JSON_THROW_ON_ERROR,
        ));
    }

    /** @return array<string, string>|null */
    public function find(string $slug): ?array
    {
        return $this->all()->firstWhere('slug', $slug);
    }

    /** @return Collection<int, array<string, string>> */
    public function search(string $query): Collection
    {
        $needle = $this->fold($query);

        if (trim($needle) === '') {
            return $this->all();
        }

        return $this->all()->filter(function (array $service) use ($needle): bool {
            $haystack = implode(' ', array_map(fn (string $key) => $service[$key], self::SEARCHABLE));

            return str_contains($this->fold($haystack), rtrim($needle));
        })->values();
    }

    /**
     * Folds case and Turkish letters, so "yuk" matches "Yük". The leading space
     * makes matches start at a word: "yuk" does not match "büyük".
     */
    private function fold(string $text): string
    {
        return ' '.trim(preg_replace('/[^\p{L}\p{N}]+/u', ' ', mb_strtolower(strtr($text, self::FOLD))));
    }
}
