<header>
    <!--
    <div class="nav-container" id="inicio">
        <button class="menu-toggle" onclick="toggleMenu()">☰</button>
        <nav id="mainMenu">
            <a href="#catalogo">Catálogo</a>
        </nav>
    </div>
-->
    <!-- HERO SECTION -->
    <!-- HERO FULL WIDTH -->
    <!-- HERO FULL WIDTH SIN IMAGEN DE FONDO -->
    <section style="
    width: 100%;
    margin: 0;
    padding: 80px 20px;
    color: white;
    text-align: center;
    box-sizing: border-box;
    position: relative;
    overflow: hidden;
">
        <div style="
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    ">
            <h1 style="font-size: 3.5em; margin-bottom: 20px; color:  #f15e28ff ">
                Bienvenido a Centro Ferretero Horeb
            </h1>
            <p style="font-size: 1.3em; max-width: 800px; margin-bottom: 30px;">
                Todo lo que necesitas en herramientas, materiales y soluciones para tus proyectos. Calidad garantizada y atención personalizada.
            </p>
            <a href="#catalogo" style="
            display: inline-block;
            padding: 15px 30px;
            background-color: #ffc107;
            color: #000;
            text-decoration: none;
            font-weight: bold;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        " onmouseover="this.style.backgroundColor='#e0a800'" onmouseout="this.style.backgroundColor='#ffc107'">
                Ver catálogo de productos
            </a>
        </div>
    </section>




</header>

<script>
    function toggleMenu() {
        const menu = document.getElementById('mainMenu');
        menu.classList.toggle('show');
    }
</script>