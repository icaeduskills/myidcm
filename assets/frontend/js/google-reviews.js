$(function () {
    var $section = $('#loadMoreSection');
    var $loadMoreBtn = $('#loadMoreBtn');
    var $spinner = $('#loadMoreSpinner');
    var $btnText = $('#loadMoreBtnText');
    var $container = $('#reviewsContainer');
    var $filterLoader = $('#reviewsFilterLoader');
    var $displayedCount = $('#displayedCount');
    var $totalCount = $('#totalFilteredCount');
    var $noMatch = $('#noMatchMessage');

    var state = {
        url: $section.data('url') || '/index/google-reviews',
        centerId: $section.data('center-id') || '',
        courseId: $section.data('course-id') || '',
        limit: parseInt($section.data('limit'), 10) || 27,
        offset: parseInt($section.data('offset'), 10) || 0,
        filter: 'all',
        rating: $section.data('rating') || '',
        keyword: '',
        loading: false
    };

    function setLoading(isLoading, isAppend) {
        state.loading = isLoading;
        $loadMoreBtn.prop('disabled', isLoading);
        $('#centerFilterSelect, #courseFilterSelect, #ratingFilterSelect, #resetFiltersBtn').prop('disabled', isLoading);
        $('.g-chip').toggleClass('is-disabled', isLoading);

        if (isLoading) {
            if (isAppend) {
                $spinner.removeClass('d-none');
                $btnText.html('Loading...');
            } else {
                $noMatch.addClass('d-none');
                $filterLoader.removeClass('d-none');
                $container.addClass('is-loading');
            }
        } else {
            $spinner.addClass('d-none');
            $btnText.html('<i class="fas fa-sync-alt me-2"></i> Load More Reviews');
            $filterLoader.addClass('d-none');
            $container.removeClass('is-loading');
        }
    }

    function fetchReviews(append) {
        if (state.loading) {
            return;
        }

        if (!append) {
            state.offset = 0;
        }

        setLoading(true, append);

        $.ajax({
            url: state.url,
            type: 'POST',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                center_id: state.centerId,
                course_id: state.courseId,
                limit: state.limit,
                offset: state.offset,
                filter: state.filter,
                rating: state.rating,
                keyword: state.keyword
            },
            success: function (res) {
                if (res && res.status === 'success') {
                    if (append) {
                        $container.append(res.html);
                    } else {
                        $container.html(res.html);
                    }

                    var currentCards = $container.find('.g-review-card').length;
                    state.offset = typeof res.next_offset !== 'undefined' ? parseInt(res.next_offset, 10) : currentCards;

                    $displayedCount.text(currentCards);
                    $totalCount.text(res.total || currentCards);

                    if (currentCards === 0) {
                        $noMatch.removeClass('d-none');
                    } else {
                        $noMatch.addClass('d-none');
                    }

                    if (res.has_more) {
                        $loadMoreBtn.removeClass('d-none');
                    } else {
                        $loadMoreBtn.addClass('d-none');
                    }
                }
            },
            error: function (xhr) {
                console.error('Failed to load Google reviews:', xhr.responseText || xhr.statusText);
            },
            complete: function () {
                setLoading(false, append);
            }
        });
    }

    window.loadMoreReviews = function () {
        fetchReviews(true);
    };

    window.resetAllFilters = function () {
        state.filter = 'all';
        state.rating = '';
        state.keyword = '';
        state.centerId = '';
        state.courseId = '';

        $('.g-chip').removeClass('active');
        $('.g-chip[data-filter="all"]').addClass('active');
        $('#centerFilterSelect').val('');
        $('#courseFilterSelect').val('');
        $('#ratingFilterSelect').val('');

        fetchReviews(false);
    };

    $('.g-chip').on('click', function () {
        var $chip = $(this);
        if ($chip.attr('id') === 'resetFiltersBtn') {
            return;
        }
        var clickedFilter = $chip.data('filter') || 'all';

        $('.g-chip').removeClass('active');
        $chip.addClass('active');

        state.filter = clickedFilter;
        state.keyword = $chip.data('keyword') || '';

        if (clickedFilter === '5star') {
            state.rating = '5';
            $('#ratingFilterSelect').val('5');
        } else if (clickedFilter === 'rating') {
            state.rating = String($chip.data('rating-val') || '');
            $('#ratingFilterSelect').val(state.rating);
        } else if (clickedFilter === 'all') {
            state.rating = '';
            $('#ratingFilterSelect').val('');
        }

        fetchReviews(false);
    });

    $('#centerFilterSelect').on('change', function () {
        state.centerId = $(this).val() || '';
        fetchReviews(false);
    });

    $('#courseFilterSelect').on('change', function () {
        state.courseId = $(this).val() || '';
        fetchReviews(false);
    });

    $('#ratingFilterSelect').on('change', function () {
        state.rating = $(this).val() || '';
        if (state.filter === '5star' || state.filter === 'rating') {
            state.filter = 'all';
            $('.g-chip').removeClass('active');
            $('.g-chip[data-filter="all"]').addClass('active');
        }
        fetchReviews(false);
    });

    $('.g-hist-row').on('click', function () {
        var star = $(this).data('rating');
        if (star) {
            $('#ratingFilterSelect').val(String(star)).trigger('change');
        }
    });
});

function toggleReadMore(btn) {
    var $btn = $(btn);
    var $body = $btn.closest('.g-review-body');
    var $preview = $body.find('.g-text-preview');
    var $full = $body.find('.g-text-full');

    if ($full.hasClass('d-none')) {
        $preview.addClass('d-none');
        $full.removeClass('d-none');
        $btn.text('Less');
    } else {
        $full.addClass('d-none');
        $preview.removeClass('d-none');
        $btn.text('More');
    }
}

function toggleHelpful(btn) {
    var $btn = $(btn);
    var $count = $btn.find('.g-helpful-count');
    var current = parseInt($count.text(), 10) || 0;

    if ($btn.hasClass('active')) {
        $btn.removeClass('active');
        $count.text(Math.max(0, current - 1));
    } else {
        $btn.addClass('active');
        $count.text(current + 1);
    }
}

function openLightbox(src) {
    if (!src) return;
    $('#lightboxImg').attr('src', src);
    $('#photoLightbox').addClass('active');
}

function closeLightbox(event) {
    if (event.target && event.target.id === 'photoLightbox') {
        closeLightboxDirect();
    }
}

function closeLightboxDirect() {
    $('#photoLightbox').removeClass('active');
    $('#lightboxImg').attr('src', '');
}
