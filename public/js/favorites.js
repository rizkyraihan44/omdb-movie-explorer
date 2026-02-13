$(function () {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
        },
    });

    $('.remove-favorite-form').on('submit', function (e) {
        e.preventDefault();

        const $form = $(this);
        const imdbId = $form.data('imdb-id');
        const title = $form.data('title');
        const $card = $form.closest('[data-favorite-id="' + imdbId + '"]');
        const $button = $form.find('button[type="submit"]');

        if (!confirm('Remove "' + title + '" from favorites?')) {
            return false;
        }

        $button
            .prop('disabled', true)
            .html(
                '<span class="spinner-border spinner-border-sm"></span> Removing...',
            );

        const csrfToken = $form.find('input[name="_token"]').val();

        $.ajax({
            url: '/favorite/remove',
            type: 'POST',
            data: {
                _token: csrfToken,
                imdb_id: imdbId,
            },
            dataType: 'json',
            success: function (response) {
                console.log('Success:', response);

                $card.fadeOut(300, function () {
                    $(this).remove();

                    if (
                        $('#favorites-list').children(':visible').length === 0
                    ) {
                        $('#favorites-list').html(`
                            <div class="col-12">
                                <div class="alert alert-info text-center">
                                    <i class="bi bi-heart" style="font-size: 3rem;"></i>
                                    <h4 class="mt-3">No favorites yet</h4>
                                    <p>Start adding movies to your favorites!</p>
                                </div>
                            </div>
                        `);
                    }
                });
            },
            error: function (xhr, status, error) {
                $button
                    .prop('disabled', false)
                    .html('<i class="bi bi-trash"></i> Remove');

                if (xhr.status === 419) {
                    alert('Session expired. Page will reload...');
                    location.reload();
                } else {
                    alert(
                        'Failed to remove from favorites. Please try again.\n\nError: ' +
                            xhr.status,
                    );
                }
            },
        });

        return false;
    });
});
