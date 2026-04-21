<?php require 'verificar_sesion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🧠 Juego de Memoria</title>
    <link rel="stylesheet" href="estilos-juegos.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🧠 Juego de Memoria</h1>
            <p class="subtitle">¡Encuentra todos los pares de cartas!</p>
        </header>
        
        <div class="juego-container">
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
                 <button onclick="window.location.href='Memoria513años.php'" class="back-button"> <span  style="font-size: 60px;">⬅️ </span></button>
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
        </div>
    </div>

    <script>
        // Variables globales
        let currentGameTimer = null;
        let currentGameStartTime = null;
        let timeLeft = 120;
        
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
        
        startBtn.addEventListener('click', startGame);
        resetBtn.addEventListener('click', resetGame);
        
        function startGame() {
            resetGame();
            totalPairs = parseInt(levelSelect.value);
            createBoard();
            gameStarted = true;
            initTimer();
        }
        
        function resetGame() {
            board.innerHTML = '';
            cards = [];
            flippedCards = [];
            matchedPairs = 0;
            moves = 0;
            gameStarted = false;
            timeLeft = 120;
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
                    flippedCards = [];
                    updateScore();
                    
                    if (matchedPairs === totalPairs) {
                        setTimeout(() => endGame(true), 500);
                    }
                } else {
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
            if (currentGameTimer) {
                clearInterval(currentGameTimer);
            }
            
            gameStarted = false;
            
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
        }
        
        function formatTime(seconds) {
            const minutes = Math.floor(seconds / 60);
            const remainingSeconds = seconds % 60;
            return `${minutes.toString().padStart(2, '0')}:${remainingSeconds.toString().padStart(2, '0')}`;
        }
    </script>
</body>
</html>
