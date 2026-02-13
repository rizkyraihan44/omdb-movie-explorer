$(function () {
    const detailImage = document.querySelector('.lazy-detail');

    if (detailImage) {
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        const src = img.getAttribute('data-src');
                        if (src) {
                            img.src = src;
                            img.classList.add('loaded');
                            observer.unobserve(img);
                        }
                    }
                });
            });

            observer.observe(detailImage);
        } else {
            const src = detailImage.getAttribute('data-src');
            if (src) {
                detailImage.src = src;
            }
        }
    }

    $('#add-favorite-form').on('submit', function (e) {
        e.preventDefault();

        const $form = $(this);
        const $button = $('#add-favorite-btn');

        const loadingText = $button.data('loading-text') || 'Adding...';
        const successText =
            $button.data('success-text') || 'Already in favorites';
        const errorText = $button.data('error-text') || 'Failed to add';
        const sessionExpiredText =
            $button.data('session-expired-text') ||
            'Session expired. Page will reload...';
        const originalText = $button.html();

        $button
            .prop('disabled', true)
            .html(
                `<span class="spinner-border spinner-border-sm"></span> ${loadingText}`,
            );

        $.ajax({
            url: $form.attr('action'),
            type: 'POST',
            data: $form.serialize(),
            dataType: 'json',
            success: function (response) {
                $button.replaceWith(`
                    <button class="btn btn-secondary fs-4" disabled>
                        <i class="bi bi-check-circle"></i> ${successText}
                    </button>
                `);

                if (typeof response.message !== 'undefined') {
                    console.log(response.message);
                }
            },
            error: function (xhr) {
                $button.prop('disabled', false).html(originalText);

                if (xhr.status === 419) {
                    alert(sessionExpiredText);
                    location.reload();
                } else {
                    alert(errorText);
                }
            },
        });
    });
});
