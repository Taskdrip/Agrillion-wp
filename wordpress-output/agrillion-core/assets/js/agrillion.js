/* Agrillion Core Plugin JS */
(function ($) {
    'use strict';

    /* ── RFQ FORM ──────────────────────────────────────────── */
    $(document).on('submit', '#agrillion-rfq-form', function (e) {
        e.preventDefault();
        var $form = $(this);
        var $btn  = $form.find('[type=submit]');
        var $res  = $('#agrillion-rfq-result');

        $btn.prop('disabled', true).text('Submitting…');
        $res.hide().removeClass('alert-success alert-error');

        $.post(agrillionCore.ajaxUrl, {
            action: 'agrillion_submit_rfq',
            nonce:  agrillionCore.nonce,
            ...$form.serializeArray().reduce(function(o,v){ o[v.name]=v.value; return o; }, {})
        })
        .done(function (res) {
            if (res.success) {
                $res.addClass('alert-success').html('✓ ' + res.data.message).show();
                $form[0].reset();
            } else {
                $res.addClass('alert-error').html('✗ ' + res.data).show();
            }
        })
        .fail(function () { $res.addClass('alert-error').html('Network error. Please try again.').show(); })
        .always(function () { $btn.prop('disabled', false).text('Submit Request for Quotation'); });
    });

    /* ── PROCUREMENT FORM ──────────────────────────────────── */
    $(document).on('submit', '#agrillion-procurement-form', function (e) {
        e.preventDefault();
        var $form = $(this);
        var $btn  = $form.find('[type=submit]');
        var $res  = $('#agrillion-procurement-result');

        $btn.prop('disabled', true).text('Submitting…');
        $res.hide().removeClass('alert-success alert-error');

        $.post(agrillionCore.ajaxUrl, {
            action: 'agrillion_submit_procurement',
            nonce:  agrillionCore.nonce,
            ...$form.serializeArray().reduce(function(o,v){ o[v.name]=v.value; return o; }, {})
        })
        .done(function (res) {
            if (res.success) {
                $res.addClass('alert-success').html('✓ ' + res.data.message).show();
                $form[0].reset();
            } else {
                $res.addClass('alert-error').html('✗ ' + res.data).show();
            }
        })
        .fail(function () { $res.addClass('alert-error').html('Network error. Please try again.').show(); })
        .always(function () { $btn.prop('disabled', false).text('Submit Procurement Request'); });
    });

    /* ── CONTACT FORM ──────────────────────────────────────── */
    $(document).on('submit', '#agrillion-contact-form', function (e) {
        e.preventDefault();
        var $form = $(this);
        var $btn  = $form.find('[type=submit]');
        var $res  = $('#agrillion-contact-result');

        $btn.prop('disabled', true).text('Sending…');
        $res.hide().removeClass('alert-success alert-error');

        $.post(agrillionCore.ajaxUrl, {
            action: 'agrillion_submit_contact',
            nonce:  agrillionCore.nonce,
            ...$form.serializeArray().reduce(function(o,v){ o[v.name]=v.value; return o; }, {})
        })
        .done(function (res) {
            if (res.success) {
                $res.addClass('alert-success').html('✓ ' + res.data.message).show();
                $form[0].reset();
            } else {
                $res.addClass('alert-error').html('✗ ' + res.data).show();
            }
        })
        .fail(function () { $res.addClass('alert-error').html('Network error. Please try again.').show(); })
        .always(function () { $btn.prop('disabled', false).text('Send Message'); });
    });

    /* ── ADD PRODUCT FORM ──────────────────────────────────── */
    $(document).on('submit', '#agrillion-add-product-form', function (e) {
        e.preventDefault();
        var $form = $(this);
        var $btn  = $form.find('[type=submit]');
        var $res  = $('#agrillion-product-result');

        $btn.prop('disabled', true).text('Submitting…');
        $res.hide().removeClass('alert-success alert-error');

        $.post(agrillionCore.ajaxUrl, {
            action: 'agrillion_add_product',
            nonce:  agrillionCore.nonce,
            ...$form.serializeArray().reduce(function(o,v){ o[v.name]=v.value; return o; }, {})
        })
        .done(function (res) {
            if (res.success) {
                $res.addClass('alert-success').html('✓ ' + res.data.message).show();
                $form[0].reset();
            } else {
                $res.addClass('alert-error').html('✗ ' + res.data).show();
            }
        })
        .fail(function () { $res.addClass('alert-error').html('Network error. Please try again.').show(); })
        .always(function () { $btn.prop('disabled', false).text('Submit for Review'); });
    });

    /* ── DELETE PRODUCT ────────────────────────────────────── */
    $(document).on('click', '.agrillion-delete-product', function () {
        if (!confirm('Are you sure you want to delete this product?')) return;
        var $btn = $(this);
        var id   = $btn.data('id');
        $btn.prop('disabled', true).text('Deleting…');

        $.post(agrillionCore.ajaxUrl, {
            action:     'agrillion_delete_product',
            nonce:      agrillionCore.nonce,
            product_id: id
        })
        .done(function (res) {
            if (res.success) {
                $btn.closest('tr, .product-card').fadeOut(300, function () { $(this).remove(); });
            } else {
                alert('Error: ' + res.data);
                $btn.prop('disabled', false).text('Delete');
            }
        });
    });

    /* ── MARKETPLACE FILTERS ───────────────────────────────── */
    $(document).on('click', '.agrillion-filter-btn', function () {
        var $btn      = $(this);
        var category  = $btn.data('category');

        $('.agrillion-filter-btn').removeClass('active').css({ background: 'transparent', color: 'var(--color-text)' });
        $btn.addClass('active');

        $('#agrillion-products-grid .agrillion-product-card').each(function () {
            var cardCat = $(this).find('.badge').text().trim();
            if (!category || cardCat === category) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });

        var visible = $('#agrillion-products-grid .agrillion-product-card:visible').length;
        $('#agrillion-no-results').toggle(visible === 0);
    });

    /* ── SEARCH ────────────────────────────────────────────── */
    $(document).on('input', '#agrillion-search', function () {
        var q = $(this).val().toLowerCase().trim();
        var visible = 0;

        $('#agrillion-products-grid .agrillion-product-card').each(function () {
            var text = $(this).text().toLowerCase();
            if (!q || text.indexOf(q) !== -1) {
                $(this).show();
                visible++;
            } else {
                $(this).hide();
            }
        });

        $('#agrillion-no-results').toggle(visible === 0);
    });

    /* ── SMOOTH SCROLL DASHBOARD NAV ───────────────────────── */
    $(document).on('click', '.sidebar-nav a[href^="#"]', function (e) {
        var target = $($(this).attr('href'));
        if (target.length) {
            e.preventDefault();
            $('html,body').animate({ scrollTop: target.offset().top - 80 }, 400);
            $('.sidebar-nav a').removeClass('active');
            $(this).addClass('active');
        }
    });

})(jQuery);
