(() => {
    'use strict';

    const button = document.querySelector('[data-api-check]');
    if (!button) return;

    const status = document.querySelector('[data-api-status]');
    const detail = document.querySelector('[data-api-detail]');
    const indicator = document.querySelector('[data-api-indicator]');

    async function checkApi() {
        button.disabled = true;
        button.textContent = 'Проверка…';
        status.textContent = 'Выполняется запрос';
        detail.textContent = 'GET /api/v1/health';
        indicator.classList.remove('is-ok', 'is-error');

        try {
            const response = await fetch('/api/v1/health', {
                method: 'GET',
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
                cache: 'no-store'
            });

            const payload = await response.json();

            if (!response.ok || payload.ok !== true) {
                throw new Error(`HTTP ${response.status}`);
            }

            status.textContent = 'API отвечает';
            detail.textContent = `HTTP ${response.status} · ${payload.data?.service || 'School Drive'}`;
            indicator.classList.add('is-ok');
        } catch (error) {
            status.textContent = 'API недоступен';
            detail.textContent = error instanceof Error ? error.message : 'Не удалось выполнить запрос';
            indicator.classList.add('is-error');
        } finally {
            button.disabled = false;
            button.textContent = 'Проверить снова';
        }
    }

    button.addEventListener('click', checkApi);
})();
