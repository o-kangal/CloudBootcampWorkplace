import assert from 'node:assert/strict';
import { test } from 'node:test';
import worker from '../src/index.ts';

interface Body { count?: number; message?: string; data?: { slug: string }[] }

async function get(path: string): Promise<{ status: number; body: Body }> {
  const response = worker.fetch(new Request(`https://example.com${path}`));
  return { status: response.status, body: (await response.json()) as Body };
}

// The same cases as the Laravel test tests/Feature/DictionaryTest.php.
const searches: [query: string, count: number, slug?: string][] = [
  ['', 18, 'alan-adi-sistemi'],
  ['ec2', 1, 'sanal-sunucu'],
  ['YÜK DENGE', 1, 'yuk-dengeleyici'],
  ['yuk denge', 1, 'yuk-dengeleyici'],
  ['yuk', 1, 'yuk-dengeleyici'],
  ['aks', 1, 'kubernetes'],
  ['ALAN ADI', 1, 'alan-adi-sistemi'],
  ['xyz', 0],
];

for (const [query, count, slug] of searches) {
  test(`search "${query}"`, async () => {
    const { status, body } = await get(`/api/services?q=${encodeURIComponent(query)}`);
    assert.equal(status, 200);
    assert.equal(body.count, count);
    assert.equal(body.data?.[0]?.slug, slug);
  });
}

test('returns one service', async () => {
  const { status, body } = await get('/api/services/nesne-depolama');
  assert.equal(status, 200);
  assert.equal((body.data as unknown as { aws: string }).aws, 'Amazon S3');
});

test('unknown service returns 404', async () => {
  const { status, body } = await get('/api/services/yok');
  assert.equal(status, 404);
  assert.equal(body.message, 'Service not found.');
});

test('only GET and HEAD are allowed', () => {
  assert.equal(worker.fetch(new Request('https://example.com/api/services', { method: 'POST' })).status, 405);
});
