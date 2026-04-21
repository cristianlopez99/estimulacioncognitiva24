<?php require 'verificar_sesion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🧩 Sudoku para Niños</title>
    <link rel="stylesheet" href="estilos-juegos.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🧩 Sudoku para Niños</h1>
            <p class="subtitle">¡Completa la cuadrícula con números del 1 al 4!</p>
        </header>
        
        <div class="juego-container">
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
            </div>
            
            <div id="game-over-sudoku" class="game-over" style="display: none;">
                <h3>¡Juego Terminado! 🎉</h3>
                <p>Tiempo utilizado: <span id="final-time-sudoku">00:00</span></p>
                <p>Puntuación final: <span id="final-score-sudoku">0</span></p>
            </div>
        </div>
    </div>

    <script>
        let currentGameTimer = null;
        let currentGameStartTime = null;
        let timeLeft = 300; // 5 minutos
        
        // Inicializar el juego al cargar
        window.addEventListener('DOMContentLoaded', initSudokuGame);
        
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
                    }
                }
            }
            
            cells.forEach(cell => {
                cell.addEventListener('input', function() {
                    this.value = this.value.replace(/[^1-4]/g, '');
                    updateSudokuScore();
                });
            });
            
            initTimer();
        }
        
        function updateSudokuScore() {
            const cells = document.querySelectorAll('#sudoku input');
            let filledCells = 0;
            cells.forEach(cell => {
                if (cell.value) filledCells++;
            });
            
            const score = Math.round((filledCells / 16) * 1000);
            document.getElementById('score-sudoku').textContent = score;
        }
        
        function checkSolution() {
            const cells = document.querySelectorAll('#sudoku input');
            let isValid = true;
            
            // Verificar filas
            for (let i = 0; i < 4; i++) {
                const row = [];
                for (let j = 0; j < 4; j++) {
                    const cellIndex = i * 4 + j;
                    if (cells[cellIndex].value) row.push(cells[cellIndex].value);
                }
                if (new Set(row).size !== row.length) {
                    alert(`¡Hay números repetidos en la fila ${i+1}!`);
                    return;
                }
            }
            
            // Verificar columnas
            for (let j = 0; j < 4; j++) {
                const col = [];
                for (let i = 0; i < 4; i++) {
                    const cellIndex = i * 4 + j;
                    if (cells[cellIndex].value) col.push(cells[cellIndex].value);
                }
                if (new Set(col).size !== col.length) {
                    alert(`¡Hay números repetidos en la columna ${j+1}!`);
                    return;
                }
            }
            
            // Verificar cuadros 2x2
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
                        alert(`¡Hay números repetidos en el cuadro ${boxRow*2 + boxCol + 1}!`);
                        return;
                    }
                }
            }
            
            // Verificar si está completo
            let isComplete = true;
            cells.forEach(cell => {
                if (!cell.value) isComplete = false;
            });
            
            if (isComplete) {
                alert('¡Felicidades! 🎉 Has resuelto el sudoku correctamente.');
                endGame(true);
            } else {
                alert('La solución es correcta hasta ahora, pero el sudoku no está completo.');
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
            if (currentGameTimer) {
                clearInterval(currentGameTimer);
            }
            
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
        }
        
        function formatTime(seconds) {
            const minutes = Math.floor(seconds / 60);
            const remainingSeconds = seconds % 60;
            return `${minutes.toString().padStart(2, '0')}:${remainingSeconds.toString().padStart(2, '0')}`;
        }
    </script>
</body>
</html>
