<!-- footer.php -->
<footer>
    <style>
        footer {
            background-color:  #040404 ;
            color: white;
            padding: 30px 20px 20px;
            font-family: Arial, sans-serif;
        }

        .footer-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            max-width: 1200px;
            margin: auto;
            text-align: left;
        }

        .footer-section {
            flex: 1;
            min-width: 200px;
            margin-bottom: 20px;
        }

        .footer-section h4 {
            margin-bottom: 10px;
            color: #f15e28ff;
        }

        .footer-section a {
            display: block;
            color: white;
            text-decoration: none;
            margin-bottom: 5px;
            transition: color 0.3s;
        }

        .footer-section a:hover {
            color: #f15e28ff;
        }

        .footer-bottom {
            text-align: center;
            margin-top: 20px;
            border-top: 1px solid #ffffff33;
            padding-top: 10px;
            font-size: 0.9em;
        }

        .social-icons {
            margin-top: 10px;
        }

        .social-icons a {
            display: inline-block;
            margin-right: 10px;
            color: white;
            font-size: 1.2em;
            transition: color 0.3s;
        }

        .social-icons a:hover {
            color: #f15e28ff;
        }

        @media (max-width: 768px) {
            .footer-container {
                flex-direction: column;
                text-align: center;
            }

            .footer-section {
                margin-bottom: 30px;
            }
        }

        .footer-section .social-icons {
            margin-top: 10px;
            display: flex;
            gap: 15px;
        }

        .footer-section .social-icons a svg {
            transition: transform 0.2s ease, fill 0.2s ease;
        }

        .footer-section .social-icons a:hover svg {
            transform: scale(1.2);
            fill: #f15e28ff;
            /* o el color que combine con tu diseño */
        }


        .footer-section .social-icons {
            margin-top: 10px;         /* Espaciado entre texto e iconos */
            display: flex;
            gap: 10px;                /* Espaciado entre iconos */
            justify-content: center;
        }

        .footer-section .social-icons a img {
            display: block;
            width: 28px;
            height: 28px;
            transition: transform 0.3s ease, opacity 0.3s ease;
        }

        .footer-section .social-icons a:hover img {
            transform: scale(1.2);
            opacity: 0.85;
        }
    </style>

    <div class="footer-container">
        <div class="footer-section">
            <h4>Ferretería Horeb</h4>
            <p><strong>Tu ferretería de confianza, con calidad y servicio a tu alcance.</strong></p>
        </div>

        <!--
        <div class="footer-section">
            <h4>Enlaces rápidos</h4>
            <a href="/index.php">Inicio</a>
            <a href="/catalogo.php">Catálogo</a>
            <a href="/pedidos.php">Mis pedidos</a>
            <a href="/contacto.php">Contacto</a>
        </div>
    -->
        <div class="footer-section">
            <h4>Contacto</h4>
            <p><strong>Tel:
                <a href="https://wa.me/50251514848?text=Hola%20Ferretería%20Horeb,%20quiero%20más%20información"
                    target="_blank" title="WhatsApp" aria-label="WhatsApp">
                    +502 5151 4848
                    <img src="assets/iconos/WhatsApp.png" alt="WhatsApp" width="18" height="18" style="vertical-align: middle; margin-left: 5px;">
                </a>
                </strong>
        </div>

    </div>

    <div class="footer-bottom">
        <p>Desarrollado por | AFSOFT.</p>
        <p>&copy; <?= date("Y") ?> Ferretería Horeb | Todos los derechos reservados.</p>
    </div>
</footer>