/**
 * Storefront v2 — Alpine stores and helpers.
 *
 * Config comes from window.SF (rendered in public/layout.blade.php).
 * Cart / wishlist endpoints are the existing FleetCart routes, so the
 * server side is unchanged.
 */
(function () {
    'use strict';

    var SF = window.SF || {};

    function url(name, params) {
        var u = (SF.urls && SF.urls[name]) || '';

        Object.keys(params || {}).forEach(function (key) {
            u = u.replace('__' + key + '__', encodeURIComponent(params[key]));
        });

        return u;
    }

    function request(method, target, body) {
        var headers = {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': SF.csrf,
        };
        var options = { method: method, headers: headers, credentials: 'same-origin' };

        if (body !== undefined) {
            headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(body);
        }

        return fetch(target, options).then(function (response) {
            return response.json().catch(function () { return {}; }).then(function (data) {
                if (!response.ok) {
                    var message = data.message || (data.errors && Object.values(data.errors)[0][0]) || SF.i18n.error;
                    throw new Error(message);
                }

                return data;
            });
        });
    }

    function t(key) {
        return (SF.i18n && SF.i18n[key]) || key;
    }

    window.sfRequest = request;
    window.sfUrl = url;

    document.addEventListener('alpine:init', function () {
        var Alpine = window.Alpine;

        Alpine.store('ui', {
            panel: null,

            open: function (name) {
                this.panel = name;
                document.body.classList.add('sf-lock');
            },

            close: function () {
                this.panel = null;
                document.body.classList.remove('sf-lock');
            },

            is: function (name) {
                return this.panel === name;
            },
        });

        Alpine.store('toast', {
            items: [],
            seq: 0,

            show: function (message, type) {
                var id = ++this.seq;
                var self = this;

                this.items.push({ id: id, message: message, type: type || 'default' });

                setTimeout(function () {
                    self.items = self.items.filter(function (item) { return item.id !== id; });
                }, 3200);
            },
        });

        Alpine.store('cart', {
            data: SF.cart || { items: {}, quantity: 0 },
            busy: {},

            get items() {
                return Object.values(this.data.items || {});
            },

            get count() {
                return this.data.quantity || 0;
            },

            get isEmpty() {
                return this.items.length === 0;
            },

            set: function (cart) {
                if (cart && cart.items !== undefined) {
                    this.data = cart;
                }
            },

            add: function (productId, qty, options) {
                var self = this;

                return request('POST', url('cartAdd'), {
                    product_id: productId,
                    qty: qty || 1,
                    options: options || {},
                }).then(function (cart) {
                    self.set(cart);
                    Alpine.store('ui').open('cart');

                    return cart;
                }).catch(function (error) {
                    Alpine.store('toast').show(error.message, 'error');
                    throw error;
                });
            },

            update: function (item, qty) {
                var self = this;

                if (qty < 1) {
                    return this.remove(item);
                }

                this.busy[item.id] = true;

                return request('PUT', url('cartUpdate', { id: item.id }), { qty: qty })
                    .then(function (cart) { self.set(cart); })
                    .catch(function (error) { Alpine.store('toast').show(error.message, 'error'); })
                    .finally(function () { self.busy[item.id] = false; });
            },

            remove: function (item) {
                var self = this;

                this.busy[item.id] = true;

                return request('DELETE', url('cartRemove', { id: item.id }))
                    .then(function (cart) { self.set(cart); })
                    .catch(function (error) { Alpine.store('toast').show(error.message, 'error'); })
                    .finally(function () { self.busy[item.id] = false; });
            },
        });

        Alpine.store('wishlist', {
            ids: (SF.wishlist || []).map(Number),

            has: function (id) {
                return this.ids.indexOf(Number(id)) !== -1;
            },

            get count() {
                return this.ids.length;
            },

            toggle: function (id) {
                id = Number(id);

                if (!SF.loggedIn) {
                    window.location.href = url('login');
                    return;
                }

                if (this.has(id)) {
                    this.ids = this.ids.filter(function (x) { return x !== id; });
                    request('DELETE', url('wishlistRemove', { id: id }));
                    Alpine.store('toast').show(t('removedFromWishlist'));
                } else {
                    this.ids.push(id);
                    request('POST', url('wishlistAdd'), { productId: id });
                    Alpine.store('toast').show(t('addedToWishlist'), 'success');
                }
            },
        });
    });

    /* Search box with live suggestions. */
    window.sfSearch = function (initial) {
        return {
            query: initial || '',
            open: false,
            loading: false,
            results: null,
            active: -1,
            timer: null,

            get hasResults() {
                return this.results && (this.results.products.length || this.results.categories.length);
            },

            onInput: function () {
                var self = this;

                clearTimeout(this.timer);
                this.active = -1;

                if (this.query.trim().length < 2) {
                    this.results = null;
                    return;
                }

                this.timer = setTimeout(function () {
                    self.loading = true;

                    request('GET', url('suggestions') + '?query=' + encodeURIComponent(self.query.trim()))
                        .then(function (data) { self.results = data; })
                        .catch(function () { self.results = null; })
                        .finally(function () { self.loading = false; });
                }, 250);
            },

            move: function (step) {
                var total = this.results ? this.results.products.length : 0;

                if (!total) {
                    return;
                }

                this.active = (this.active + step + total) % total;
            },

            submit: function (event) {
                if (this.active > -1 && this.results) {
                    event.preventDefault();
                    window.location.href = this.results.products[this.active].url;
                }
            },
        };
    };

    /* Horizontal rail with prev/next buttons. */
    window.sfRail = function () {
        return {
            atStart: true,
            atEnd: false,

            init: function () {
                var self = this;

                this.$nextTick(function () { self.update(); });
            },

            update: function () {
                var track = this.$refs.track;
                var max = track.scrollWidth - track.clientWidth;
                var pos = Math.abs(track.scrollLeft);

                this.atStart = pos < 4;
                this.atEnd = pos > max - 4;
            },

            scroll: function (dir) {
                var track = this.$refs.track;
                var rtl = document.documentElement.dir === 'rtl';

                track.scrollBy({ left: dir * track.clientWidth * 0.85 * (rtl ? -1 : 1), behavior: 'smooth' });
            },
        };
    };

    /* Auto-playing hero slider. */
    window.sfHero = function (count) {
        return {
            index: 0,
            count: count,
            timer: null,

            init: function () {
                var self = this;

                if (this.count > 1) {
                    this.timer = setInterval(function () { self.go(self.index + 1); }, 5000);
                }
            },

            go: function (i) {
                var track = this.$refs.track;

                this.index = (i + this.count) % this.count;
                track.scrollTo({ left: track.clientWidth * this.index * (document.documentElement.dir === 'rtl' ? -1 : 1), behavior: 'smooth' });
            },

            onScroll: function () {
                var track = this.$refs.track;

                this.index = Math.round(Math.abs(track.scrollLeft) / track.clientWidth);
            },
        };
    };

    /* Header shadow on scroll. */
    window.addEventListener('scroll', function () {
        var header = document.querySelector('.sf-header');

        if (header) {
            header.classList.toggle('is-scrolled', window.scrollY > 8);
        }
    }, { passive: true });

    /* Pages still rendered by the legacy Vue bundle add to cart through jQuery;
       mirror their cart responses into the Alpine store. */
    document.addEventListener('DOMContentLoaded', function () {
        var $ = window.jQuery;

        if (!$ || !window.Alpine) {
            return;
        }

        $(document).ajaxSuccess(function (event, xhr, settings) {
            if (/\/cart(\/|$|\?)/.test(settings.url || '') && xhr.responseJSON && xhr.responseJSON.items !== undefined) {
                window.Alpine.store('cart').set(xhr.responseJSON);
            }
        });

        $(document).on('click', '.header-cart', function () {
            window.Alpine.store('ui').open('cart');
        });
    });
})();
