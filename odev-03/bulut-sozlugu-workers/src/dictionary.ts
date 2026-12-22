// TypeScript port of the Laravel class app/Support/ServiceDictionary.php.
import services from './services.json' with { type: 'json' };

export type Service = (typeof services)[number];

const SEARCHABLE = ['term', 'short', 'category', 'aws', 'azure', 'gcp', 'definition'] as const;

const FOLD: Record<string, string> = {
  İ: 'i', I: 'i', ı: 'i', Ş: 's', ş: 's', Ğ: 'g', ğ: 'g',
  Ü: 'u', ü: 'u', Ö: 'o', ö: 'o', Ç: 'c', ç: 'c',
};

/**
 * Folds case and Turkish letters, so "yuk" matches "Yük". The leading space
 * makes matches start at a word: "yuk" does not match "büyük".
 */
function fold(text: string): string {
  const folded = text.replace(/[İIıŞşĞğÜüÖöÇç]/g, (letter) => FOLD[letter] ?? letter).toLowerCase();
  return ` ${folded.replace(/[^\p{L}\p{N}]+/gu, ' ').trim()}`;
}

export function find(slug: string): Service | undefined {
  return services.find((service) => service.slug === slug);
}

export function search(query: string): Service[] {
  const needle = fold(query);
  if (needle.trim() === '') return services;
  return services.filter((service) => fold(SEARCHABLE.map((key) => service[key]).join(' ')).includes(needle));
}
