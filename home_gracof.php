<?php 
$pageTitle = "Inicio | Gracof.co"; 

include 'includes/header.php'; 
?>

<section class="hero">
    <img src="imagenes pagina inicio/banner.jpeg" alt="Banner Principal" class="hero-img">
    <div class="hero-content">
        <a href="#" class="btn-main">VER PRODUCTOS</a>
    </div>
</section>

<section class="products-container">
    <h2 class="section-title">LOS MÁS VENDIDOS</h2>
    <div class="product-grid">
        
        <div class="product-card">
            <img src="IMAGEN_PRODUCTO_1.jpg" alt="Producto">
            <h3>Producto Premium 1</h3>
            <p class="price">$55.400</p>
            <button class="btn-add">Ver más</button>
        </div>

        <div class="product-card">
            <img src="IMAGEN_PRODUCTO_2.jpg" alt="Producto">
            <h3>Producto Premium 2</h3>
            <p class="price">$129.500</p>
            <button class="btn-add">Ver más</button>
        </div>

        <div class="product-card">
            <img src="IMAGEN_PRODUCTO_3.jpg" alt="Producto">
            <h3>Producto Premium 3</h3>
            <p class="price">$76.600</p>
            <button class="btn-add">Ver más</button>
        </div>

    </div>
</section>

<?php 
include 'includes/footer.php'; 
?>