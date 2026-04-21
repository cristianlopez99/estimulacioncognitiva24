<?php require 'verificar_sesion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🧩 Sudoku para Niños</title>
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
        .sudoku-table {
            margin: 0 auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .sudoku-table td {
            border: 2px solid #333;
            padding: 0;
        }
        .sudoku-table td:nth-child(2) {
            border-right: 2px solid #333;
        }
        .sudoku-table tr:nth-child(2) td {
            border-bottom: 2px solid #333;
        }
        .sudoku-input {
            width: 60px;
            height: 60px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            border: none;
            outline: none;
        }
        .sudoku-input:focus {
            background-color: #e3f2fd;
        }
        .sudoku-input[readonly] {
            background-color: #ffeb99;
            font-weight: bold;
            color: #333;
        }
        .game-btn {
            margin: 10px;
            padding: 12px 24px;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🧩 Sudoku para Niños</h1>
            <p class="subtitle">¡Completa la cuadrícula con números del 1 al 4!</p>
            <?php echo "Bienvenido: " . htmlspecialchars($_SESSION['user_name']); ?>
        </header>
        
        <div class="juego-container">
            <!-- Estadísticas del juego -->
            <div class="estadisticas-container" id="estadisticas-sudoku">
                <div class="estadisticas-juego">
                    <h3>Estadísticas del Juego</h3>
                    <div class="estadisticas-grid">
                        <div class="estadistica-item">
                            <span class="estadistica-valor" id="correctas-sudoku">0</span>
                            <span class="estadistica-label">Aciertos</span>
                        </div>
                        <div class="estadistica-item">
                            <span class="estadistica-valor" id="incorrectas-sudoku">0</span>
                            <span class="estadistica-label">Errores</span>
                        </div>
                        <div class="estadistica-item">
                            <span class="estadistica-valor" id="precision-sudoku">0%</span>
                            <span class="estadistica-label">Precisión</span>
                        </div>
                    </div>
                    <div class="progreso-juego">
                        <div class="barra-progreso" id="progreso-sudoku"></div>
                    </div>
                </div>
                <div class="cronometro" id="cronometro-sudoku">00:00</div>
            </div>
            
            <div class="timer-container">
                Tiempo restante: <span id="timer-sudoku" class="timer">05:00</span>
            </div>
            
            <div class="score-container">
                Puntuación: <span id="score-sudoku" class="score">0</span>
            </div>
            
            <div class="instructions">
                <h3>¿Cómo jugar?</h3>
                <p>1️⃣ Completa la cuadrícula con números del 1 al 4.</p>
                <p>2️⃣ Cada número debe aparecer solo una vez en cada fila, columna y cuadro de 2x2.</p>
                <p>3️⃣ Usa los botones para verificar tu solución o reiniciar el juego.</p>
            </div>
            
            <div class="sudoku-container">
                <table class="sudoku-table" id="sudoku">
                    <tr>
                        <td><input type="text" class="sudoku-input" maxlength="1" pattern="[1-4]"></td>
                        <td><input type="text" class="sudoku-input" maxlength="1" pattern="[1-4]"></td>
                        <td><input type="text" class="sudoku-input" maxlength="1" pattern="[1-4]"></td>
                        <td><input type="text" class="sudoku-input" maxlength="1" pattern="[1-4]"></td>
                    </tr>
                    <tr>
                        <td><input type="text" class="sudoku-input" maxlength="1" pattern="[1-4]"></td>
                        <td><input type="text" class="sudoku-input" maxlength="1" pattern="[1-4]"></td>
                        <td><input type="text" class="sudoku-input" maxlength="1" pattern="[1-4]"></td>
                        <td><input type="text" class="sudoku-input" maxlength="1" pattern="[1-4]"></td>
                    </tr>
                    <tr>
                        <td><input type="text" class="sudoku-input" maxlength="1" pattern="[1-4]"></td>
                        <td><input type="text" class="sudoku-input" maxlength="1" pattern="[1-4]"></td>
                        <td><input type="text" class="sudoku-input" maxlength="1" pattern="[1-4]"></td>
                        <td><input type="text" class="sudoku-input" maxlength="1" pattern="[1-4]"></td>
                    </tr>
                    <tr>
                        <td><input type="text" class="sudoku-input" maxlength="1" pattern="[1-4]"></td>
                        <td><input type="text" class="sudoku-input" maxlength="1" pattern="[1-4]"></td>
                        <td><input type="text" class="sudoku-input" maxlength="1" pattern="[1-4]"></td>
                        <td><input type="text" class="sudoku-input" maxlength="1" pattern="[1-4]"></td>
                    </tr>
                </table>
            </div>
            
            <div class="controls">
                <button onclick="checkSolution()" class="game-btn">Verificar solución</button>
                <button onclick="resetSudoku()" class="game-btn">Reiniciar juego</button>
                <button onclick="window.location.href='Memoria513años.php'" class="back-button"> <span  style="font-size: 60px;">⬅️ </span></button>
            </div>
            
            <div id="game-over-sudoku" class="game-over" style="display: none;">
                <h3>¡Juego Terminado! 🎉</h3>
                <p>Tiempo utilizado: <span id="final-time-sudoku">00:00</span></p>
                <p>Puntuación final: <span id="final-score-sudoku">0</span></p>
            </div>
            
            <button onclick="finalizarJuego()" class="guardar-btn">Guardar y Salir</button>
        </div>
    </div>

    <script src="estadisticas.js"></script>
    <script>
        let currentGameTimer = null;
        let currentGameStartTime = null;
        let timeLeft = 300; // 5 minutos
        let juegoCompletado = false;
        
        // Constantes para la base de datos
        const ID_JUEGO_SUDOKU = 11; // ID del juego sudoku según tu tabla
        const ID_NIVEL_5_13 = 1;
        
        // Variables para estadísticas
        let aciertosSudoku = 0;
        let erroresSudoku = 0;
        
        // Cargar estadísticas e inicializar
        cargarEstadisticas();
        iniciarCronometro('sudoku');
        actualizarUIEstadisticas('sudoku');
        
        // Inicializar el juego al cargar
        window.addEventListener('DOMContentLoaded', initSudokuGame);
        
        // Función para finalizar el juego y guardar estadísticas
        async function finalizarJuego() {
            detenerCronometro('sudoku');
            const tiempoSegundos = obtenerTiempoSegundos('sudoku');
            
            await guardarEstadisticasEnBD('sudoku', ID_JUEGO_SUDOKU, ID_NIVEL_5_13, tiempoSegundos);
            
            window.location.href = 'Memoria513años.php';
        }
        
        function initSudokuGame() {
            const cells = document.querySelectorAll('#sudoku input');
            cells.forEach(cell => cell.value = '');
            
            // Sudoku 4x4 prellenado
            const presetValues = [
                [1, '', '', ''],
                ['', '', 2, ''],
                ['', 3, '', ''],
                ['', '', '', 4]
            ];
            
            for (let i = 0; i < 4; i++) {
                for (let j = 0; j < 4; j++) {
                    if (presetValues[i][j] !== '') {
                        const cellIndex = i * 4 + j;
                        cells[cellIndex].value = presetValues[i][j];
                        cells[cellIndex].readOnly = true;
                        cells[cellIndex].style.backgroundColor = '#ffeb99';
                    } else {
                        cells[i * 4 + j].readOnly = false;
                        cells[i * 4 + j].style.backgroundColor = '';
                    }
                }
            }
            
            cells.forEach(cell => {
                cell.removeEventListener('input', handleSudokuInput);
                cell.addEventListener('input', handleSudokuInput);
            });
            
            updateSudokuScore();
            initTimer();
            juegoCompletado = false;
            aciertosSudoku = 0;
            erroresSudoku = 0;
        }
        
        function handleSudokuInput(e) {
            const input = e.target;
            const oldValue = input.dataset.lastValue || '';
            const newValue = input.value.replace(/[^1-4]/g, '');
            
            input.value = newValue;
            
            // Si cambió el valor
            if (oldValue !== newValue) {
                if (newValue) {
                    // Verificar si el número es válido en esta posición
                    if (isValidMove(getCellPosition(input), newValue)) {
                        aciertosSudoku++;
                        actualizarEstadisticas('sudoku', true);
                    } else {
                        erroresSudoku++;
                        actualizarEstadisticas('sudoku', false);
                        // Marcar temporalmente como error
                        input.style.backgroundColor = '#ffcdd2';
                        setTimeout(() => {
                            if (!input.readOnly) {
                                input.style.backgroundColor = '';
                            }
                        }, 500);
                    }
                }
                input.dataset.lastValue = newValue;
            }
            
            updateSudokuScore();
        }
        
        function getCellPosition(cell) {
            const cells = document.querySelectorAll('#sudoku input');
            const index = Array.from(cells).indexOf(cell);
            return {
                row: Math.floor(index / 4),
                col: index % 4
            };
        }
        
        function isValidMove(pos, value) {
            const cells = document.querySelectorAll('#sudoku input');
            
            // Verificar fila
            for (let col = 0; col < 4; col++) {
                if (col !== pos.col) {
                    const cell = cells[pos.row * 4 + col];
                    if (cell.value === value) return false;
                }
            }
            
            // Verificar columna
            for (let row = 0; row < 4; row++) {
                if (row !== pos.row) {
                    const cell = cells[row * 4 + pos.col];
                    if (cell.value === value) return false;
                }
            }
            
            // Verificar cuadro 2x2
            const boxRow = Math.floor(pos.row / 2);
            const boxCol = Math.floor(pos.col / 2);
            for (let i = 0; i < 2; i++) {
                for (let j = 0; j < 2; j++) {
                    const row = boxRow * 2 + i;
                    const col = boxCol * 2 + j;
                    if (row !== pos.row || col !== pos.col) {
                        const cell = cells[row * 4 + col];
                        if (cell.value === value) return false;
                    }
                }
            }
            
            return true;
        }
        
        function updateSudokuScore() {
            const cells = document.querySelectorAll('#sudoku input');
            let filledCells = 0;
            cells.forEach(cell => {
                if (cell.value) filledCells++;
            });
            
            const score = Math.round((filledCells / 16) * 1000);
            document.getElementById('score-sudoku').textContent = score;
            
            // Actualizar barra de progreso
            const progreso = (filledCells / 16) * 100;
            document.getElementById('progreso-sudoku').style.width = progreso + '%';
        }
        
        function checkSolution() {
            const cells = document.querySelectorAll('#sudoku input');
            let isValid = true;
            let errorMessage = '';
            
            // Verificar filas
            for (let i = 0; i < 4; i++) {
                const row = [];
                for (let j = 0; j < 4; j++) {
                    const cellIndex = i * 4 + j;
                    if (cells[cellIndex].value) row.push(cells[cellIndex].value);
                }
                if (new Set(row).size !== row.length) {
                    errorMessage = `¡Hay números repetidos en la fila ${i+1}!`;
                    isValid = false;
                    break;
                }
            }
            
            // Verificar columnas
            if (isValid) {
                for (let j = 0; j < 4; j++) {
                    const col = [];
                    for (let i = 0; i < 4; i++) {
                        const cellIndex = i * 4 + j;
                        if (cells[cellIndex].value) col.push(cells[cellIndex].value);
                    }
                    if (new Set(col).size !== col.length) {
                        errorMessage = `¡Hay números repetidos en la columna ${j+1}!`;
                        isValid = false;
                        break;
                    }
                }
            }
            
            // Verificar cuadros 2x2
            if (isValid) {
                for (let boxRow = 0; boxRow < 2; boxRow++) {
                    for (let boxCol = 0; boxCol < 2; boxCol++) {
                        const box = [];
                        for (let i = 0; i < 2; i++) {
                            for (let j = 0; j < 2; j++) {
                                const cellIndex = (boxRow * 2 + i) * 4 + (boxCol * 2 + j);
                                if (cells[cellIndex].value) box.push(cells[cellIndex].value);
                            }
                        }
                        if (new Set(box).size !== box.length) {
                            errorMessage = `¡Hay números repetidos en el cuadro ${boxRow*2 + boxCol + 1}!`;
                            isValid = false;
                            break;
                        }
                    }
                    if (!isValid) break;
                }
            }
            
            if (!isValid) {
                alert(errorMessage);
                erroresSudoku++;
                actualizarEstadisticas('sudoku', false);
                return;
            }
            
            // Verificar si está completo
            let isComplete = true;
            cells.forEach(cell => {
                if (!cell.value) isComplete = false;
            });
            
            if (isComplete) {
                alert('¡Felicidades! 🎉 Has resuelto el sudoku correctamente.');
                aciertosSudoku += 5; // Bonus por completar
                for (let i = 0; i < 5; i++) {
                    actualizarEstadisticas('sudoku', true);
                }
                endGame(true);
            } else {
                alert('La solución es correcta hasta ahora, pero el sudoku no está completo.');
                aciertosSudoku++;
                actualizarEstadisticas('sudoku', true);
            }
        }
        
        function resetSudoku() {
            if (currentGameTimer) {
                clearInterval(currentGameTimer);
            }
            document.getElementById('game-over-sudoku').style.display = 'none';
            timeLeft = 300;
            document.getElementById('timer-sudoku').textContent = '05:00';
            document.getElementById('timer-sudoku').style.backgroundColor = '';
            document.getElementById('score-sudoku').textContent = '0';
            document.getElementById('progreso-sudoku').style.width = '0%';
            juegoCompletado = false;
            aciertosSudoku = 0;
            erroresSudoku = 0;
            initSudokuGame();
        }
        
        function initTimer() {
            currentGameStartTime = new Date();
            const timerElement = document.getElementById('timer-sudoku');
            
            if (currentGameTimer) {
                clearInterval(currentGameTimer);
            }
            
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
            
            juegoCompletado = true;
            
            const endTime = new Date();
            const timeUsed = Math.floor((endTime - currentGameStartTime) / 1000);
            
            const cells = document.querySelectorAll('#sudoku input');
            let filledCells = 0;
            cells.forEach(cell => {
                if (cell.value) filledCells++;
            });
            
            let score = Math.round((filledCells / 16) * 1000);
            if (completed) score += 500;
            score = Math.max(score - timeUsed, 0);
            
            document.getElementById('final-time-sudoku').textContent = formatTime(timeUsed);
            document.getElementById('final-score-sudoku').textContent = score;
            document.getElementById('score-sudoku').textContent = score;
            document.getElementById('game-over-sudoku').style.display = 'block';
            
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
            if (!juegoCompletado) {
                detenerCronometro('sudoku');
                const tiempoSegundos = obtenerTiempoSegundos('sudoku');
                
                const stats = estadisticasJuegos['sudoku'] || { correctas: 0, incorrectas: 0, precision: 0 };
                
                const datos = {
                    id_juego: ID_JUEGO_SUDOKU,
                    id_nivel: ID_NIVEL_5_13,
                    tiempototal: Math.round(tiempoSegundos),
                    aciertos: stats.correctas,
                    errores: stats.incorrectas,
                    porcentaje: stats.precision
                };
                
                navigator.sendBeacon('guardar_estadisticas.php', JSON.stringify(datos));
                
                incrementarVecesJugado('sudoku');
            }
        });
    </script>
</body>
</html>