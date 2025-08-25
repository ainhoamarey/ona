document.addEventListener('DOMContentLoaded', () => {
    const cartItemsContainer = document.getElementById('cart-items');
    const totalPriceElement = document.getElementById('total-price');
    
    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    const renderCart = () => {
        cartItemsContainer.innerHTML = '';
        // Inicializa el precio total a 0.
        let totalPrice = 0;

        // Itera sobre cada elemento del carrito.
        cart.forEach((item, index) => {
            // Crea un contenedor para el elemento del carrito.
            const cartItem = document.createElement('div');
            cartItem.classList.add('cart-item');

            // Crea y configura la imagen del elemento.
            const itemImage = document.createElement('img');
            itemImage.src = item.image;
            itemImage.alt = item.title;

            // Crea y configura el título del elemento.
            const itemTitle = document.createElement('h4');
            itemTitle.textContent = item.title;

            // Crea y configura el precio del elemento.
            const itemPrice = document.createElement('p');
            itemPrice.textContent = `Precio: ${item.price}€`;

            // Crea y configura la cantidad del elemento.
            const itemQuantity = document.createElement('p');
            itemQuantity.textContent = `Cantidad: ${item.quantity}`;

            // Botón para aumentar la cantidad del elemento.
            const increaseButton = document.createElement('button');
            increaseButton.textContent = '+';
            increaseButton.addEventListener('click', () => {
                item.quantity++;
                updateCart();
            });

            // Botón para disminuir la cantidad del elemento.
            const decreaseButton = document.createElement('button');
            decreaseButton.textContent = '-';
            decreaseButton.addEventListener('click', () => {
                if (item.quantity > 1) {
                    item.quantity--;
                } else {
                    cart.splice(index, 1); // Si la cantidad es 1, elimina el elemento del carrito.
                }
                updateCart();
            });

            // Botón para eliminar el elemento del carrito.
            const removeButton = document.createElement('button');
            removeButton.textContent = 'X';
            removeButton.classList.add('remove');
            removeButton.addEventListener('click', () => {
                cart.splice(index, 1); // Elimina el elemento del carrito.
                updateCart();
            });

            // Agrega todos los elementos del item al contenedor del item.
            cartItem.append(itemImage, itemTitle, itemPrice, itemQuantity, decreaseButton, increaseButton, removeButton);
            // Agrega el contenedor del item al contenedor de los items del carrito.
            cartItemsContainer.appendChild(cartItem);

            // Calcula el precio total sumando el precio de cada item multiplicado por su cantidad.
            totalPrice += item.price * item.quantity;
        });

        // Actualiza el precio total en el DOM.
        totalPriceElement.textContent = `Total: ${totalPrice.toFixed(2)}€`;
        // Guarda el carrito actualizado en el almacenamiento local.
        localStorage.setItem('cart', JSON.stringify(cart));
    };

    // Función para actualizar el carrito.
    const updateCart = () => {
        // Renderiza nuevamente el carrito.
        renderCart();
        // Actualiza el contador de elementos del carrito.
        document.getElementById('cart-count').textContent = cart.reduce((acc, item) => acc + item.quantity, 0);
    };

    // Renderiza el carrito al cargar la página.
    renderCart();
});
