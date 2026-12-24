{{-- SafeRoute popups: replaces the browser's own alert / confirm / prompt boxes.
     alert('text')                 -> small message at the top right
     await srConfirm('text')       -> Yes / Cancel box, gives true or false
     await srPrompt('text')        -> box with a text field, gives the text or null
     <form data-confirm="text">    -> asks before the form is submitted --}}
<style>
    #sr-toasts { position: fixed; top: 20px; right: 20px; z-index: 99999; display: flex; flex-direction: column; gap: 10px; width: min(360px, calc(100vw - 40px)); }
    .sr-toast { display: flex; align-items: flex-start; gap: 12px; padding: 14px 16px; background: #fff; color: #17383b; border-left: 4px solid #087f83; border-radius: 10px; box-shadow: 0 8px 28px rgba(0, 0, 0, .16); font: 14px/1.5 Arial, sans-serif; animation: sr-in .2s ease-out; }
    .sr-toast.sr-warn { border-left-color: #dc2626; }
    .sr-toast p { flex: 1; margin: 0; white-space: pre-line; overflow-wrap: anywhere; }
    .sr-toast button { padding: 0 4px; border: 0; background: none; color: #64797c; font-size: 20px; line-height: 1; cursor: pointer; }
    #sr-dialog { width: min(400px, calc(100vw - 40px)); margin: auto; padding: 24px; box-sizing: border-box; border: 0; border-radius: 14px; background: #fff; color: #17383b; box-shadow: 0 18px 50px rgba(0, 0, 0, .28); font: 15px/1.5 Arial, sans-serif; }
    #sr-dialog::backdrop { background: rgba(12, 35, 38, .5); }
    #sr-dialog p { margin: 0 0 18px; }
    #sr-dialog input { width: 100%; margin: 0 0 18px; padding: 11px 12px; box-sizing: border-box; border: 1px solid #c5d5d6; border-radius: 8px; font: inherit; }
    .sr-actions { display: flex; justify-content: flex-end; gap: 10px; }
    .sr-actions button { padding: 10px 18px; border: 0; border-radius: 8px; font: bold 14px Arial, sans-serif; cursor: pointer; }
    #sr-cancel { background: #e8f0f0; color: #17383b; }
    #sr-ok { background: #087f83; color: #fff; }
    @keyframes sr-in { from { opacity: 0; transform: translateY(-8px); } }
    @media (prefers-reduced-motion: reduce) { .sr-toast { animation: none; } }
</style>

<div id="sr-toasts" role="status" aria-live="polite"></div>

<dialog id="sr-dialog" aria-labelledby="sr-text">
    <form method="dialog">
        <p id="sr-text"></p>
        <input id="sr-input" type="text" autocomplete="off" aria-labelledby="sr-text">
        <div class="sr-actions">
            <button type="button" id="sr-cancel">Cancel</button>
            <button type="submit" id="sr-ok" value="ok">Yes</button>
        </div>
    </form>
</dialog>

<script>
(function () {
    const toasts = document.getElementById('sr-toasts');
    const dialog = document.getElementById('sr-dialog');
    const input = document.getElementById('sr-input');

    // Every existing alert('...') on the page now shows this message instead
    window.alert = function (text) {
        text = String(text);
        const box = document.createElement('div');
        const isProblem = /could not|unable|unavailable|not supported|please|error|failed|none of/i.test(text);
        box.className = 'sr-toast' + (isProblem ? ' sr-warn' : '');

        const p = document.createElement('p');
        p.textContent = text;

        const close = document.createElement('button');
        close.type = 'button';
        close.textContent = '×';
        close.setAttribute('aria-label', 'Close message');
        close.onclick = () => box.remove();

        box.append(p, close);
        toasts.appendChild(box);
        setTimeout(() => box.remove(), Math.max(5000, text.length * 70));
    };

    function open(text, withInput) {
        document.getElementById('sr-text').textContent = text;
        document.getElementById('sr-ok').textContent = withInput ? 'Save' : 'Yes';
        input.hidden = !withInput;
        input.style.display = withInput ? '' : 'none';
        input.value = '';
        dialog.returnValue = '';
        dialog.showModal();
        (withInput ? input : document.getElementById('sr-cancel')).focus();

        return new Promise(resolve => {
            dialog.addEventListener('close', () => resolve(dialog.returnValue === 'ok'), { once: true });
        });
    }

    document.getElementById('sr-cancel').onclick = () => dialog.close('');

    window.srConfirm = text => open(text, false);
    window.srPrompt = async text => (await open(text, true)) ? input.value : null;

    // <form data-confirm="..."> asks first, then submits
    document.addEventListener('submit', async event => {
        const form = event.target;
        if (!form.dataset || !form.dataset.confirm) return;
        event.preventDefault();
        if (await srConfirm(form.dataset.confirm)) form.submit();
    });
})();
</script>
