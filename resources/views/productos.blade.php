<style>
*{
    box-sizing:border-box;
}
body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #eef2ff, #f8fafc);
            margin: 0;
            padding: 40px;
        }
        h1 { text-align: center; color: #1e293b; }
        .container {
            display: flex;
            gap: 40px;
            justify-content: center;
            max-width: 1200px;
            margin: 0 auto;
        }
        .productos {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            flex-grow: 1;
        }
        .product-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .product-img {
            width: 60px; height: 60px; background: #e0e7ff;
            border-radius: 50%; margin: 0 auto 10px;
            display: flex; align-items: center; justify-content: center; font-size: 1.5rem;
        }
        /* Botones */
        button {
            background: #4f46e5; border: none; color: white;
            padding: 8px 12px; border-radius: 6px; cursor: pointer;
        }
        .btn-qty {
            background: #e2e8f0; color: #1e293b;
            padding: 2px 8px; font-weight: bold; margin: 0 5px;
        }
        .btn-qty:hover { background: #cbd5e1; }
        .btn-del { background: #fee2e2; color: #dc2626; padding: 4px 8px; font-size: 0.8rem; }
        
        #carrito {
            background: white; border-radius: 16px; padding: 20px;
            width: 380px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            position: sticky; top: 20px;
        }
        .carrito-item {
            border-bottom: 1px solid #f1f5f9;
            padding: 12px 0;
            display: flex; justify-content: space-between; align-items: center;
        }
        .item-info p { margin: 0; font-size: 0.9rem; }
        .controles-cantidad { display: flex; align-items: center; margin-top: 5px; }
    </style>
</head>
<body>

<h1>🛒 Mi Tienda</h1>

<div class="container">
    <div class="productos">
        @foreach($products as $product) 
            <div class="product-card">
                <div class="product-img">📦</div>
                <h3>{{ $product->name }}</h3>
                <p>$ {{ number_format($product->price, 2) }}</p>
                <button onclick='agregarAlCarrito(@json($product))'>Añadir al carrito</button>
            </div>
        @endforeach
    </div>

    <div id="carrito">
        </div>
</div>

<script>
    let carrito = JSON.parse(localStorage.getItem('carrito')) || [];
    mostrarCarrito();

    // Función principal para añadir (o sumar si ya existe)
    function agregarAlCarrito(product) {
        let posicion = carrito.findIndex(item => item.id === product.id);
        
        if (posicion !== -1) {
            carrito[posicion].cantidad++;
        } else {
            carrito.push({ ...product, cantidad: 1 });
        }
        actualizarTodo();
    }

    // Función para restar cantidad
    function restarCantidad(id) {
        let posicion = carrito.findIndex(item => item.id === id);
        
        if (posicion !== -1) {
            carrito[posicion].cantidad--;
            
            // Si la cantidad llega a 0, lo borramos del carrito
            if (carrito[posicion].cantidad <= 0) {
                eliminarDelCarrito(id);
                return; // Salimos para evitar el actualizarTodo doble
            }
        }
        actualizarTodo();
    }

    // Función para eliminar completamente
    function eliminarDelCarrito(id) {
        carrito = carrito.filter(item => item.id !== id);
        actualizarTodo();
    }

    function actualizarTodo() {
        localStorage.setItem('carrito', JSON.stringify(carrito));
        mostrarCarrito();
    }

    function mostrarCarrito() {
        const divCarrito = document.getElementById("carrito");
        divCarrito.innerHTML = '<h3>Tu Carrito 🛒</h3>';

        if (carrito.length === 0) {
            divCarrito.innerHTML += '<p style="color: #94a3b8; text-align: center;">Carrito vacío</p>';
            return;
        }

        let total = 0;

        carrito.forEach(item => {
            let subtotal = item.price * item.cantidad;
            total += subtotal;

            divCarrito.innerHTML += `
                <div class="carrito-item">
                    <div class="item-info">
                        <p><strong>${item.name}</strong></p>
                        <div class="controles-cantidad">
                            <button class="btn-qty" onclick="restarCantidad(${item.id})">-</button>
                            <span>${item.cantidad}</span>
                            <button class="btn-qty" onclick="agregarAlCarrito({id: ${item.id}})">+</button>
                        </div>
                    </div>
                    <div style="text-align: right">
                        <p style="font-weight: bold;">$${subtotal.toLocaleString()}</p>
                        <button class="btn-del" onclick="eliminarDelCarrito(${item.id})">Quitar todo</button>
                    </div>
                </div>
            `;
        });

        divCarrito.innerHTML += `
            <div style="margin-top: 20px; border-top: 2px solid #f1f5f9; padding-top: 15px;">
                <div style="display:flex; justify-content: space-between; font-size: 1.2rem; font-weight: bold;">
                    <span>Total:</span>
                    <span>$${total.toLocaleString()}</span>
                </div>
                <a href="/checkout" style="display:block; text-align:center; background:#10b981; color:white; padding:12px; border-radius:8px; text-decoration:none; margin-top:15px; font-weight:bold;">Pagar ahora</a>
            </div>
        `;
    }
</script>

</body>
</html>