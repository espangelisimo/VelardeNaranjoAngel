<?php
/**
 * Script básico de saludos para la práctica de phpDocumentor.
 * * Este archivo demuestra la comunicación básica entre funciones
 * mediante el uso de cadenas de texto.
 *
 * @author Ángel Velarde Naranjo <angel.velarde.naranjo@gmail.com>
 * @version 1.0
 */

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
    return "¡Hola " . $nombre . " ! Bienvenido.";
}

// Ejemplo de uso:
$usuario = obtenerNombre();
echo decirHola($usuario);
?>