<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>CIGARETTES AFTER SEX</title>
<link rel="stylesheet" href="estilos.css" />
</head>
<body>

<header>
    <h1>CIGARETTES AFTER SEX</h1>
    <nav>
        <ul>
            <li><a href="principal.php">Inicio</a></li>
            <li><a href="presentacion.php">Nosotros</a></li>
            <li><a href="contacto.php" class="activo">Contacto</a></li>
            <li id="hamburger" class="morebtn">⋯</li>
        </ul>
    </nav>
<div class="dropdown-menu" id="dropdownMenu">
    <a href="galeria.php">Galería de álbumes</a>
    <a href="redes.php">Redes sociales</a>
    <a href="merch.php">Tienda / Merch</a>
</div>

<script src="menu.js"></script>

</header>


<section class="contacto">
    <h2>Contáctanos</h2>
    <h3>Si gustas dar tu opinion sobre nuestra pagina, con gusto te escuchamos!</h3>
    <form action="insertar2.php" method="post">
        <label>Nombre:</label>
        <input type="text" name="Nombre" placeholder="Nombre" required />
        <label>Email:</label>
        <input type="email" name="Email" placeholder="Email" required />
        <label>Mensaje:</label>
        <textarea rows="5" name="Mensaje" placeholder="Mensaje"></textarea>
        <button type="submit">Enviar</button>
    </form>
    <h3>Visítanos</h3>
    <h4>LLAMA AL SIGUIENTE NUMERO PARA MAS INFORMACION</h4>
    <h4>+52-8681375984</h4>
</section>

<footer>
    <p>C.A.S.</p>
</footer>

<script>
    const hamburger = document.getElementById('hamburger');
    const dropdownMenu = document.getElementById('dropdown-menu');

    hamburger.addEventListener('click', () => {
        hamburger.classList.toggle('active'); // animación
        dropdownMenu.style.display =
            dropdownMenu.style.display === 'block' ? 'none' : 'block';
    });
</script>

</body>
</html>
