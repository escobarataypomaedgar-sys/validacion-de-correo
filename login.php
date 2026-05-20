<?php

// $_POST captura información enviada por método POST.
// $correo guarda el correo.
// $clave guarda la contraseña.

$correo = $_POST['correo'];
$clave  = $_POST['clave'];

echo "<h2>RESULTADO DE VALIDACIÓN</h2>";

//echo sirve para mostrar texto en pantalla.
//<h2> crea un título grande en HTML.

// Validar correo

// empty() verifica si el campo está vacío.
// Si no se escribió nada, muestra el mensaje.


if(empty($correo)){
    echo "El correo está vacío<br>";
} else if(filter_var($correo, FILTER_VALIDATE_EMAIL)){
    echo "Correo válido<br>";
} else {
    echo "Correo incorrecto<br>";
}

// filter_var() valida datos.
// FILTER_VALIDATE_EMAIL verifica si el correo tiene formato correcto.


// Validar longitud

// strlen() cuenta caracteres tenga mínimo 8 caracteres.

if(strlen($clave) < 8){
    echo "Mínimo 8 caracteres<br>";
} else {
    echo "Tiene 8 o más caracteres<br>";
}

// Validar mayúscula

// preg_match() busca patrones.
// [A-Z] busca letras mayúsculas.
// ! significa NO.


if(!preg_match('/[A-Z]/', $clave)){
    echo "Debe tener al menos 1 mayúscula<br>";
} else {
    echo "Tiene mayúscula<br>";
}

// Validar minúscula
if(!preg_match('/[a-z]/', $clave)){
    echo "Debe tener al menos 1 minúscula<br>";
} else {
    echo "Tiene minúscula<br>";
}

// Validar número
if(!preg_match('/[0-9]/', $clave)){
    echo "Debe tener al menos 1 número<br>";
} else {
    echo "Tiene número<br>";
}

// Validar símbolo
if(!preg_match('/[\W]/', $clave)){
    echo "Debe tener al menos 1 símbolo<br>";
} else {
    echo "Tiene símbolo<br>";
}

// Resultado final
if(
    filter_var($correo, FILTER_VALIDATE_EMAIL) &&
    strlen($clave) >= 8 &&
    preg_match('/[A-Z]/', $clave) &&
    preg_match('/[a-z]/', $clave) &&
    preg_match('/[0-9]/', $clave) &&
    preg_match('/[\W]/', $clave)
){
    echo "<br>REGISTRO CORRECTO";
} else {
    echo "<br>REGISTRO INCORRECTO";
}

/* Este bloque verifica todas las validaciones del correo y contraseña.

Usa && para unir las condiciones.

Valida:
- correo correcto
- mínimo 8 caracteres
- mayúscula
- minúscula
- número
- símbolo

Si todas las condiciones son verdaderas, muestra “REGISTRO CORRECTO”. Caso contrario, muestra “REGISTRO INCORRECTO”.

*/
