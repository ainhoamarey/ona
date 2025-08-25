// Shared cart functionality for all pages
class CartManager {
    constructor() {
        this.cartCount = localStorage.getItem('cartCount') ? parseInt(localStorage.getItem('cartCount')) : 0;
        this.updateCartDisplay();
    }

    updateCartDisplay() {
        const cartCountElement = document.getElementById('cart-count');
        if (cartCountElement) {
            cartCountElement.textContent = this.cartCount;
        }
    }

    addToCart(itemData) {
        // Set default quantity to 1
        const cartItem = {
            name: itemData.name,
            price: parseFloat(itemData.price),
            image: itemData.image,
            quantity: 1
        };

        let cartItems = localStorage.getItem('cartItems') ? JSON.parse(localStorage.getItem('cartItems')) : [];
        
        // Check if item already exists in cart
        const existingItemIndex = cartItems.findIndex(item => 
            item.name === cartItem.name && item.price === cartItem.price
        );

        if (existingItemIndex !== -1) {
            // If item exists, increment quantity
            cartItems[existingItemIndex].quantity += 1;
        } else {
            // If new item, add to cart
            cartItems.push(cartItem);
        }

        localStorage.setItem('cartItems', JSON.stringify(cartItems));
        this.cartCount++;
        localStorage.setItem('cartCount', this.cartCount);
        this.updateCartDisplay();
    }

    initializeAddToCartButtons() {
        const addToCartButtons = document.querySelectorAll('.add-to-cart');
        addToCartButtons.forEach(button => {
            button.addEventListener('click', (event) => {
                const button = event.target;
                const item = button.closest('figure');
                const itemName = item.querySelector('h4').textContent;
                const itemPrice = item.querySelector('span').textContent;
                const itemImage = item.querySelector('img').src;

                this.addToCart({
                    name: itemName,
                    price: itemPrice,
                    image: itemImage
                });
            });
        });
    }
}

// Initialize cart manager when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    const cartManager = new CartManager();
    cartManager.initializeAddToCartButtons();
});
