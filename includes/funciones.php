<?php
// Funciones auxiliares
function limpiarInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function mostrarAlerta($mensaje, $tipo = 'info') {
    return "<div class='alert alert-{$tipo}'>{$mensaje}</div>";
}
?>