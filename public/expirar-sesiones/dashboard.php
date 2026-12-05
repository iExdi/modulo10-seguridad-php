<?php
require_once 'funciones_sesion.php';
verificarSesionActiva();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <h1>Dashboard</h1>
    <div id="temporizador" role="timer" aria-live="off">00:00</div> 
    
    <a href="./reporte.php">[Ir al Reporte]</a>

    <script>
        // Configuración del programador: tiempo inicial
        const MINUTOS_INICIALES = 1;
        const SEGUNDOS_INICIALES = 0;

        const elemento = document.getElementById("temporizador");
        const fin = Date.now() + (MINUTOS_INICIALES * 60 + SEGUNDOS_INICIALES) * 1000;

        function formatear(totalSegundos) 
        {
        const min = String(Math.floor(totalSegundos / 60)).padStart(2, "0");
        const seg = String(totalSegundos % 60).padStart(2, "0");
        return `${min}:${seg}`;
        }

        function actualizar() 
        {
        const restante = Math.max(0, Math.ceil((fin - Date.now()) / 1000));
        elemento.textContent = formatear(restante);
        if (restante === 0) clearInterval(intervalo);
        }

        const intervalo = setInterval(actualizar, 250);
        actualizar();
    </script>        
</body>
</html>
