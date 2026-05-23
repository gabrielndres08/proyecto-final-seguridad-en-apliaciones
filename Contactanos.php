<?php 
$pageTitle = "Contáctanos | Gracof.co"; 
include 'includes/header.php'; 

$num1 = rand(1, 10);
$num2 = rand(1, 10);

$_SESSION['captcha_resultado'] = $num1 + $num2;
?>

<style>
.contacto-seccion {
    background-color: #f4f4f4; /* Gris claro urbano */
    padding: 60px 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 70vh;
}

.contacto-wrapper {
    background-color: #ffffff; /* Fondo blanco para contraste */
    padding: 40px;
    border-radius: 8px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 500px;
    border: 2px solid #111111; /* Borde sólido negro graffiti */
}

.contacto-titulo {
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    color: #111111;
    margin-bottom: 25px;
    text-align: center;
    letter-spacing: 1px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    font-family: 'Poppins', sans-serif;
    font-weight: 600;
    font-size: 0.9rem;
    color: #222;
    display: block;
    margin-bottom: 8px;
    text-transform: uppercase;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px 15px;
    font-family: 'Poppins', sans-serif;
    font-size: 1rem;
    border: 2px solid #ccc;
    border-radius: 4px;
    background-color: #fafafa;
    transition: all 0.3s ease;
    box-sizing: border-box;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: #111111;
    background-color: #ffffff;
    outline: none;
}

.btn-contacto {
    width: 100%;
    padding: 14px;
    background-color: #111111;
    color: #ffffff;
    border: none;
    font-family: 'Poppins', sans-serif;
    font-weight: 600;
    font-size: 1rem;
    letter-spacing: 1px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    margin-top: 10px;
}

.btn-contacto:hover {
    background-color: #ff5722; /* Naranja vibrante urbano */
    box-shadow: 0 4px 12px rgba(255, 87, 34, 0.3);
}

.alerta-exito {
    background-color: #d4edda;
    color: #155724;
    padding: 12px;
    border-radius: 4px;
    text-align: center;
    margin-bottom: 20px;
    font-family: 'Poppins', sans-serif;
}
</style>

<section class="contacto-seccion">
    <div class="contacto-wrapper">
        <h2 class="contacto-titulo">ESCRÍBENOS</h2>
        
        <?php if(isset($_GET['status'])): ?>
            <?php if($_GET['status'] == 'ok'): ?>
                <p class="alerta-exito">¡Mensaje enviado con éxito!</p>
            <?php elseif($_GET['status'] == 'captcha_error'): ?>
                <p class="alerta-error" style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; text-align: center; margin-bottom: 20px; font-family: 'Poppins', sans-serif;">
                    ❌ El captcha es incorrecto. Inténtalo de nuevo.
                </p>
            <?php endif; ?>
        <?php endif; ?>

        <form action="procesar_contacto.php" method="POST" class="contacto-formulario">
            <div class="form-group">
                <label for="nombre">Nombre Completo</label>
                <input type="text" id="nombre" name="nombre" required placeholder="Tu nombre">
            </div>

            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <input type="email" id="email" name="email" required placeholder="tu@correo.com">
            </div>

            <div class="form-group">
                <label for="mensaje">Mensaje</label>
                <textarea id="mensaje" name="mensaje" rows="5" required placeholder="¿En qué podemos ayudarte?"></textarea>
            </div>

            <div class="form-group captcha-box" style="background: #f0f0f0; padding: 15px; border-radius: 4px; border-left: 4px solid #111;">
                <label for="captcha" style="margin-bottom: 5px;">Control de seguridad</label>
                <p style="font-family: 'Poppins', sans-serif; margin: 0 0 10px 0; font-weight: bold; color: #333;">
                    ¿Cuánto es <?php echo $num1; ?> + <?php echo $num2; ?>?
                </p>
                <input type="number" id="captcha" name="captcha" required placeholder="Tu respuesta">
            </div>

            <button type="submit" class="btn-contacto">
                ENVIAR MENSAJE
            </button>
        </form>
    </div>
</section>

<?php 
include 'includes/footer.php'; 
?>