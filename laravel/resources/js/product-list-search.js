/**
 * 商品一覧: 検索ボタン押下で非同期取得し、同一ページ内の表のみ更新する。
 */
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('product-search-form');
    const tbody = document.getElementById('product-list-tbody');
    if (!form || !tbody) {
        return;
    }

    const searchUrl = form.dataset.searchUrl;
    if (!searchUrl) {
        return;
    }

    function renderRows(products) {
        tbody.replaceChildren();

        if (!products.length) {
            const tr = document.createElement('tr');
            const td = document.createElement('td');
            td.colSpan = 6;
            td.className = 'text-center text-gray-500 py-8';
            td.textContent = '商品がありません。';
            tr.appendChild(td);
            tbody.appendChild(tr);
            return;
        }

        for (const p of products) {
            const tr = document.createElement('tr');

            const tdId = document.createElement('td');
            tdId.textContent = String(p.id);

            const tdName = document.createElement('td');
            tdName.textContent = p.product_name ?? '';

            const tdDesc = document.createElement('td');
            tdDesc.textContent = p.description ?? '';

            const tdImg = document.createElement('td');
            if (p.img_url) {
                const img = document.createElement('img');
                img.src = p.img_url;
                img.alt = '';
                img.className = 'h-12 w-12 object-cover rounded';
                img.addEventListener('error', () => {
                    img.style.display = 'none';
                });
                tdImg.appendChild(img);
            } else {
                const span = document.createElement('span');
                span.className = 'text-gray-400 text-xs';
                span.textContent = '—';
                tdImg.appendChild(span);
            }

            const tdPrice = document.createElement('td');
            tdPrice.textContent = p.price_formatted ?? '';

            const tdBtn = document.createElement('td');
            tdBtn.className = 'text-right';
            const a = document.createElement('a');
            a.href = p.detail_url ?? '#';
            a.className = 'ec-table__detail-btn';
            a.textContent = '詳細';
            tdBtn.appendChild(a);

            tr.append(tdId, tdName, tdDesc, tdImg, tdPrice, tdBtn);
            tbody.appendChild(tr);
        }
    }

    async function runSearch() {
        const fd = new FormData(form);
        const params = new URLSearchParams();
        const pn = fd.get('product_name');
        const minP = fd.get('min_price');
        const maxP = fd.get('max_price');
        if (pn) {
            params.set('product_name', String(pn));
        }
        if (minP !== null && minP !== '') {
            params.set('min_price', String(minP));
        }
        if (maxP !== null && maxP !== '') {
            params.set('max_price', String(maxP));
        }

        const qs = params.toString();
        const url = qs ? `${searchUrl}?${qs}` : searchUrl;

        const loadingTr = document.createElement('tr');
        const loadingTd = document.createElement('td');
        loadingTd.colSpan = 6;
        loadingTd.className = 'text-center text-gray-500 py-8';
        loadingTd.textContent = '読み込み中…';
        loadingTr.appendChild(loadingTd);
        tbody.replaceChildren(loadingTr);

        try {
            const res = await fetch(url, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });
            if (!res.ok) {
                throw new Error('search failed');
            }
            const data = await res.json();
            renderRows(data.products ?? []);

            const listPath = form.dataset.listUrl || '/products';
            const newUrl = qs ? `${listPath}?${qs}` : listPath;
            window.history.pushState({}, '', newUrl);
        } catch {
            tbody.replaceChildren();
            const errTr = document.createElement('tr');
            const errTd = document.createElement('td');
            errTd.colSpan = 6;
            errTd.className = 'text-center text-red-600 py-8';
            errTd.textContent = '検索に失敗しました。';
            errTr.appendChild(errTd);
            tbody.appendChild(errTr);
        }
    }

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        runSearch();
    });
});
