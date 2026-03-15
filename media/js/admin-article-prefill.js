(() => {
    'use strict';

    const options = Joomla.getOptions('plg_content_autotitle', {});

    if (!options.ajaxUrl) {
        return;
    }

    const titleField = document.getElementById('jform_title');

    if (!titleField || titleField.value.trim() !== '') {
        return;
    }

    Joomla.request({
        url: options.ajaxUrl,
        method: 'GET',
        onSuccess: (response) => {
            try {
                const payload = JSON.parse(response);
                const data    = payload && typeof payload === 'object' && 'data' in payload
                    ? payload.data
                    : payload;
                const title   = data && typeof data.title === 'string' ? data.title : '';

                if (!title || titleField.value.trim() !== '') {
                    return;
                }

                titleField.value = title;
                titleField.dispatchEvent(new Event('input', { bubbles: true }));
                titleField.dispatchEvent(new Event('change', { bubbles: true }));
            } catch (e) {
                // Malformed response — ignore silently.
            }
        },
        onError: () => {
            // Ignore request errors to avoid interrupting article editing.
        },
    });
})();
