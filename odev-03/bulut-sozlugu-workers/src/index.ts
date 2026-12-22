import { find, search } from './dictionary.ts';

const RUNTIME = 'Cloudflare Workers / TypeScript';

export default {
  fetch(request: Request): Response {
    if (request.method !== 'GET' && request.method !== 'HEAD') {
      return Response.json({ runtime: RUNTIME, message: 'Method not allowed.' }, { status: 405, headers: { Allow: 'GET, HEAD' } });
    }

    const url = new URL(request.url);

    if (url.pathname === '/api/services') {
      const query = [...(url.searchParams.get('q') ?? '').trim()].slice(0, 100).join('');
      const data = search(query);
      return Response.json({ runtime: RUNTIME, query, count: data.length, data });
    }

    const slug = /^\/api\/services\/([^/]+)$/.exec(url.pathname)?.[1];
    const service = slug === undefined ? undefined : find(slug);

    return service === undefined
      ? Response.json({ runtime: RUNTIME, message: 'Service not found.' }, { status: 404 })
      : Response.json({ runtime: RUNTIME, data: service });
  },
};
