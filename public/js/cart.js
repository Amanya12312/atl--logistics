function cartApp() {
    return {
        open: false,
        items: JSON.parse(localStorage.getItem('cart') || '[]'),

        get count() {
            return this.items.reduce((sum, i) => sum + i.qty, 0);
        },
        get total() {
            return this.items.reduce((sum, i) => sum + i.qty * i.price, 0).toLocaleString('ru');
        },

        add(product) {
            const existing = this.items.find(i => i.id === product.id);
            if (existing) {
                existing.qty++;
            } else {
                this.items.push({ ...product, qty: 1 });
            }
            this.save();
            this.open = true;
        },

        remove(id) {
            this.items = this.items.filter(i => i.id !== id);
            this.save();
        },

        save() {
            localStorage.setItem('cart', JSON.stringify(this.items));
        },

        onCartUpdate(product) {
            this.add(product);
        }
    }
}

// Глобальная функция для добавления в корзину с любой страницы
function addToCart(product) {
    window.dispatchEvent(new CustomEvent('cart-updated', { detail: product }));
}