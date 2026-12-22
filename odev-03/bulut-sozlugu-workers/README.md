# Bulut Sözlüğü on Cloudflare Workers

The Workers version of the Laravel app in `../bulut-sozlugu`: https://bulut-sozlugu.onurkangal.workers.dev

- `public/`: static HTML exported from the Laravel pages, plus the same CSS and JavaScript
- `src/dictionary.ts`: TypeScript port of `app/Support/ServiceDictionary.php`
- `src/index.ts`: the `/api/services` and `/api/services/{slug}` endpoints

```bash
pnpm install
pnpm test          # API tests
pnpm run check     # type check
pnpm run dev       # http://localhost:8787
pnpm run deploy    # publish with Wrangler
pnpm run export    # export the pages again after the Laravel app changes
```
