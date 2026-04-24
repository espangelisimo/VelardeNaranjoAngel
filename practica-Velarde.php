<?php
/**
 * Devuelve un nombre predefinido para usar en el sistema.
 *
 * @return string El nombre que se utilizará para el saludo.
 * @author Ángel Velarde NAranjo
 * @version 1.0
 */
function obtenerNombre() {
    return "Juan";
}

/**
 * Genera un mensaje de bienvenida sencillo.
 *
 * @param string $nombre El nombre de la persona a la que saludamos.
 * @return string El mensaje de saludo completo.
 * * @internal Nota: Se puede sustituir $nombre por 
 * cualquier otra palabra reconocible.
 */
function decirHola($nombre) {
	//Modificación, se añade los modales don/dña
    return "¡Hola don/dña " . $nombre . " ! Bienvenido.";
}

// Ejemplo de uso:
$usuario = obtenerNombre();
echo decirHola($usuario);
?>