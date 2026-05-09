<?php
session_start();
$nombre_jugador = isset($_SESSION['usuario_nombre']) ? strtoupper($_SESSION['usuario_nombre']) : 'INVITADO';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tic-Tac-Toe AI | Alpha-Beta</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=Space+Mono&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0a0a0c;
            --card: #121217;
            --accent: #60a8e8;
            --accent-glow: rgba(96, 168, 232, 0.3);
            --text: #f8f9fa;
            --text-dim: #94a3b8;
            --border: #27272a;
            --danger: #ff5f5f;
            --danger-glow: rgba(255, 95, 95, 0.2);
            --success: #4ade80;
        }

        body { 
            background-color: var(--bg); 
            color: var(--text); 
            font-family: 'Inter', sans-serif; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            margin: 0;
            background-image: radial-gradient(circle at 50% 50%, #1a1a2e 0%, #0a0a0c 100%);
        }

        .container { 
            display: flex; 
            gap: 40px; 
            max-width: 1100px; 
            padding: 30px; 
            align-items: flex-start;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        /* SECCIÓN IZQUIERDA: JUEGO */
        .game-side { flex: 1; }
        
        h1 { 
            font-family: 'Syne', sans-serif;
            font-size: 56px; 
            margin: 0 0 5px 0; 
            letter-spacing: -2px;
            background: linear-gradient(90deg, #fff, var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .subtitle {
            color: var(--text-dim);
            font-family: 'Space Mono', monospace;
            font-size: 13px;
            margin-bottom: 30px;
            display: block;
        }

        /* SCOREBOARD */
        .scoreboard { 
            display: grid; 
            grid-template-columns: repeat(3, 1fr); 
            gap: 15px; 
            margin-bottom: 30px; 
        }
        
        .score-box { 
            background: var(--card); 
            border: 1px solid var(--border); 
            padding: 20px; 
            border-radius: 16px; 
            text-align: center;
            transition: transform 0.3s ease;
        }
        
        .score-box:hover { transform: translateY(-5px); border-color: var(--accent); }

        .score-label { 
            font-family: 'Space Mono', monospace; 
            font-size: 11px; 
            color: var(--text-dim); 
            text-transform: uppercase; 
            display: block; 
            margin-bottom: 8px; 
        }

        .score-number { 
            font-family: 'Syne', sans-serif;
            font-size: 32px; 
            font-weight: 800; 
            margin: 0; 
        }
        
        .text-accent { color: var(--accent); text-shadow: 0 0 15px var(--accent-glow); }
        .text-danger { color: var(--danger); text-shadow: 0 0 15px var(--danger-glow); }

        /* TABLERO */
        .board { 
            display: grid; 
            grid-template-columns: repeat(3, 1fr); 
            gap: 15px; 
            background: rgba(255, 255, 255, 0.03); 
            padding: 20px; 
            border-radius: 24px; 
            border: 1px solid var(--border);
            margin-bottom: 25px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        .cell { 
            width: 110px; 
            height: 110px; 
            background: var(--card); 
            border: 1px solid var(--border);
            border-radius: 16px; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            font-size: 48px; 
            cursor: pointer; 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
            font-family: 'Syne', sans-serif;
            font-weight: 800; 
        }

        .cell:hover:not(.occupied) { 
            background: #1e1e26; 
            border-color: var(--accent);
            transform: scale(1.05);
            box-shadow: 0 0 20px rgba(96, 168, 232, 0.1);
        }

        .cell.occupied { cursor: not-allowed; }
        .cell.x { color: var(--accent); text-shadow: 0 0 20px var(--accent-glow); }
        .cell.o { color: var(--danger); text-shadow: 0 0 20px var(--danger-glow); }

        /* SECCIÓN DERECHA: STATS */
        .stats-side { width: 380px; }

        .player-profile { 
            background: linear-gradient(135deg, rgba(26, 26, 31, 0.9), rgba(15, 15, 17, 0.9)); 
            border: 1px solid var(--border); 
            border-radius: 20px; 
            padding: 20px; 
            margin-bottom: 20px; 
            display: flex; 
            align-items: center; 
            gap: 18px; 
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(10px); 
        }

        .player-photo { 
            width: 70px; 
            height: 70px; 
            border-radius: 50%; 
            border: 3px solid var(--accent); 
            object-fit: cover;
            padding: 3px;
            background: var(--bg);
        }

        .badge { 
            font-family: 'Space Mono', monospace; 
            font-size: 10px; 
            color: var(--success); 
            background: rgba(74, 222, 128, 0.1);
            padding: 4px 10px;
            border-radius: 20px;
            letter-spacing: 1px; 
            margin-bottom: 8px; 
            display: inline-block;
        }

        .player-name { font-family: 'Syne'; font-size: 22px; font-weight: 800; text-transform: uppercase; }

        .card { 
            background: var(--card); 
            border: 1px solid var(--border); 
            border-radius: 20px; 
            padding: 24px; 
            margin-bottom: 20px; 
        }

        .card-title { 
            font-family: 'Space Mono', monospace; 
            font-size: 12px; 
            color: var(--accent); 
            margin-bottom: 20px; 
            text-transform: uppercase;
            letter-spacing: 2px;
            border-bottom: 1px solid var(--border);
            padding-bottom: 10px;
        }

        .metric-row { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 15px; }
        .metric-label { color: var(--text-dim); }
        .metric-value { color: var(--success); font-family: 'Space Mono', monospace; font-weight: 600; }

        .log-container { 
            height: 180px; 
            overflow-y: auto; 
            font-family: 'Space Mono', monospace; 
            font-size: 12px; 
            color: var(--text-dim); 
            padding-right: 10px;
        }

        .log-container::-webkit-scrollbar { width: 4px; }
        .log-container::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }

        .log-entry { margin-bottom: 8px; border-left: 2px solid var(--border); padding-left: 10px; }
        .log-time { color: var(--accent); margin-right: 5px; }

        button { 
            background: var(--card); 
            color: white; 
            border: 1px solid var(--border); 
            padding: 16px; 
            border-radius: 14px; 
            cursor: pointer; 
            font-family: 'Syne'; 
            font-size: 14px;
            font-weight: 700; 
            width: 100%; 
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        button:hover { 
            background: white; 
            color: var(--bg); 
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(255,255,255,0.1);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="game-side">
        <h1>Tic-Tac-Toe AI</h1>
        <span class="subtitle">// ALGORITHM: MINIMAX + ALPHA-BETA PRUNING</span>
        
        <div class="scoreboard">
            <div class="score-box">
                <span class="score-label">USER_X</span>
                <p class="score-number text-accent" id="score-humano">0</p>
            </div>
            <div class="score-box">
                <span class="score-label">DRAW</span>
                <p class="score-number" id="score-empate">0</p>
            </div>
            <div class="score-box">
                <span class="score-label">CPU_O</span>
                <p class="score-number text-danger" id="score-ia">0</p>
            </div>
        </div>

        <div class="board" id="board">
            <?php for($i=0; $i<9; $i++): ?>
                <div class="cell" onclick="hacerMovimiento(<?php echo $i; ?>)" id="cell-<?php echo $i; ?>"></div>
            <?php endfor; ?>
        </div>

        <button onclick="reiniciarTablero()">Reiniciar Terminal</button>
    </div>

    <div class="stats-side">
        <div class="player-profile">
            <img src="jugador_actual.jpg?t=<?php echo time(); ?>" class="player-photo" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo $nombre_jugador; ?>&background=0D0D0D&color=60a8e8'">
            <div class="player-info">
                <span class="badge">BIOMETRY_OK</span>
                <span class="player-name"><?php echo $nombre_jugador; ?></span>
            </div>
        </div>

        <div class="card">
            <div class="card-title">Neural Metrics</div>
            <div class="metric-row"><span class="metric-label">Nodes Explored</span><span class="metric-value" id="metric-nodos">0</span></div>
            <div class="metric-row"><span class="metric-label">Pruning Count</span><span class="metric-value" id="metric-podas">0</span></div>
            <div class="metric-row"><span class="metric-label">Inference Time</span><span class="metric-value" id="metric-tiempo">0.00 ms</span></div>
        </div>

        <div class="card">
            <div class="card-title">System Log</div>
            <div class="log-container" id="log">
                <div class="log-entry"><span class="log-time">[SYS]</span> Session initiated: <?php echo $nombre_jugador; ?></div>
            </div>
        </div>
    </div>
</div>

<script>
    /* TU LÓGICA ORIGINAL SIN CAMBIOS */
    let tablero = Array(9).fill(' ');
    let juegoActivo = true;
    
    let marcador = JSON.parse(sessionStorage.getItem('marcador')) || { humano: 0, empate: 0, ia: 0 };
    actualizarVistaMarcador();

    async function hacerMovimiento(idx) {
        if (!juegoActivo || tablero[idx] !== ' ') return;

        marcarCelda(idx, 'X');
        tablero[idx] = 'X';

        if (verificarGanador('X')) {
            marcador.humano++;
            finalizar("¡Ganaste, " + "<?php echo $nombre_jugador; ?>!");
            return;
        }
        
        if (tablero.every(c => c !== ' ')) {
            marcador.empate++;
            finalizar("Es un empate.");
            return;
        }

        try {
            const params = new URLSearchParams();
            params.append('tablero', JSON.stringify(tablero));
            params.append('accion', 'ia_move');

            const response = await fetch('validar.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: params.toString()
            });

            const textoRespuesta = await response.text();
            let data;
            
            try {
                data = JSON.parse(textoRespuesta);
            } catch (e) {
                console.error("La IA devolvió algo que no es JSON:", textoRespuesta);
                agregarLog("Error técnico: Respuesta inválida.");
                return;
            }

            if (data.mov !== undefined && data.mov !== -1) {
                marcarCelda(data.mov, 'O');
                tablero[data.mov] = 'O';
                
                document.getElementById('metric-nodos').innerText = data.nodos || 0;
                document.getElementById('metric-podas').innerText = data.podas || 0;
                document.getElementById('metric-tiempo').innerText = (data.tiempo ? data.tiempo.toFixed(2) : "0.00") + " ms";
                
                agregarLog(`IA ejecutó movimiento en celda ${data.mov}`);

                if (verificarGanador('O')) {
                    marcador.ia++;
                    finalizar("La IA ha ganado.");
                } else if (tablero.every(c => c !== ' ')) {
                    marcador.empate++;
                    finalizar("Es un empate.");
                }
            }
        } catch (e) {
            console.error("Error de conexión:", e);
        }
    }

    function marcarCelda(idx, jugador) {
        const cell = document.getElementById(`cell-${idx}`);
        cell.innerText = jugador;
        cell.classList.add(jugador.toLowerCase(), 'occupied');
    }

    function actualizarVistaMarcador() {
        document.getElementById('score-humano').innerText = marcador.humano;
        document.getElementById('score-empate').innerText = marcador.empate;
        document.getElementById('score-ia').innerText = marcador.ia;
        sessionStorage.setItem('marcador', JSON.stringify(marcador));
    }

    function agregarLog(msg) {
        const log = document.getElementById('log');
        log.innerHTML += `<div class="log-entry"><span class="log-time">[IA]</span> ${msg}</div>`;
        log.scrollTop = log.scrollHeight;
    }

    function finalizar(msg) {
        juegoActivo = false;
        actualizarVistaMarcador();
        agregarLog(msg);
        setTimeout(() => alert(msg), 100);
    }

    function verificarGanador(j) {
        const win = [[0,1,2],[3,4,5],[6,7,8],[0,3,6],[1,4,7],[2,5,8],[0,4,8],[2,4,6]];
        return win.some(line => line.every(i => tablero[i] === j));
    }

    function reiniciarTablero() {
        tablero = Array(9).fill(' ');
        juegoActivo = true;
        document.querySelectorAll('.cell').forEach(c => {
            c.innerText = '';
            c.classList.remove('x', 'o', 'occupied');
        });
        agregarLog("Tablero reiniciado.");
    }
</script>

</body>
</html>