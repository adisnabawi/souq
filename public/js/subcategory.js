/*
 * Fills a subcategory <select> with the subcategories of the chosen category.
 *
 * Usage:
 *   <select data-subcategory-url="/post-ad/subcategory" data-subcategory-target="subcategory">...</select>
 *   <div data-subcategory-wrapper>
 *     <select id="subcategory" name="subcategory" data-selected="3" data-placeholder="Select subcategories"></select>
 *   </div>
 *
 * Options are created with `new Option()`, which only ever sets text, so
 * subcategory names cannot inject markup.
 */
(function () {
    'use strict';

    var tokenMeta = document.querySelector('meta[name="csrf-token"]');
    var token = tokenMeta ? tokenMeta.getAttribute('content') : '';

    document.querySelectorAll('select[data-subcategory-url]').forEach(function (category) {
        var sub = document.getElementById(category.dataset.subcategoryTarget);
        if (!sub) {
            return;
        }

        var wrapper = sub.closest('[data-subcategory-wrapper]') || sub.parentElement;
        var placeholder = sub.dataset.placeholder;
        var selected = sub.dataset.selected || '';

        function reset() {
            sub.innerHTML = '';
            if (placeholder !== undefined) {
                sub.add(new Option(placeholder, ''));
            }
        }

        function load() {
            reset();

            if (!category.value) {
                wrapper.hidden = true;
                return;
            }

            fetch(category.dataset.subcategoryUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ id: category.value })
            })
                .then(function (response) {
                    return response.ok ? response.json() : [];
                })
                .then(function (subs) {
                    reset();
                    subs.forEach(function (item) {
                        var isSelected = String(item.sub_id) === String(selected);
                        sub.add(new Option(item.sub_name, item.sub_id, isSelected, isSelected));
                    });
                    wrapper.hidden = subs.length === 0 && placeholder === undefined;
                })
                .catch(function () {
                    wrapper.hidden = placeholder === undefined;
                });
        }

        category.addEventListener('change', function () {
            selected = '';
            load();
        });

        load();
    });
})();
