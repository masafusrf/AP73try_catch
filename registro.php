<?php
// Ejercicio: El Validador de Registro (Sin Base de Datos)

// Objetivo: Diferenciar entre un error que lanza el motor de PHP y un error que decidimos nosotros (lógica de negocio).

// Enunciado: Crea un script registro.php que valide el registro de un usuario.

// Error Automático: Intentaremos realizar una operación matemática ilegal (división por cero) para simular un fallo de cálculo interno.
// Error Forzado: Si la contraseña tiene menos de 8 caracteres, lanzaremos manualmente una Exception.


    try {
        $fecha= new DateTime("formato inválido");
    } catch (Exception $e) {
        echo "Error con la fecha: " . $e->getMessage();
    }

    $pass="1234567";

    try {
        if (strlen($pass) < 8) {
            throw new Exception("La contraseña tiene menos de 8 caracteres.");
        }
        
        echo "Contraseña válida";

    } catch(Exception $e) {
        echo "Hubo un problema: " . $e->getMessage();
    }

    echo "Sigo con la marcha";

?>