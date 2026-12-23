<script>
// Search-as-you-type dropdown shared by the report and heatmap pages.
//   sfAutocomplete(inputEl, {
//       url:    '/safety/data/geo/suggest',
//       bias:   () => ({ lat, lng }),      // optional, orders results near the map centre
//       onPick: (place) => {},             // place = {label, lat, lng, bbox}
//       onEnter:(text) => {},              // Enter pressed with nothing highlighted
//   })
window.sfAutocomplete = function (input, opts) {
    const box = document.createElement('ul');
    box.className = 'sf-suggest';
    box.hidden = true;
    input.parentElement.appendChild(box);

    let items = [], active = -1, timer = null, ctrl = null;
    const cache = {};

    function hide() { box.hidden = true; active = -1; }

    function mark() {
        Array.prototype.forEach.call(box.children, (li, i) => li.classList.toggle('on', i === active));
    }

    function show(list) {
        items = list;
        active = -1;
        if (!list.length) { hide(); return; }
        box.innerHTML = '';
        list.forEach((it, i) => {
            const li = document.createElement('li');
            li.textContent = it.label;                       // textContent keeps place names from injecting HTML
            li.addEventListener('mousedown', (e) => { e.preventDefault(); pick(i); });
            box.appendChild(li);
        });
        box.hidden = false;
    }

    function pick(i) {
        const it = items[i];
        if (!it) return;
        input.value = it.label;
        hide();
        opts.onPick(it);
    }

    async function lookup(q) {
        const b = opts.bias ? opts.bias() : null;
        const key = q.toLowerCase() + '|' +
            (b ? b.lat.toFixed(1) + ',' + b.lng.toFixed(1) : 'global');
        if (cache[key]) { show(cache[key]); return; }
        if (ctrl) ctrl.abort();
        ctrl = new AbortController();
        const qs = new URLSearchParams({ q: q });
        if (b) { qs.set('lat', b.lat.toFixed(3)); qs.set('lng', b.lng.toFixed(3)); }
        try {
            const res = await fetch(opts.url + '?' + qs.toString(), {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                signal: ctrl.signal,
            });
            if (!res.ok) { hide(); return; }
            const data = await res.json();
            cache[key] = data.results || [];
            if (input.value.trim() === q) show(cache[key]);  // ignore answers for text that has since changed
        } catch (e) {
            if (e.name !== 'AbortError') hide();
        }
    }

    input.addEventListener('input', () => {
        clearTimeout(timer);
        const q = input.value.trim();
        if (q.length < 2) { hide(); return; }
        timer = setTimeout(() => lookup(q), 200);
    });

    input.addEventListener('keydown', (e) => {
        const open = !box.hidden && items.length;
        if (e.key === 'ArrowDown' && open) { e.preventDefault(); active = (active + 1) % items.length; mark(); }
        else if (e.key === 'ArrowUp' && open) { e.preventDefault(); active = (active - 1 + items.length) % items.length; mark(); }
        else if (e.key === 'Escape') { hide(); }
        else if (e.key === 'Enter') {
            e.preventDefault();
            clearTimeout(timer);
            if (open && active >= 0) pick(active);
            else { hide(); if (opts.onEnter) opts.onEnter(input.value.trim()); }
        }
    });

    input.addEventListener('blur', () => setTimeout(hide, 150));
    input.addEventListener('focus', () => { if (items.length && input.value.trim().length >= 3) box.hidden = false; });
};
</script>
