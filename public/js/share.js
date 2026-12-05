/* Share buttons: native share sheet where supported, and copy-link. */
(function () {
    'use strict';

    document.querySelectorAll('.share-buttons').forEach(function (box) {
        var url = box.getAttribute('data-share-url');
        var text = box.getAttribute('data-share-text');

        var nativeBtn = box.querySelector('[data-share-native]');
        if (nativeBtn && navigator.share) {
            nativeBtn.hidden = false;
            nativeBtn.addEventListener('click', function () {
                navigator.share({ title: text, url: url }).catch(function () {});
            });
        }

        var copyBtn = box.querySelector('[data-share-copy]');
        if (copyBtn && navigator.clipboard) {
            copyBtn.addEventListener('click', function () {
                navigator.clipboard.writeText(url).then(function () {
                    var icon = copyBtn.querySelector('i');
                    icon.className = 'fas fa-check';
                    copyBtn.classList.add('is-done');
                    setTimeout(function () {
                        icon.className = 'fas fa-link';
                        copyBtn.classList.remove('is-done');
                    }, 1600);
                });
            });
        }
    });
})();
