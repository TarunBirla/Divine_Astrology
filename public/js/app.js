(function () {
    function csrfToken() {
        var meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') || '' : '';
    }

    window.refreshLucideIcons = function () {
        if (window.lucide && typeof window.lucide.createIcons === 'function') {
            window.lucide.createIcons();
        }
    };

    document.addEventListener('alpine:init', function () {
        Alpine.store('cartDrawer', {
            open: false,
            loading: false,
            count: 0,
            subtotal: 0,
            items: [],
            error: null,
            toggle: function () {
                this.open = !this.open;
                if (this.open) {
                    this.refresh();
                }
            },
            close: function () {
                this.open = false;
            },
            applyDrawer: function (drawer) {
                if (!drawer) return;
                this.count = drawer.item_count ?? 0;
                this.subtotal = drawer.subtotal ?? 0;
                this.items = drawer.items ?? [];
                setTimeout(window.refreshLucideIcons, 0);
            },
            refresh: async function () {
                this.loading = true;
                this.error = null;
                try {
                    const res = await fetch('/cart/drawer', {
                        headers: { Accept: 'application/json' },
                    });
                    if (res.ok) {
                        this.applyDrawer(await res.json());
                    }
                } catch (e) {
                    // Ignore network failure during background badge refresh
                } finally {
                    this.loading = false;
                }
            },
            add: async function (productId, variantId = null, quantity = 1) {
                this.error = null;
                try {
                    const res = await fetch('/cart/add', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            Accept: 'application/json',
                            'X-CSRF-TOKEN': csrfToken(),
                        },
                        body: JSON.stringify({
                            product_id: productId,
                            product_variant_id: variantId,
                            quantity: quantity,
                        }),
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        this.error = data.message || 'Unable to add item.';
                        this.open = true;
                        return;
                    }
                    this.applyDrawer(data.drawer);
                    this.open = true;
                } catch (e) {
                    this.error = 'Network error adding item.';
                }
            },
            updateQty: async function (itemId, quantity) {
                this.error = null;
                const res = await fetch('/cart/items/' + itemId, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken(),
                    },
                    body: JSON.stringify({ quantity: quantity }),
                });
                const data = await res.json();
                if (!res.ok) {
                    this.error = data.message || 'Unable to update quantity.';
                    return;
                }
                this.applyDrawer(data.drawer);
            },
            remove: async function (itemId) {
                this.error = null;
                const res = await fetch('/cart/items/' + itemId, {
                    method: 'DELETE',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken(),
                    },
                });
                if (res.ok) {
                    const data = await res.json();
                    this.applyDrawer(data.drawer);
                }
            },
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
        window.refreshLucideIcons();
        if (window.Alpine && window.Alpine.store('cartDrawer')) {
            window.Alpine.store('cartDrawer').refresh();
        }
    });
})();
