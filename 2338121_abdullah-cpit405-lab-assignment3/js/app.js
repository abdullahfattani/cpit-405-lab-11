// Student: Abdullah Alfattani | Student ID: 2338121
const endpoint = '../controllers/api.php';
async function post(form) {
    const response = await fetch(endpoint, {method: 'POST', body: new FormData(form), signal: AbortSignal.timeout(15000)});
    const data = await response.json();
    if (!response.ok || !data.ok) throw new Error(data.message || 'The request failed.');
    return data;
}
function showError(target, error) { target.textContent = error.name === 'TimeoutError' ? 'Request timed out. Try again.' : error.message; target.classList.add('error'); }
const orderForm = document.querySelector('#order-form');
if (orderForm) orderForm.addEventListener('submit', async event => {
    event.preventDefault(); const button = orderForm.querySelector('button');
    const message = document.querySelector('#order-message'); button.disabled = true; message.classList.remove('error'); message.textContent = 'Sending your order…';
    try { const data = await post(orderForm); message.textContent = data.message; orderForm.reset(); }
    catch (error) { showError(message, error); }
    finally { button.disabled = false; }
});
function renderProducts(products) {
    const catalog = document.querySelector('#catalog'); catalog.replaceChildren();
    for (const product of products) {
        const card = document.createElement('article'); card.className = 'card';
        for (const [tag, value] of [['span', product.category], ['h2', product.name], ['p', product.description], ['strong', `SAR ${Number(product.price).toFixed(2)}`]]) {
            const node = document.createElement(tag); node.textContent = value; if (tag === 'span') node.className = 'eyebrow'; card.append(node);
        }
        catalog.append(card);
    }
    if (!products.length) catalog.textContent = 'No parts found.';
}
async function loadCatalog(format) {
    const status = document.querySelector('#catalog-status');
    const buttons = [...document.querySelectorAll('#load-json, #load-xml')];
    buttons.forEach(button => button.disabled = true); status.classList.remove('error'); status.textContent = `Loading ${format.toUpperCase()}…`;
    try {
        const params = new URLSearchParams({resource: 'products', format, search: document.querySelector('#part-search').value.trim()});
        const response = await fetch(`${endpoint}?${params}`, {signal: AbortSignal.timeout(15000)});
        let products;
        if (format === 'xml') {
            const xml = new DOMParser().parseFromString(await response.text(), 'application/xml');
            if (xml.querySelector('parsererror')) throw new Error('Invalid XML response.');
            if (!response.ok) throw new Error(xml.querySelector('message')?.textContent || 'XML request failed.');
            products = [...xml.querySelectorAll('data > item')].map(item => Object.fromEntries([...item.children].map(node => [node.tagName, node.textContent])));
        } else {
            const data = await response.json();
            if (!response.ok || !data.ok) throw new Error(data.message || 'JSON request failed.'); products = data.data;
        }
        renderProducts(products); status.textContent = `${products.length} parts loaded using ${format.toUpperCase()}.`;
    } catch (error) { showError(status, error); }
    finally { buttons.forEach(button => button.disabled = false); }
}
document.querySelector('#load-json')?.addEventListener('click', () => loadCatalog('json'));
document.querySelector('#load-xml')?.addEventListener('click', () => loadCatalog('xml'));
document.querySelector('#part-search')?.addEventListener('keydown', event => { if (event.key === 'Enter') { event.preventDefault(); loadCatalog('json'); } });
// Delegation keeps update/delete handling on one parent, even after DOM changes.
document.querySelector('#orders')?.addEventListener('submit', async event => {
    const form = event.target.closest('form'); if (!form) return;
    event.preventDefault(); const message = document.querySelector('#orders-message');
    const button = form.querySelector('button'); button.disabled = true; message.classList.remove('error'); message.textContent = 'Saving…';
    try {
        const data = await post(form); message.textContent = data.message;
        if (form.classList.contains('delete-form')) {
            form.closest('[data-order-id]').remove();
            if (!document.querySelector('[data-order-id]')) { const empty = document.createElement('p'); empty.textContent = 'No orders yet.'; document.querySelector('#orders').append(empty); }
        }
    } catch (error) { showError(message, error); }
    finally { button.disabled = false; }
});
