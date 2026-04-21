<?php require 'verificar_sesion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🧠 Juego de Memoria</title>
    <link rel="stylesheet" href="estilos-juegos.css">
    <style>
        .estadisticas-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            padding: 20px;
            margin: 20px auto;
            max-width: 600px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .estadisticas-juego {
            flex: 1;
        }
        .estadisticas-juego h3 {
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 1.5em;
            text-align: center;
        }
        .estadisticas-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            text-align: center;
        }
        .estadistica-item {
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            padding: 10px;
        }
        .estadistica-valor {
            font-size: 2em;
            font-weight: bold;
            display: block;
        }
        .estadistica-label {
            font-size: 0.9em;
            opacity: 0.9;
        }
        .progreso-juego {
            margin-top: 15px;
            height: 10px;
            background: rgba(255,255,255,0.3);
            border-radius: 5px;
            overflow: hidden;
        }
        .barra-progreso {
            height: 100%;
            background: #4CAF50;
            width: 0%;
            transition: width 0.3s ease;
        }
        .cronometro {
            font-size: 2.5em;
            font-weight: bold;
            background: rgba(0,0,0,0.3);
            padding: 15px 25px;
            border-radius: 15px;
            margin-left: 20px;
            font-family: monospace;
        }
        .guardar-btn {
            background: linear-gradient(135deg, #00b09b, #96c93d);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 25px;
            font-size: 1.2em;
            font-weight: bold;
            cursor: pointer;
            margin: 20px auto;
            display: block;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            transition: transform 0.2s;
        }
        .guardar-btn:hover {
            transform: scale(1.05);
        }
        .back-button {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 60px;
            transition: transform 0.2s;
        }
        .back-button:hover {
            transform: scale(1.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🧠 Juego de Memoria</h1>
            <p class="subtitle">¡Encuentra todos los pares de cartas!</p>
            <?php echo "Bienvenido: " . htmlspecialchars($_SESSION['user_name']); ?>
        </header>
        
        <div class="juego-container">
            <!-- Estadísticas del juego -->
            <div class="estadisticas-container" id="estadisticas-memoria">
                <div class="estadisticas-juego">
                    <h3>Estadísticas del Juego</h3>
                    <div class="estadisticas-grid">
                        <div class="estadistica-item">
                            <span class="estadistica-valor" id="correctas-memoria">0</span>
                            <span class="estadistica-label">Aciertos</span>
                        </div>
                        <div class="estadistica-item">
                            <span class="estadistica-valor" id="incorrectas-memoria">0</span>
                            <span class="estadistica-label">Errores</span>
                        </div>
                        <div class="estadistica-item">
                            <span class="estadistica-valor" id="precision-memoria">0%</span>
                            <span class="estadistica-label">Precisión</span>
                        </div>
                    </div>
                    <div class="progreso-juego">
                        <div class="barra-progreso" id="progreso-memoria"></div>
                    </div>
                </div>
                <div class="cronometro" id="cronometro-memoria">00:00</div>
            </div>
            
            <div class="timer-container">
                Tiempo restante: <span id="timer-memoria" class="timer">02:00</span>
            </div>
            
            <div class="score-container">
                Puntuación: <span id="score-memoria" class="score">0</span>
            </div>
            
            <div class="difficulty">
                <label for="level">Dificultad:</label>
                <select id="level">
                    <option value="4">Fácil (4 pares)</option>
                    <option value="6" selected>Normal (6 pares)</option>
                    <option value="8">Difícil (8 pares)</option>
                </select>
            </div>
            
            <div class="controls">
                <button id="start-btn" class="game-btn">Comenzar Juego</button>
                <button id="reset-btn" class="game-btn">Reiniciar</button>
                <button onclick="window.location.href='Memoria513años.php'" class="back-button"> <span style="font-size: 60px;">⬅️ </span></button>
            </div>
            
            <div class="stats">
                <div>Movimientos: <span id="moves">0</span></div>
                <div>Pares encontrados: <span id="pairs">0</span></div>
            </div>
            
            <div class="memory-board" id="board"></div>
            
            <div id="game-over-memoria" class="game-over" style="display: none;">
                <h3>¡Juego Terminado! 🎉</h3>
                <p>Pares encontrados: <span id="final-pairs">0</span></p>
                <p>Tiempo utilizado: <span id="final-time-memoria">00:00</span></p>
                <p>Puntuación final: <span id="final-score-memoria">0</span></p>
            </div>
            
            <button onclick="finalizarJuego()" class="guardar-btn">Guardar y Salir</button>
        </div>
    </div>

    <script src="estadisticas.js"></script>
    <script>
        // Variables globales
        let currentGameTimer = null;
        let currentGameStartTime = null;
        let timeLeft = 120;
        let juegoCompletado = false;
        
        // Constantes para la base de datos
        const ID_JUEGO_MEMORIA = 10; // ID del juego de memoria según tu tabla
        const ID_NIVEL_5_13 = 1;
        
        const board = document.getElementById('board');
        const startBtn = document.getElementById('start-btn');
        const resetBtn = document.getElementById('reset-btn');
        const levelSelect = document.getElementById('level');
        const movesDisplay = document.getElementById('moves');
        const pairsDisplay = document.getElementById('pairs');
        
        let cards = [];
        let flippedCards = [];
        let matchedPairs = 0;
        let moves = 0;
        let totalPairs = 6;
        let gameStarted = false;
        
        const symbols = ['🐶', '🐱', '🐭', '🐹', '🐰', '🦊', '🐻', '🐼', 
                       '🍎', '🍌', '🍒', '🍓', '🍕', '🍦', '⚽', '🏀'];
        
        // Cargar estadísticas e inicializar
        cargarEstadisticas();
        iniciarCronometro('memoria');
        actualizarUIEstadisticas('memoria');
        
        startBtn.addEventListener('click', startGame);
        resetBtn.addEventListener('click', resetGame);
        
        // Función para finalizar el juego y guardar estadísticas
        async function finalizarJuego() {
            detenerCronometro('memoria');
            const tiempoSegundos = obtenerTiempoSegundos('memoria');
            
            await guardarEstadisticasEnBD('memoria', ID_JUEGO_MEMORIA, ID_NIVEL_5_13, tiempoSegundos);
            
            window.location.href = 'Memoria513años.php';
        }
        
        function startGame() {
            resetGame();
            totalPairs = parseInt(levelSelect.value);
            createBoard();
            gameStarted = true;
            initTimer();
            juegoCompletado = false;
        }
        
        function resetGame() {
            board.innerHTML = '';
            cards = [];
            flippedCards = [];
            matchedPairs = 0;
            moves = 0;
            gameStarted = false;
            timeLeft = 120;
            juegoCompletado = false;
            updateStats();
            document.getElementById('game-over-memoria').style.display = 'none';
            
            if (currentGameTimer) {
                clearInterval(currentGameTimer);
                currentGameTimer = null;
            }
            
            document.getElementById('timer-memoria').textContent = '02:00';
            document.getElementById('timer-memoria').style.backgroundColor = '';
            document.getElementById('score-memoria').textContent = '0';
        }
        
        function createBoard() {
            const selectedSymbols = symbols.slice(0, totalPairs);
            const gameSymbols = [...selectedSymbols, ...selectedSymbols];
            gameSymbols.sort(() => Math.random() - 0.5);
            
            const cols = totalPairs <= 4 ? 4 : Math.ceil(Math.sqrt(totalPairs * 2));
            board.style.gridTemplateColumns = `repeat(${cols}, 1fr)`;
            
            gameSymbols.forEach((symbol, index) => {
                const card = document.createElement('div');
                card.className = 'card';
                card.dataset.symbol = symbol;
                card.dataset.index = index;
                card.addEventListener('click', flipCard);
                board.appendChild(card);
                cards.push(card);
            });
        }
        
        function flipCard() {
            if (!gameStarted) return;
            if (this.classList.contains('flipped') || 
                this.classList.contains('matched') ||
                flippedCards.length >= 2) {
                return;
            }
            
            this.classList.add('flipped');
            this.textContent = this.dataset.symbol;
            flippedCards.push(this);
            
            if (flippedCards.length === 2) {
                moves++;
                updateStats();
                
                if (flippedCards[0].dataset.symbol === flippedCards[1].dataset.symbol) {
                    flippedCards.forEach(card => card.classList.add('matched'));
                    matchedPairs++;
                    updateStats();
                    updateScore();
                    
                    // Registrar acierto
                    actualizarEstadisticas('memoria', true);
                    
                    flippedCards = [];
                    
                    if (matchedPairs === totalPairs) {
                        setTimeout(() => endGame(true), 500);
                    }
                } else {
                    // Registrar error
                    actualizarEstadisticas('memoria', false);
                    
                    setTimeout(() => {
                        flippedCards.forEach(card => {
                            card.classList.remove('flipped');
                            card.textContent = '';
                        });
                        flippedCards = [];
                    }, 1000);
                }
            }
        }
        
        function updateStats() {
            movesDisplay.textContent = moves;
            pairsDisplay.textContent = `${matchedPairs} / ${totalPairs}`;
        }
        
        function updateScore() {
            const score = Math.round((matchedPairs / totalPairs) * 1000);
            document.getElementById('score-memoria').textContent = score;
        }
        
        function initTimer() {
            currentGameStartTime = new Date();
            const timerElement = document.getElementById('timer-memoria');
            
            currentGameTimer = setInterval(function() {
                timeLeft--;
                
                const minutes = Math.floor(timeLeft / 60);
                const seconds = timeLeft % 60;
                timerElement.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                
                if (timeLeft <= 30) {
                    timerElement.style.backgroundColor = 'var(--color-error)';
                }
                
                if (timeLeft <= 0) {
                    clearInterval(currentGameTimer);
                    endGame(false);
                }
            }, 1000);
        }
        
        function endGame(completed) {
            if (juegoCompletado) return;
            
            if (currentGameTimer) {
                clearInterval(currentGameTimer);
            }
            
            gameStarted = false;
            juegoCompletado = true;
            
            const endTime = new Date();
            const timeUsed = Math.floor((endTime - currentGameStartTime) / 1000);
            
            let score = Math.round((matchedPairs / totalPairs) * 1000);
            if (completed) score += 500;
            score = Math.max(score - timeUsed, 0);
            
            document.getElementById('final-pairs').textContent = `${matchedPairs}/${totalPairs}`;
            document.getElementById('final-time-memoria').textContent = formatTime(timeUsed);
            document.getElementById('final-score-memoria').textContent = score;
            document.getElementById('score-memoria').textContent = score;
            document.getElementById('game-over-memoria').style.display = 'block';
            
            // Guardar estadísticas automáticamente al terminar el juego
            setTimeout(() => {
                finalizarJuego();
            }, 3000);
        }
        
        function formatTime(seconds) {
            const minutes = Math.floor(seconds / 60);
            const remainingSeconds = seconds % 60;
            return `${minutes.toString().padStart(2, '0')}:${remainingSeconds.toString().padStart(2, '0')}`;
        }
        
        // Al salir de la página
        window.addEventListener('beforeunload', function() {
            if (gameStarted && !juegoCompletado) {
                detenerCronometro('memoria');
                const tiempoSegundos = obtenerTiempoSegundos('memoria');
                
                const stats = estadisticasJuegos['memoria'] || { correctas: 0, incorrectas: 0, precision: 0 };
                
                const datos = {
                    id_juego: ID_JUEGO_MEMORIA,
                    id_nivel: ID_NIVEL_5_13,
                    tiempototal: Math.round(tiempoSegundos),
                    aciertos: stats.correctas,
                    errores: stats.incorrectas,
                    porcentaje: stats.precision
                };
                
                navigator.sendBeacon('guardar_estadisticas.php', JSON.stringify(datos));
                
                incrementarVecesJugado('memoria');
            }
        });
    </script>
</body>
</html>