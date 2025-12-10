<?php
// notas_evaluacion.php

// 1. (OPCIONAL pero RECOMENDADO): Activar visualización de errores para debug.
//    Si esto no está activo, un error de sintaxis causa pantalla en blanco.
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Inicializar variables
$name = $email = $comment = "";
$errors = [
    "name" => "",
    "email" => "",
    "comment" => "",
];
$success = "";

// Función para sanitizar salida
function esc($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// Procesar POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Trim inputs
    $name = isset($_POST['name']) ? trim($_POST['name']) : "";
    $email = isset($_POST['email']) ? trim($_POST['email']) : "";
    $comment = isset($_POST['comment']) ? trim($_POST['comment']) : "";

    // Validar campos vacíos
    if ($name === "") {
        $errors['name'] = "Falta llenar un campo: nombre.";
    }
    if ($email === "") {
        $errors['email'] = "Falta llenar un campo: correo.";
    }
    if ($comment === "") {
        $errors['comment'] = "Falta llenar un campo: comentario.";
    }

    // Si no hay error de vacío en email, validar formato Gmail
    if ($errors['email'] === "" && $email !== "") {
        // Validación estricta para @gmail.com (case-insensitive)
        if (!preg_match('/^[A-Za-z0-9._%+\-]+@gmail\.com$/i', $email)) {
            $errors['email'] = "Correo inválido. Debe ser una cuenta @gmail.com";
        }
    }

    // Si no hay errores -> éxito
    $hasError = false;
    foreach ($errors as $e) {
        if ($e !== "") { $hasError = true; break; }
    }

    if (!$hasError) {
        // Mensaje de éxito
        $success = "Formulario enviado exitosamente.";
        // Opcional: limpiar inputs para que el formulario se muestre vacío tras el éxito
        $name = $email = $comment = "";
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Notas - Primera Evaluación</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <style>
        body { font-family: Arial, sans-serif; background:#111; color:#eee; display:flex; align-items:center; justify-content:center; min-height:100vh; }
        .card { background:#141414; padding:20px; border-radius:8px; box-shadow:0 6px 18px rgba(0,0,0,0.6); width:100%; max-width:520px; }
        label { display:block; margin-top:12px; font-weight:600; }
        input[type="text"], input[type="email"], textarea { width:100%; padding:8px 10px; margin-top:6px; border-radius:6px; border:1px solid #333; background:#0f0f0f; color:#eee; }
        .error { color:#ff7b7b; font-size:0.9em; margin-top:6px; }
        .success { color:#7bff9b; font-weight:700; margin-bottom:10px; }
        button { margin-top:14px; padding:10px 18px; border:none; border-radius:6px; cursor:pointer; background:#5a9cff; color:#05204a; font-weight:700; }
        small.hint { color:#999; display:block; margin-top:6px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Notas - Primera Evaluación</h2>
        
        <?php if ($success): ?>
            <p class="success"><?php echo esc($success); ?></p>
        <?php endif; ?>
        
        <form method="POST" action="<?php echo esc($_SERVER["PHP_SELF"]); ?>">
            
            <label for="name">Nombre Completo:</label>
            <input type="text" id="name" name="name" value="<?php echo esc($name); ?>">
            <?php if ($errors['name']): ?>
                <div class="error"><?php echo esc($errors['name']); ?></div>
            <?php endif; ?>

            <label for="email">Correo (solo @gmail.com):</label>
            <input type="email" id="email" name="email" value="<?php echo esc($email); ?>">
            <?php if ($errors['email']): ?>
                <div class="error"><?php echo esc($errors['email']); ?></div>
            <?php endif; ?>
            
            <label for="comment">Comentario:</label>
            <textarea id="comment" name="comment"><?php echo esc($comment); ?></textarea>
            <?php if ($errors['comment']): ?>
                <div class="error"><?php echo esc($errors['comment']); ?></div>
            <?php endif; ?>

            <small class="hint">Todos los campos son obligatorios.</small>

            <button type="submit">Enviar Notas</button>
        </form>

    </div> </body> </html> ```

