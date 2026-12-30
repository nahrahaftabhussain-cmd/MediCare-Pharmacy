let cart = [];

function addToCart(medicine, price) {
    let item = cart.find(product => product.name === medicine);

    if (item) {
        item.quantity++;
    } else {
        cart.push({
            name: medicine,
            price: price,
            quantity: 1
        });
    }

    displayCart();
}

function displayCart() {
    let cartItems = document.getElementById("cart-items");
    let total = 0;

    cartItems.innerHTML = "";

    if (cart.length === 0) {
        cartItems.innerHTML = "<p>Your cart is empty.</p>";
    }

    cart.forEach((item, index) => {
        total += item.price * item.quantity;

        cartItems.innerHTML += `
            <p>
                ${item.name} - Rs. ${item.price}
                x ${item.quantity}
                <button onclick="removeItem(${index})">Remove</button>
            </p>
        `;
    });

    document.getElementById("total").innerText =
        "Total: Rs. " + total;
}

function removeItem(index) {
    cart.splice(index, 1);
    displayCart();
}

function searchMedicine() {
    let input = document.getElementById("search").value.toLowerCase();
    let cards = document.querySelectorAll(".medicine-card");

    cards.forEach(function(card) {
        let name = card.querySelector("h3").innerText.toLowerCase();
        card.style.display = name.includes(input) ? "block" : "none";
    });
}

document.getElementById("checkout-form").addEventListener("submit", async function(event) {
    event.preventDefault();

    if (cart.length === 0) {
        alert("Please add medicine to your cart first!");
        return;
    }

    let customerName = document.getElementById("customer-name").value;
    let customerPhone = document.getElementById("customer-phone").value;

    try {
        let response = await fetch("checkout.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                name: customerName,
                phone: customerPhone,
                cart: cart
            })
        });

        let result = await response.json();

        document.getElementById("checkout-message").innerText =
            result.message;

        if (result.success) {
            cart = [];
            displayCart();
            document.getElementById("checkout-form").reset();
        }

    } catch (error) {
        document.getElementById("checkout-message").innerText =
            "Something went wrong. Please try again.";
    }
});
