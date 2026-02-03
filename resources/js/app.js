import "./bootstrap";
import * as bootstrap from "bootstrap";
import "bootstrap/dist/css/bootstrap.min.css";

// Asegurarse de que Bootstrap esté disponible globalmente
window.bootstrap = bootstrap;

// Importar Popper.js necesario para los modales de Bootstrap
import "@popperjs/core";

// Importar FontAwesome
import "@fortawesome/fontawesome-free/css/all.css";

import Alpine from "alpinejs";
window.Alpine = Alpine;
Alpine.start();
