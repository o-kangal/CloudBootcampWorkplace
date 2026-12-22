// Live search: asks the API which entries match and hides the rest.
// The same file runs on the Laravel server and on Cloudflare Workers.
const runtime = document.querySelector('#runtime');
const input = document.querySelector('#q');
const status = document.querySelector('#status');
let latest = 0;

async function search(query) {
  const id = ++latest;
  try {
    const response = await fetch(`/api/services?q=${encodeURIComponent(query)}`);
    if (!response.ok) throw new Error(`HTTP ${response.status}`);
    const result = await response.json();
    if (id !== latest) return;
    runtime.textContent = `· yanıtı veren: ${result.runtime}`;
    if (!input) return;
    const found = new Set(result.data.map((service) => service.slug));
    for (const entry of document.querySelectorAll('[data-slug]')) entry.hidden = !found.has(entry.dataset.slug);
    for (const group of document.querySelectorAll('.letter')) group.hidden = !group.querySelector('article:not([hidden])');
    status.textContent = query.trim() === '' ? `${result.count} madde` : result.count === 0 ? `"${query}" için madde bulunamadı.` : `"${query}" için ${result.count} madde`;
  } catch {
    if (id === latest && status) status.textContent = 'Arama şu an çalışmıyor. Birazdan tekrar dene.';
  }
}

if (input) {
  input.value = new URLSearchParams(location.search).get('q') ?? '';
  let timer;
  input.addEventListener('input', () => {
    clearTimeout(timer);
    timer = setTimeout(() => search(input.value), 150);
  });
  document.querySelector('#search').addEventListener('submit', (event) => {
    event.preventDefault();
    search(input.value);
  });
}
search(input?.value ?? '');
