$(function () {
    let page = 1;
    let currentSearch = '';
    let currentType = '';
    let isLoading = false;

    const PLACEHOLDER_IMAGE =
        'https://placehold.co/350x500/6c757d/ffffff?text=Image+Not+Available';

    function lazyLoadImages() {
        const lazyImages = document.querySelectorAll('img.lazy:not(.loaded)');

        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver(
                (entries, observer) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            const src = img.getAttribute('data-src');

                            if (src) {
                                img.src = src;
                                img.classList.add('loaded');
                                img.classList.remove('lazy');
                                observer.unobserve(img);
                            }
                        }
                    });
                },
                {
                    rootMargin: '50px',
                },
            );

            lazyImages.forEach((img) => imageObserver.observe(img));
        } else {
            lazyImages.forEach((img) => {
                const src = img.getAttribute('data-src');
                if (src) {
                    img.src = src;
                    img.classList.add('loaded');
                    img.classList.remove('lazy');
                }
            });
        }
    }

    function showSkeleton() {
        $('#movie-list').html('');

        let skeletonTemplate = document.getElementById('tmpl-skeleton');

        for (let i = 0; i < 8; i++) {
            let clone = document.importNode(skeletonTemplate.content, true);
            $('#movie-list').append(clone);
        }
    }

    function hideAllMessages() {
        $('#no-result').hide();
    }

    function showNoResult() {
        $('#no-result').show();
        $('#movie-list').html('');
    }

    function handleImageError(img) {
        $(img).off('error');
        $(img).attr('src', PLACEHOLDER_IMAGE);
    }

    function searchMovies(reset = false) {
        if (!currentSearch || isLoading) return;

        isLoading = true;
        hideAllMessages();

        if (page === 1) {
            showSkeleton();
        }

        $.ajax({
            url: '/movies',
            type: 'GET',
            data: {
                s: currentSearch,
                page: page,
                type: currentType,
            },
            dataType: 'json',
            success: function (data) {
                if (reset || page === 1) {
                    $('#movie-list').html('');
                }

                if (data && data.Response === 'True') {
                    let movieTemplate =
                        document.getElementById('tmpl-movie-card');

                    $.each(data.Search, function (index, movie) {
                        let clone = document.importNode(
                            movieTemplate.content,
                            true,
                        );
                        let $movieCard = $(clone);

                        let poster =
                            movie.Poster !== 'N/A'
                                ? movie.Poster
                                : PLACEHOLDER_IMAGE;

                        $movieCard
                            .find('.movie-poster')
                            .attr('data-src', poster);
                        $movieCard
                            .find('.movie-poster')
                            .attr('alt', movie.Title);
                        $movieCard.find('.movie-title').text(movie.Title);
                        $movieCard.find('.movie-year').text(movie.Year);
                        $movieCard
                            .find('.movie-link')
                            .attr('href', '/movie/' + movie.imdbID);

                        $movieCard
                            .find('.movie-poster')
                            .on('error', function () {
                                handleImageError(this);
                            });

                        $('#movie-list').append($movieCard);
                    });

                    setTimeout(() => {
                        lazyLoadImages();
                    }, 100);

                    hideAllMessages();
                } else {
                    if (page === 1) {
                        showNoResult();
                    }
                }

                isLoading = false;
            },
            error: function (err) {
                console.log('AJAX ERROR:', err);
                isLoading = false;

                if (page === 1) {
                    showNoResult();
                }
            },
        });
    }

    let typingTimer;
    let doneTypingTimer = 300;

    $('#search-input').on('keyup', function () {
        clearTimeout(typingTimer);

        currentSearch = $(this).val().trim();
        page = 1;

        if (currentSearch.length === 0) {
            $('#movie-list').html('');
            hideAllMessages();
            return;
        }

        if (currentSearch.length < 3) {
            $('#movie-list').html('');
            hideAllMessages();
            return;
        }

        typingTimer = setTimeout(function () {
            searchMovies(true);
        }, doneTypingTimer);
    });

    $('#type-filter').on('change', function () {
        currentType = $(this).val();
        page = 1;

        if (currentSearch.length >= 3) {
            searchMovies(true);
        }
    });

    $(window).on('scroll', function () {
        if (
            $(window).scrollTop() + $(window).height() >=
            $(document).height() - 100
        ) {
            if (!isLoading && currentSearch.length >= 3) {
                page++;
                searchMovies();
            }
        }
    });
});
