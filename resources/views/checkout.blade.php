<h1>Checkout</h1>

@if(session('success'))
    <div style="background:#d1fae5; color:#065f46; padding:16px; border-radius:8px; font-size:1.2rem; margin-bottom:20px;">
        ✅ {{ session('success') }}
        <br><br>
        <a href="/products">Seguir comprando</a>
    </div>
@else
    <div class="resumen">
        <form action="/checkout" method="post">
            <div id="product"></div>
            <button type="submit">Enviar pedido</button>
            @csrf
        </form>
    </div>

    <script>
    let carrito = JSON.parse(localStorage.getItem('carrito')) || []
    let divproduct = document.getElementById("product")

    if (carrito.length === 0) {
        divproduct.innerHTML = '<p>No hay productos en el carrito. <a href="/products">Volver a la tienda</a></p>'
    } else {
        carrito.map(product => {
            divproduct.innerHTML += `<p>${product.cantidad} - ${product.name} - $${product.cantidad * product.price}</p>`
            divproduct.innerHTML += `<input type='hidden' name='product_id[]' value=${product.id}>`
            divproduct.innerHTML += `<input type='hidden' name='price[]' value=${product.price}>`
            divproduct.innerHTML += `<input type='hidden' name='cantidad[]' value=${product.cantidad}>`
        })
    }

    document.querySelector('form').addEventListener('submit', function() {
        localStorage.removeItem('carrito')
    })
    </script>
@endif
