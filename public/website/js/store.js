/**
 * Storefront interactions (jQuery).
 *
 * Config comes from window.SF, rendered by resources/views/website/layout.blade.php.
 * Cart / wishlist / search use the existing endpoints, so the server side is unchanged.
 */
(function ($) {
    'use strict';

    var SF = window.SF || {};
    var rtl = document.documentElement.dir === 'rtl';

    function url(name, params) {
        var u = (SF.urls && SF.urls[name]) || '';

        $.each(params || {}, function (key, value) {
            u = u.replace('__' + key + '__', encodeURIComponent(value));
        });

        return u;
    }

    function t(key) {
        return (SF.i18n && SF.i18n[key]) || key;
    }

    function escapeHtml(value) {
        return $('<div>').text(value == null ? '' : String(value)).html();
    }

    function api(method, target, data, dataType) {
        return $.ajax({
            url: target,
            method: method,
            data: data ? JSON.stringify(data) : undefined,
            contentType: data ? 'application/json' : undefined,
            dataType: dataType || 'json',
            headers: { 'X-CSRF-TOKEN': SF.csrf, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
        });
    }

    function errorMessage(xhr) {
        var json = xhr && xhr.responseJSON;

        if (json && json.message) {
            return json.message;
        }

        if (json && json.errors) {
            return Object.values(json.errors)[0][0];
        }

        return t('error');
    }

    /* ------------------------------------------------------------ toasts */

    var Toast = {
        show: function (message, type) {
            var $box = $('.sf-toasts');
            var icon = type === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check';
            var $toast = $('<div class="sf-toast" role="status"></div>')
                .addClass(type ? 'sf-toast--' + type : '')
                .html('<i class="fa-solid ' + icon + '"></i><span></span>');

            $toast.find('span').text(message);
            $box.append($toast);

            setTimeout(function () {
                $toast.fadeOut(200, function () { $toast.remove(); });
            }, 3200);
        },
    };

    window.sfToast = Toast;

    /* ------------------------------------------------------------ drawers */

    var Drawer = {
        open: function (name) {
            Drawer.closeAll();
            $('#sf-drawer-' + name).addClass('is-open').attr('aria-hidden', 'false');
            $('.sf-overlay').addClass('is-open');
            $('body').addClass('sf-lock');

            if (name === 'cart') {
                Cart.render();
            }
        },

        closeAll: function () {
            $('.sf-drawer').removeClass('is-open').attr('aria-hidden', 'true');
            $('.sf-overlay').removeClass('is-open');
            $('body').removeClass('sf-lock');
        },
    };

    window.sfDrawer = Drawer;

    $(document)
        .on('click', '[data-sf-open]', function (e) {
            e.preventDefault();
            Drawer.open($(this).data('sf-open'));
        })
        .on('click', '[data-sf-close], .sf-overlay', function (e) {
            e.preventDefault();
            Drawer.closeAll();
        })
        .on('keydown', function (e) {
            if (e.key === 'Escape') {
                Drawer.closeAll();
                $('.sf-search__panel').prop('hidden', true);
            }
        });

    /* ------------------------------------------------------------ cart */

    var Cart = {
        data: SF.cart || { items: {}, quantity: 0 },

        items: function () {
            return $.map(Cart.data.items || {}, function (item) { return item; });
        },

        set: function (cart) {
            if (cart && cart.items !== undefined) {
                Cart.data = cart;
                Cart.updateCount();
                Cart.render();
                CartPage.render();
                $(document).trigger('sf:cart-updated', [cart]);
            }
        },

        updateCount: function () {
            var count = Cart.data.quantity || 0;

            $('[data-cart-count]').text(count).toggle(count > 0);
            $('[data-cart-count-inline]').text(count);
        },

        add: function (productId, qty, options, $button) {
            $button && $button.addClass('is-loading');

            return api('POST', url('cartAdd'), { product_id: productId, qty: qty || 1, options: options || {} })
                .done(function (cart) {
                    Cart.set(cart);
                    Drawer.open('cart');
                })
                .fail(function (xhr) {
                    Toast.show(errorMessage(xhr), 'error');
                })
                .always(function () {
                    $button && $button.removeClass('is-loading');
                });
        },

        update: function (id, qty) {
            var request = qty < 1
                ? api('DELETE', url('cartRemove', { id: id }))
                : api('PUT', url('cartUpdate', { id: id }), { qty: qty });

            $('[data-cart-item="' + id + '"]').addClass('is-busy');

            return request
                .done(Cart.set)
                .fail(function (xhr) { Toast.show(errorMessage(xhr), 'error'); })
                .always(function () { $('[data-cart-item="' + id + '"]').removeClass('is-busy'); });
        },

        money: function (value) {
            if (!value) {
                return '';
            }

            return (value.inCurrentCurrency && value.inCurrentCurrency.formatted) || value.formatted || '';
        },

        render: function () {
            var $list = $('#sf-cart-items');
            var items = Cart.items();

            if (!$list.length) {
                return;
            }

            $('#sf-drawer-cart').toggleClass('is-empty', items.length === 0);
            $('#sf-cart-subtotal').text(Cart.money(Cart.data.subTotal));

            $list.html($.map(items, function (item) {
                var product = item.product || {};
                var image = (product.base_image && product.base_image.path) || SF.placeholder;
                var options = $.map(item.options || {}, function (option) {
                    var values = $.map(option.values || [], function (v) { return v.label; }).join('، ');

                    return escapeHtml(option.name) + ': ' + escapeHtml(values);
                }).join(' · ');

                return '<div class="sf-cart-item" data-cart-item="' + escapeHtml(item.id) + '">' +
                    '<a href="' + url('product', { slug: product.slug }) + '"><img class="sf-cart-item__img" src="' + escapeHtml(image) + '" alt="" loading="lazy"></a>' +
                    '<div>' +
                    '<a href="' + url('product', { slug: product.slug }) + '" class="sf-cart-item__name">' + escapeHtml(product.name) + '</a>' +
                    (options ? '<div class="sf-cart-item__opts">' + options + '</div>' : '') +
                    '<div class="sf-cart-item__row">' +
                    '<div class="sf-qty">' +
                    '<button type="button" data-cart-step="-1" aria-label="-"><i class="fa-solid fa-minus"></i></button>' +
                    '<input type="number" min="1" value="' + escapeHtml(item.qty) + '" data-cart-qty aria-label="qty">' +
                    '<button type="button" data-cart-step="1" aria-label="+"><i class="fa-solid fa-plus"></i></button>' +
                    '</div>' +
                    '<span class="sf-cart-item__price">' + escapeHtml(Cart.money(item.total)) + '</span>' +
                    '</div>' +
                    '<button type="button" class="sf-cart-item__remove" data-cart-remove><i class="fa-regular fa-trash-can"></i> ' + escapeHtml(t('remove')) + '</button>' +
                    '</div>' +
                    '</div>';
            }).join(''));
        },
    };

    window.sfCart = Cart;

    /* ------------------------------------------------------------ cart page */

    var CartPage = {
        render: function () {
            var $page = $('#sf-cart-page');
            var cfg = SF.cartPage;

            if (!$page.length || !cfg) {
                return;
            }

            var data = Cart.data;
            var items = Cart.items();
            var i18n = cfg.i18n;

            $page.toggleClass('is-empty', items.length === 0);

            $page.find('[data-cart-page-items]').html($.map(items, function (item) {
                var product = item.product || {};
                var image = (product.base_image && product.base_image.path) || SF.placeholder;
                var link = url('product', { slug: product.slug });
                var options = $.map(item.options || {}, function (option) {
                    return escapeHtml(option.name) + ': ' + escapeHtml($.map(option.values || [], function (v) { return v.label; }).join('، '));
                }).join(' · ');

                return '<div class="sf-line" data-cart-item="' + escapeHtml(item.id) + '">' +
                    '<a href="' + link + '" class="sf-line__img"><img src="' + escapeHtml(image) + '" alt="" loading="lazy"></a>' +
                    '<div class="sf-line__info">' +
                    '<a href="' + link + '" class="sf-line__name">' + escapeHtml(product.name) + '</a>' +
                    (options ? '<div class="sf-line__opts">' + options + '</div>' : '') +
                    '<div class="sf-line__unit">' + escapeHtml(i18n.unit) + ': ' + escapeHtml(Cart.money(item.unitPrice)) + '</div>' +
                    '</div>' +
                    '<div class="sf-qty">' +
                    '<button type="button" data-cart-step="-1" aria-label="-"><i class="fa-solid fa-minus"></i></button>' +
                    '<input type="number" min="1" value="' + escapeHtml(item.qty) + '" data-cart-qty aria-label="qty">' +
                    '<button type="button" data-cart-step="1" aria-label="+"><i class="fa-solid fa-plus"></i></button>' +
                    '</div>' +
                    '<strong class="sf-line__total">' + escapeHtml(Cart.money(item.total)) + '</strong>' +
                    '<button type="button" class="sf-line__remove" data-cart-remove aria-label="' + escapeHtml(t('remove')) + '"><i class="fa-regular fa-trash-can"></i></button>' +
                    '</div>';
            }).join(''));

            // shipping methods
            var methods = $.map(data.availableShippingMethods || {}, function (m) { return m; });
            var selected = data.shippingCost && data.shippingCost.name;

            $page.find('[data-cart-shipping]').html(methods.length ? (
                '<div class="sf-summary__label">' + escapeHtml(i18n.shippingChoose) + '</div>' +
                $.map(methods, function (m) {
                    return '<label class="sf-radio-card">' +
                        '<input type="radio" name="shipping_method" value="' + escapeHtml(m.name) + '"' + (m.name === selected ? ' checked' : '') + ' data-shipping-method>' +
                        '<span>' + escapeHtml(m.label) + '</span><strong>' + escapeHtml(Cart.money(m.cost)) + '</strong></label>';
                }).join('')
            ) : '');

            // coupon
            var coupon = data.coupon && data.coupon.code ? data.coupon : null;
            var $coupon = $page.find('[data-coupon-form]');

            $coupon.find('input').val(coupon ? coupon.code : '').prop('readonly', !!coupon);
            $coupon.find('button').text(coupon ? i18n.remove : $coupon.find('button').data('apply-text') || $coupon.find('button').text())
                .toggleClass('sf-btn--dark', !coupon).toggleClass('sf-btn--ghost', !!coupon);
            $coupon.toggleClass('has-coupon', !!coupon);

            // summary rows
            var rows = [[i18n.subtotal, Cart.money(data.subTotal)]];

            if (coupon) {
                rows.push([i18n.discount + ' (' + coupon.code + ')', '-' + Cart.money(coupon.value), 'is-discount']);
            }

            if (selected) {
                rows.push([i18n.shipping, Cart.money(data.shippingCost.cost)]);
            }

            rows.push([i18n.total, Cart.money(data.total), 'is-total']);

            $page.find('[data-cart-summary]').html($.map(rows, function (row) {
                return '<div class="sf-summary__row ' + (row[2] || '') + '"><dt>' + escapeHtml(row[0]) + '</dt><dd>' + escapeHtml(row[1]) + '</dd></div>';
            }).join('') + (data.gettaxvalue ? '<div class="sf-summary__note">' + escapeHtml(i18n.vat) + ' (' + escapeHtml(Cart.money(data.gettaxvalue)) + ')</div>' : ''));
        },
    };

    function applyCoupon($box) {
        var $button = $box.find('button');
        var hasCoupon = $box.hasClass('has-coupon');
        var code = $.trim($box.find('input').val());

        if (!hasCoupon && !code) {
            return;
        }

        $button.data('apply-text', $button.data('apply-text') || $button.text()).addClass('is-loading');

        (hasCoupon
            ? api('DELETE', SF.cartPage.couponRemove)
            : api('POST', SF.cartPage.couponStore, { coupon: code }))
            .done(function (cart) {
                Cart.set(cart);

                if (!hasCoupon) {
                    Toast.show(SF.cartPage.i18n.applied, 'success');
                }
            })
            .fail(function (xhr) { Toast.show(errorMessage(xhr), 'error'); })
            .always(function () { $button.removeClass('is-loading'); });
    }

    $(document)
        .on('submit', 'form[data-coupon-form]', function (e) {
            e.preventDefault();
            applyCoupon($(this));
        })
        .on('click', '[data-coupon-submit]', function () {
            applyCoupon($(this).closest('[data-coupon-form]'));
        })
        .on('keydown', '[data-coupon-input]', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                applyCoupon($(this).closest('[data-coupon-form]'));
            }
        })
        .on('change', '[data-shipping-method]', function () {
            api('POST', SF.cartPage.shipping, { shipping_method: $(this).val() })
                .done(Cart.set)
                .fail(function (xhr) { Toast.show(errorMessage(xhr), 'error'); });
        });


    $(document)
        .on('click', '[data-add-to-cart]', function (e) {
            e.preventDefault();

            var $button = $(this);

            Cart.add($button.data('add-to-cart'), $button.data('qty') || 1, null, $button);
        })
        .on('click', '[data-cart-step]', function () {
            var $item = $(this).closest('[data-cart-item]');
            var qty = parseInt($item.find('[data-cart-qty]').val(), 10) + parseInt($(this).data('cart-step'), 10);

            Cart.update($item.data('cart-item'), qty);
        })
        .on('change', '[data-cart-qty]', function () {
            var $item = $(this).closest('[data-cart-item]');

            Cart.update($item.data('cart-item'), parseInt($(this).val(), 10) || 0);
        })
        .on('click', '[data-cart-remove]', function () {
            Cart.update($(this).closest('[data-cart-item]').data('cart-item'), 0);
        });

    /* ------------------------------------------------------------ wishlist */

    var Wishlist = {
        ids: $.map(SF.wishlist || [], Number),

        has: function (id) {
            return Wishlist.ids.indexOf(Number(id)) !== -1;
        },

        sync: function () {
            $('[data-wishlist]').each(function () {
                var active = Wishlist.has($(this).data('wishlist'));

                $(this).toggleClass('is-active', active).attr('aria-pressed', active)
                    .find('i').toggleClass('fa-solid', active).toggleClass('fa-regular', !active);
            });

            $('[data-wishlist-count]').text(Wishlist.ids.length).toggle(Wishlist.ids.length > 0);
        },

        toggle: function (id) {
            id = Number(id);

            if (!SF.loggedIn) {
                window.location.href = url('login');
                return;
            }

            if (Wishlist.has(id)) {
                Wishlist.ids = $.grep(Wishlist.ids, function (x) { return x !== id; });
                api('DELETE', url('wishlistRemove', { id: id }));
                Toast.show(t('removedFromWishlist'));
            } else {
                Wishlist.ids.push(id);
                api('POST', url('wishlistAdd'), { productId: id });
                Toast.show(t('addedToWishlist'), 'success');
            }

            Wishlist.sync();
        },
    };

    $(document).on('click', '[data-wishlist]', function (e) {
        e.preventDefault();
        Wishlist.toggle($(this).data('wishlist'));
    });

    /* ------------------------------------------------------------ search */

    function initSearch($root) {
        var $input = $root.find('input[name="query"]');
        var $panel = $root.find('.sf-search__panel');
        var timer = null;
        var active = -1;
        var results = null;

        function show() {
            $panel.prop('hidden', false);
        }

        function renderIdle() {
            $panel.find('[data-search-results]').prop('hidden', true);
            $panel.find('[data-search-idle]').prop('hidden', false);
        }

        function render(data) {
            results = data;
            active = -1;

            var $box = $panel.find('[data-search-results]').prop('hidden', false);
            $panel.find('[data-search-idle]').prop('hidden', true);

            if (!data.products.length && !data.categories.length) {
                $box.html('<div class="sf-search__empty">' + escapeHtml(t('searchEmpty')) + '</div>');
                return;
            }

            var html = '';

            if (data.categories.length) {
                html += '<div class="sf-search__label">' + escapeHtml(t('searchCategories')) + '</div><div class="sf-search__chips">' +
                    $.map(data.categories, function (c) {
                        return '<a class="sf-chip" href="' + escapeHtml(c.url) + '">' + escapeHtml(c.name) + '</a>';
                    }).join('') + '</div>';
            }

            if (data.products.length) {
                html += '<div class="sf-search__label">' + escapeHtml(t('searchProducts')) + '</div>' +
                    $.map(data.products, function (p, i) {
                        var image = (p.base_image && p.base_image.path) || SF.placeholder;

                        // product names come back highlighted with <em> by the server; keep only that tag
                        var name = escapeHtml(p.name).replace(/&lt;(\/?)em&gt;/g, '<$1mark>');

                        return '<a class="sf-search__item" data-index="' + i + '" href="' + escapeHtml(p.url) + '">' +
                            '<img src="' + escapeHtml(image) + '" alt="" loading="lazy">' +
                            '<div><div class="sf-search__item-name">' + name + '</div>' +
                            '<div class="sf-search__item-price">' + p.formatted_price + '</div></div></a>';
                    }).join('');
            }

            if (data.remaining > 0) {
                html += '<a class="sf-search__more" href="' + url('products') + '?query=' + encodeURIComponent($input.val()) + '">' +
                    escapeHtml(t('searchAll').replace(':count', data.remaining + data.products.length)) + '</a>';
            }

            $box.html(html);
        }

        $input
            .on('focus', function () {
                show();

                if ($input.val().trim().length < 2) {
                    renderIdle();
                }
            })
            .on('input', function () {
                var query = $input.val().trim();

                clearTimeout(timer);

                if (query.length < 2) {
                    renderIdle();
                    return;
                }

                timer = setTimeout(function () {
                    $root.addClass('is-loading');

                    api('GET', url('suggestions') + '?query=' + encodeURIComponent(query))
                        .done(function (data) { render(data); show(); })
                        .always(function () { $root.removeClass('is-loading'); });
                }, 250);
            })
            .on('keydown', function (e) {
                var $items = $panel.find('.sf-search__item');

                if (!$items.length || (e.key !== 'ArrowDown' && e.key !== 'ArrowUp')) {
                    return;
                }

                e.preventDefault();
                active = (active + (e.key === 'ArrowDown' ? 1 : -1) + $items.length) % $items.length;
                $items.removeClass('is-active').eq(active).addClass('is-active');
            });

        $root.find('form').on('submit', function (e) {
            var $current = $panel.find('.sf-search__item.is-active');

            if ($current.length) {
                e.preventDefault();
                window.location.href = $current.attr('href');
            }
        });

        $(document).on('click', function (e) {
            if (!$(e.target).closest($root).length) {
                $panel.prop('hidden', true);
            }
        });
    }

    /* ------------------------------------------------------------ tabs */

    $(document).on('click', '[data-sf-tab]', function () {
        var $tab = $(this);
        var $group = $tab.closest('[data-sf-tabs]');

        $group.find('[data-sf-tab]').removeClass('is-active').attr('aria-selected', 'false');
        $tab.addClass('is-active').attr('aria-selected', 'true');
        $group.find('[data-sf-pane]').prop('hidden', true)
            .filter('[data-sf-pane="' + $tab.data('sf-tab') + '"]').prop('hidden', false)
            .find('.sf-rail').each(function () { updateRail($(this)); });
    });

    /* ------------------------------------------------------------ listing filters */

    $(document)
        .on('change', '[data-sort-select]', function () {
            var $form = $('[data-filter-form]');

            $form.find('input[name="sort"]').val($(this).val());
            $form.trigger('submit');
        })
        .on('change', '[data-auto-submit]', function () {
            $(this).closest('form').trigger('submit');
        })
        .on('submit', '[data-filter-form]', function () {
            // drop empty fields so the URL stays clean
            $(this).find('input').filter(function () { return this.value === '' && this.type !== 'checkbox'; }).prop('disabled', true);
        });

    /* ------------------------------------------------------------ product page */

    function formOptions($form) {
        var options = {};

        $.each($form.serializeArray(), function (i, field) {
            var match = field.name.match(/^options\[(\d+)\](\[\])?$/);

            if (!match || field.value === '') {
                return;
            }

            if (match[2]) {
                (options[match[1]] = options[match[1]] || []).push(field.value);
            } else {
                options[match[1]] = field.value;
            }
        });

        return options;
    }

    function showErrors($form, errors) {
        $form.find('[data-error-for]').prop('hidden', true).text('');

        $.each(errors || {}, function (key, messages) {
            $form.find('[data-error-for="' + key + '"]').text(messages[0]).prop('hidden', false);
        });

        var $first = $form.find('[data-error-for]:not([hidden])').first();

        if ($first.length) {
            var $anchor = $first.closest('.sf-option, .sf-field');
            var top = ($anchor.length ? $anchor : $first.parent()).offset().top;

            $('html, body').animate({ scrollTop: top - 140 }, 250);
        }
    }

    function addProduct($form, $button) {
        var qty = parseInt($form.find('input[name="qty"]').val(), 10) || 1;

        $button && $button.addClass('is-loading');
        showErrors($form, {});

        return api('POST', url('cartAdd'), { product_id: $form.data('product-id'), qty: qty, options: formOptions($form) })
            .done(function (cart) { Cart.set(cart); })
            .fail(function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    showErrors($form, xhr.responseJSON.errors);
                } else {
                    Toast.show(errorMessage(xhr), 'error');
                }
            })
            .always(function () { $button && $button.removeClass('is-loading'); });
    }

    $(document)
        .on('submit', '[data-product-form]', function (e) {
            e.preventDefault();
            addProduct($(this), $(this).find('[data-add-button]')).done(function () { Drawer.open('cart'); });
        })
        .on('click', '[data-buy-now]', function () {
            var $form = $(this).closest('[data-product-form]');

            addProduct($form, $(this)).done(function () { window.location.href = SF.urls.checkout; });
        })
        .on('click', '[data-sticky-add]', function () {
            $('[data-product-form]').trigger('submit');
        })
        .on('change', '[data-product-form] [name^="options"]', function () {
            var $form = $(this).closest('[data-product-form]');

            $form.find('[data-error-for="options.' + $(this).closest('[data-option]').data('option') + '"]').prop('hidden', true);

            if (!$form.data('has-options')) {
                return;
            }

            api('POST', url('productPrice', { id: $form.data('product-id') }), { options: formOptions($form) }, 'text')
                .done(function (html) {
                    var $html = $('<div>').html(html);
                    var current = $html.clone().children().remove().end().text().trim();

                    // the endpoint always appends the base price; only strike it through when the product is on sale
                    $('[data-product-price]').html($form.data('on-sale') ? html : $('<span>').text(current));
                    $('[data-product-price-short]').text(current);
                });
        })
        .on('click', '[data-product-qty] [data-qty-step]', function () {
            var $input = $(this).closest('[data-product-qty]').find('input');
            var max = parseInt($input.attr('max'), 10) || Infinity;
            var next = Math.min(max, Math.max(1, (parseInt($input.val(), 10) || 1) + parseInt($(this).data('qty-step'), 10)));

            $input.val(next);
        })
        .on('click', '[data-thumb]', function () {
            showGalleryImage($('[data-thumb]').index(this));
        })
        .on('click', '[data-gallery-step]', function () {
            stepGallery(parseInt($(this).data('gallery-step'), 10));
        })
        .on('click', '[data-open-tab]', function (e) {
            e.preventDefault();

            var $tab = $('[data-sf-tab="' + $(this).data('open-tab') + '"]').trigger('click');

            $('html, body').animate({ scrollTop: $tab.offset().top - 140 }, 250);
        })
        .on('click', '[data-copy-link]', function () {
            var link = $(this).data('copy-link');

            if (navigator.clipboard) {
                navigator.clipboard.writeText(link).then(function () { Toast.show('✓', 'success'); });
            }
        })
        .on('submit', '[data-review-form]', function (e) {
            e.preventDefault();

            var $form = $(this);
            var $button = $form.find('[type="submit"]').addClass('is-loading');
            var data = {};

            $.each($form.serializeArray(), function (i, field) { data[field.name] = field.value; });

            api('POST', $form.attr('action'), data)
                .done(function () {
                    $form[0].reset();
                    showErrors($form, {});
                    Toast.show(SF.i18n.reviewSent || '✓', 'success');
                    $form.find('.captcha-image, img[src*="captcha"]').each(function () {
                        this.src = this.src.split('?')[0] + '?' + Date.now();
                    });
                })
                .fail(function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON) {
                        showErrors($form, xhr.responseJSON.errors);
                    } else {
                        Toast.show(errorMessage(xhr), 'error');
                    }
                })
                .always(function () { $button.removeClass('is-loading'); });
        });

    $(function () {
        var $sticky = $('.sf-pdp__sticky');
        var $buy = $('.sf-pdp__buy');

        if ($sticky.length && $buy.length) {
            $(window).on('scroll', function () {
                $sticky.toggleClass('is-visible', $buy[0].getBoundingClientRect().bottom < 0);
            });
        }
    });

    /* ------------------------------------------------------------ checkout */

    // Turn "billing[first_name]" style fields into nested objects, as the order request expects.
    function nestedForm($form) {
        var data = {};

        $.each($form.serializeArray(), function (i, field) {
            var keys = field.name.replace(/\]/g, '').split('[');
            var target = data;

            for (var k = 0; k < keys.length - 1; k++) {
                target = target[keys[k]] = target[keys[k]] || {};
            }

            target[keys[keys.length - 1]] = field.value;
        });

        return data;
    }

    var Checkout = {
        stripe: null,
        card: null,

        init: function () {
            var cfg = SF.checkout;

            if (!cfg || !$('[data-checkout-form]').length) {
                return;
            }

            if (cfg.stripeKey && window.Stripe) {
                Checkout.stripe = window.Stripe(cfg.stripeKey);
                Checkout.card = Checkout.stripe.elements().create('card', { hidePostalCode: true });
                Checkout.card.mount('#sf-stripe-card');
            }

            Checkout.togglePaymentExtras();
        },

        togglePaymentExtras: function () {
            var method = $('[data-checkout-form] input[name="payment_method"]:checked').val();

            $('[data-stripe-box]').prop('hidden', method !== 'stripe');
        },

        fail: function ($form, xhr) {
            Checkout.done($form);

            if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                showErrors($form, xhr.responseJSON.errors);
            }

            Toast.show(errorMessage(xhr), 'error');
        },

        done: function ($form) {
            $form.find('.sf-checkout__submit').removeClass('is-loading').prop('disabled', false);
        },

        confirm: function ($form, orderId, method, params) {
            var target = SF.checkout.confirm.replace('__id__', encodeURIComponent(orderId));
            var query = $.param($.extend({ paymentMethod: method }, params || {}));

            $.ajax({ url: target + (target.indexOf('?') === -1 ? '?' : '&') + query, method: 'GET', headers: { 'Accept': 'application/json' } })
                .done(function () { window.location.href = SF.checkout.complete; })
                .fail(function (xhr) {
                    $.get(SF.checkout.cancel.replace('__id__', orderId));
                    Checkout.fail($form, xhr);
                });
        },

        submit: function ($form) {
            var data = nestedForm($form);

            showErrors($form, {});

            if (!data.terms_and_conditions) {
                showErrors($form, { terms_and_conditions: [SF.checkout.termsRequired] });
                return;
            }

            $form.find('.sf-checkout__submit').addClass('is-loading').prop('disabled', true);

            api('POST', SF.checkout.store, data)
                .done(function (response) {
                    if (response && response.redirectUrl) {
                        window.location.href = response.redirectUrl;
                    } else if (data.payment_method === 'nbk') {
                        window.location.href = '/nbk/' + response;
                    } else if (data.payment_method === 'stripe') {
                        Checkout.payWithStripe($form, data, response);
                    } else if (data.payment_method === 'razorpay') {
                        Checkout.payWithRazorpay($form, data, response);
                    } else {
                        Checkout.confirm($form, response.orderId, data.payment_method);
                    }
                })
                .fail(function (xhr) { Checkout.fail($form, xhr); });
        },

        payWithStripe: function ($form, data, response) {
            Checkout.stripe.confirmCardPayment(response.clientSecret, {
                payment_method: {
                    card: Checkout.card,
                    billing_details: {
                        email: data.customer_email,
                        name: data.billing.first_name + ' ' + data.billing.last_name,
                        address: { line1: data.billing.address_1, line2: data.billing.address_2 },
                    },
                },
            }).then(function (result) {
                if (result.error) {
                    $('[data-stripe-error]').text(result.error.message).prop('hidden', false);
                    $.get(SF.checkout.cancel.replace('__id__', response.orderId));
                    Checkout.done($form);
                } else {
                    Checkout.confirm($form, response.orderId, 'stripe', result);
                }
            });
        },

        payWithRazorpay: function ($form, data, order) {
            Checkout.done($form);

            new window.Razorpay({
                key: SF.checkout.razorpayKey,
                name: SF.checkout.storeName,
                order_id: order.id,
                handler: function (result) { Checkout.confirm($form, order.receipt, 'razorpay', result); },
                modal: { ondismiss: function () { $.get(SF.checkout.cancel.replace('__id__', order.receipt)); } },
                prefill: { name: data.billing.first_name + ' ' + data.billing.last_name, email: data.customer_email, contact: data.customer_phone },
            }).open();
        },
    };

    $(document)
        .on('submit', '[data-checkout-form]', function (e) {
            e.preventDefault();
            Checkout.submit($(this));
        })
        .on('change', '[data-checkout-form] input[name="payment_method"]', Checkout.togglePaymentExtras)
        .on('change', '[data-toggle-target]', function () {
            $($(this).data('toggle-target')).prop('hidden', !this.checked);
        })
        .on('input change', '[data-checkout-form] [name]', function () {
            var key = this.name.replace(/\]/g, '').replace(/\[/g, '.');

            $(this).closest('form').find('[data-error-for="' + key + '"]').prop('hidden', true);
        });

    $(Checkout.init);

    $(document).on('submit', '[data-compare-remove]', function (e) {
        e.preventDefault();
        api('DELETE', this.action).always(function () { window.location.reload(); });
    });

    $(document).on('click', '[data-confirm]', function (e) {
        if (!window.confirm($(this).data('confirm'))) {
            e.preventDefault();
        }
    });

    $(document).on('click', '[data-toggle-password]', function () {
        var $input = $(this).siblings('input');
        var show = $input.attr('type') === 'password';

        $input.attr('type', show ? 'text' : 'password');
        $(this).find('i').toggleClass('fa-eye', !show).toggleClass('fa-eye-slash', show);
    });

    /* ------------------------------------------------------------ rails & hero */

    function updateRail($rail) {
        var track = $rail.find('.sf-rail__track')[0];

        if (!track) {
            return;
        }

        var max = track.scrollWidth - track.clientWidth;
        var pos = Math.abs(track.scrollLeft);

        $rail.find('.sf-rail__nav--prev').prop('disabled', pos < 4);
        $rail.find('.sf-rail__nav--next').prop('disabled', pos > max - 4);
    }

    $(document).on('click', '.sf-rail__nav', function () {
        var $rail = $(this).closest('.sf-rail');
        var track = $rail.find('.sf-rail__track')[0];
        var dir = $(this).hasClass('sf-rail__nav--next') ? 1 : -1;

        track.scrollBy({ left: dir * track.clientWidth * 0.85 * (rtl ? -1 : 1), behavior: 'smooth' });
    });

    // Product gallery: thumbnails, prev/next arrows, swipe on the main image.
    function showGalleryImage(index) {
        var $thumbs = $('[data-thumb]');

        if (!$thumbs.length) return;

        index = (index + $thumbs.length) % $thumbs.length;

        var $thumb = $thumbs.removeClass('is-active').eq(index).addClass('is-active');
        var $strip = $('[data-gallery-thumbs]');

        $('[data-main-image]').attr('src', $thumb.data('thumb'));
        $('[data-gallery-count]').text((index + 1) + ' / ' + $thumbs.length);

        if ($strip.length) {
            var strip = $strip[0];
            var left = $thumb[0].offsetLeft - (strip.clientWidth - $thumb[0].offsetWidth) / 2;
            strip.scrollTo({ left: left, behavior: 'smooth' });
        }
    }

    function stepGallery(step) {
        var $thumbs = $('[data-thumb]');
        showGalleryImage($thumbs.index($thumbs.filter('.is-active')) + step);
    }

    (function () {
        var startX = null;
        var rtl = document.documentElement.dir === 'rtl';

        $(document)
            .on('touchstart', '.sf-pdp__main', function (e) {
                startX = e.originalEvent.touches[0].clientX;
            })
            .on('touchend', '.sf-pdp__main', function (e) {
                if (startX === null) return;

                var dx = e.originalEvent.changedTouches[0].clientX - startX;
                startX = null;

                if (Math.abs(dx) > 40) {
                    // Swiping towards the reading direction shows the next image.
                    stepGallery((dx < 0) !== rtl ? 1 : -1);
                }
            });
    })();

    function initHero($hero) {
        var $track = $hero.find('.sf-hero__track');
        var $dots = $hero.find('.sf-hero__dots button');
        var count = $hero.find('.sf-hero__slide').length;
        var index = 0;
        var timer;

        function go(i) {
            index = (i + count) % count;
            $track[0].scrollTo({ left: $track[0].clientWidth * index * (rtl ? -1 : 1), behavior: 'smooth' });
        }

        function start() {
            clearInterval(timer);

            if (count > 1) {
                timer = setInterval(function () { go(index + 1); }, 5000);
            }
        }

        $dots.on('click', function () { go($(this).index()); start(); });

        $track.on('scroll', function () {
            index = Math.round(Math.abs(this.scrollLeft) / this.clientWidth);
            $dots.removeClass('is-active').eq(index).addClass('is-active');
        });

        $hero.on('mouseenter', function () { clearInterval(timer); }).on('mouseleave', start);
        start();
    }

    /* ------------------------------------------------------------ init */

    $(function () {
        Cart.updateCount();
        CartPage.render();
        Wishlist.sync();

        $('.sf-search').each(function () { initSearch($(this)); });
        $('.sf-hero').each(function () { initHero($(this)); });

        $('.sf-rail').each(function () {
            var $rail = $(this);

            updateRail($rail);
            $rail.find('.sf-rail__track').on('scroll', function () { updateRail($rail); });
        });

        $(window).on('resize', function () {
            $('.sf-rail').each(function () { updateRail($(this)); });
        });

        $(window).on('scroll', function () {
            $('.sf-header').toggleClass('is-scrolled', window.scrollY > 8);
        });

        $('[data-cookie-accept]').on('click', function () {
            $('.sf-cookie').fadeOut(150);
            api('DELETE', url('cookieBar'));
        });

        $.each(SF.flash || [], function (i, message) {
            Toast.show(message.text, message.type);
        });

        // Pages still rendered by the legacy Vue bundle open the cart through ".header-cart".
        $(document).on('click', '.header-cart', function () { Drawer.open('cart'); });
    });

    // Legacy (Vue) pages add to cart through their own jQuery; mirror the result.
    $(document).ajaxSuccess(function (event, xhr, settings) {
        if (/\/cart(\/|$|\?)/.test(settings.url || '') && xhr.responseJSON && xhr.responseJSON.items !== undefined) {
            Cart.set(xhr.responseJSON);
        }
    });
})(jQuery);
