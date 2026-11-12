{{-- Sugerencia de nombre de contrato: "Primer budget - Vendor - Subproyecto". Parámetro: $formSelector --}}
<script>
    (function () {
        const form = document.querySelector(@json($formSelector));
        if (!form || form.dataset.nameSuggestion) return;
        form.dataset.nameSuggestion = '1';

        const nameInput = form.querySelector('input[name="name"]');
        if (!nameInput) return;

        const hint = document.createElement('p');
        hint.className = 'mt-1 text-xs text-gray-500 dark:text-neutral-400';
        hint.hidden = true;

        const label = document.createElement('span');
        label.textContent = @json(__('Suggested name')) + ': ';

        const text = document.createElement('button');
        text.type = 'button';
        text.className = 'font-medium text-blue-600 hover:underline dark:text-blue-400';
        text.title = @json(__('Click to use')) + ' (' + @json(__('Budget Code')) + ' - ' + @json(__('Vendor')) + ' - ' + @json(__('Subproject')) + ')';

        hint.append(label, text);
        (nameInput.closest('[data-flux-field]') || nameInput.parentElement).appendChild(hint);

        const selectedText = (select) => {
            const option = select && select.selectedOptions && select.selectedOptions[0];
            return option && option.value ? option.textContent.trim() : '';
        };

        const buildSuggestion = () => {
            const budget = selectedText(form.querySelector('select.budget-account'));
            const vendor = selectedText(form.querySelector('select[name="contractor_id"]')).split(' - ')[0].trim();
            const subproject = selectedText(form.querySelector('select[name="subproject"]'));

            return [budget, vendor, subproject].filter(Boolean).join(' - ');
        };

        const refresh = () => {
            const suggestion = buildSuggestion();
            hint.hidden = !suggestion;
            if (text.textContent !== suggestion) text.textContent = suggestion;
            nameInput.placeholder = suggestion;
        };

        text.addEventListener('click', () => {
            nameInput.value = text.textContent;
            nameInput.dispatchEvent(new Event('input', { bubbles: true }));
        });

        form.addEventListener('change', refresh);
        form.addEventListener('input', refresh);
        // Los selects se rellenan por código (modal de edición, subproyectos), por eso también se revisa periódicamente.
        setInterval(refresh, 500);
        refresh();
    })();
</script>
