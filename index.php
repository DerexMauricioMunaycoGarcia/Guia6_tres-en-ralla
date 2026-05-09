<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro Biométrico - TicTacToe</title>
    <style>
        body { background: #0f0f11; color: white; font-family: 'Syne', sans-serif; display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .scanner-container { width: 320px; height: 240px; border: 2px solid #2a5080; border-radius: 15px; overflow: hidden; position: relative; background: #000; }
        #video { width: 100%; height: 100%; object-fit: cover; }
        .input-group { margin-top: 20px; display: flex; flex-direction: column; gap: 10px; width: 320px; }
        input { padding: 12px; border-radius: 8px; border: 1px solid #2a5080; background: #1a1a1f; color: white; font-family: 'Space Mono', monospace; }
        .btn-access { padding: 14px; background: #1a3a5c; color: #60a8e8; border: 1px solid #2a5080; border-radius: 8px; cursor: pointer; font-weight: bold; }
        canvas { display: none; }
    </style>
</head>
<body>
    <h1>REGISTRO DE JUGADOR</h1>
    <div class="scanner-container">
        <video id="video" autoplay muted></video>
    </div>

    <div class="input-group">
        <input type="text" id="nombreUsuario" placeholder="INGRESA TU NOMBRE..." autocomplete="off">
        <button class="btn-access" onclick="registrarYEntrar()">ACEPTAR Y JUGAR</button>
    </div>
    
    <canvas id="canvas" width="320" height="240"></canvas>

    <script>
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const nombreInput = document.getElementById('nombreUsuario');

        navigator.mediaDevices.getUserMedia({ video: true })
            .then(stream => { video.srcObject = stream; });

        function registrarYEntrar() {
            const nombre = nombreInput.value.trim();
            if (!nombre) { alert("Por favor, ingresa tu nombre"); return; }

            // Capturar foto del video
            const context = canvas.getContext('2d');
            context.drawImage(video, 0, 0, 320, 240);
            const fotoData = canvas.toDataURL('image/jpeg');

            // Enviar datos al servidor
            fetch('validar.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `nombre=${encodeURIComponent(nombre)}&foto=${encodeURIComponent(fotoData)}`
            })
            .then(() => { window.location.href = 'juego.php'; });
        }
    </script>
</body>
</html>