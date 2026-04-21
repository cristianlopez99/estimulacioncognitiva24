<?php require 'verificar_sesion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🍎 Adivina la Comida</title>
    <link rel="stylesheet" href="estilos-juegos.css">
</head>
<body>
    <div class="container">
        
        <header>
            <h1>🍎 Adivina la Comida</h1>
            <p class="subtitle">¡Ayuda a los animales a encontrar su comida favorita!</p>
        </header>
        
        <div class="juego-container">
            <div class="timer-container">
                Tiempo restante: <span id="timer-adivina" class="timer">03:00</span>
            </div>
            
            <div class="score-container">
                Puntuación: <span id="score-adivina" class="score">0</span>
            </div>
            
            <div class="animal-container">
                <div id="animal" class="animal-image">🐵</div>
                <div id="animal-name" style="font-size: 1.5rem; font-weight: bold; margin-top: 10px;">Abu el Monito</div>
            </div>
            
            <div id="feedback" class="feedback">Toca la comida que le gusta</div>
            
            <div class="progress-container">
                <div id="progress" class="progress-bar"></div>
            </div>
            
            <div class="puzzle-container" id="options-container">
                <!-- Las opciones se generarán dinámicamente -->
            </div>
            
            <div id="game-over-adivina" class="game-over" style="display: none;">
                <h3>¡Juego Terminado! 🎉</h3>
                <p>Aciertos: <span id="final-aciertos-adivina">0</span>/<span id="total-animales-adivina">0</span></p>
                <p>Tiempo utilizado: <span id="final-time-adivina">00:00</span></p>
                <p>Puntuación final: <span id="final-score-adivina">0</span></p>
            </div>
            <button onclick="window.location.href='Memoria513años.php'" class="back-button"> <span  style="font-size: 60px;">⬅️ </span></button>
            </div>
            
            <div id="victory" class="victory-overlay">
                <div id="victory-text" class="victory-text">¡Correcto! 🎉</div>
                <div id="next-button" class="game-btn" style="margin-top: 20px; background-color: var(--color-blanco); color: var(--color-primario);">Siguiente Animal</div>
                
            </div>
        </div>
    </div>

    <script>
        
        let currentGameTimer = null;
        let currentGameStartTime = null;
        let timeLeft = 180; // 3 minutos
        
        // Base de datos de animales y sus comidas favoritas
        const animals = [
            { emoji: "🐵", name: "Abu el Monito", food: "🍌", options: ["🍌", "🍕", "🌭", "🍎"] },
            { emoji: "🐱", name: "El Gato", food: "🐟", options: ["🥛", "🐟", "🍖", "🥕"] },
            { emoji: "🦁", name: "El León", food: "🍖", options: ["🍖", "🥗", "🍓", "🍞"] },
            { emoji: "🐰", name: "El Conejo", food: "🥕", options: ["🥕", "🍔", "🍩", "🍕"] },
            { emoji: "🐶", name: "El Perro", food: "🦴", options: ["🦴", "🍎", "🍿", "🥦"] },
            { emoji: "🦎", name: "La Iguana", food: "🥬", options: ["🥬", "🍔", "🍫", "🍪"] }
            
            
        ];

        let currentAnimal = 0;
        let score = 0;
        const totalAnimals = animals.length;
        
        // Inicializar el juego al cargar
        window.addEventListener('DOMContentLoaded', function() {
            initGame();
            initTimer();
            document.getElementById('next-button').addEventListener('click', nextAnimal);
        });
        
        function initGame() {
            const animal = animals[currentAnimal];
            document.getElementById('animal').textContent = animal.emoji;
            document.getElementById('animal-name').textContent = animal.name;
            document.getElementById('feedback').textContent = "Toca la comida que le gusta";
            
            // Mezclar opciones
            const shuffledOptions = [...animal.options].sort(() => Math.random() - 0.5);
            
            // Generar botones de opciones
            const optionsContainer = document.getElementById('options-container');
            optionsContainer.innerHTML = '';
            
            shuffledOptions.forEach((option, index) => {
                const piece = document.createElement('div');
                piece.className = 'puzzle-piece';
                piece.dataset.food = option;
                piece.textContent = option;
                piece.addEventListener('click', handleChoice);
                optionsContainer.appendChild(piece);
            });
            
            // Actualizar progreso
            document.getElementById('progress').style.width = `${(currentAnimal / totalAnimals) * 100}%`;
            
            // Actualizar puntuación
            document.getElementById('score-adivina').textContent = score * 100;
        }
        
        function handleChoice(event) {
            const selectedFood = this.dataset.food;
            const correctFood = animals[currentAnimal].food;
            
            // Deshabilitar todos los botones
            document.querySelectorAll('.puzzle-piece').forEach(piece => {
                piece.style.pointerEvents = 'none';
                if (piece.dataset.food === correctFood) {
                    piece.classList.add('correct');
                } else if (piece === this && selectedFood !== correctFood) {
                    piece.classList.add('incorrect');
                    
                }
            });
            
            if (selectedFood === correctFood) {
                // Correcto
                score++;
                document.getElementById('feedback').textContent = "¡Correcto! " + getRandomCompliment();
                document.getElementById('score-adivina').textContent = score * 100;
                
                // Mostrar victoria
                setTimeout(() => {
                    document.getElementById('victory').style.display = 'flex';
                    createFloatingFood(correctFood);
                }, 1000);
            } else {
                // Incorrecto
                document.getElementById('feedback').textContent = "¡Oops! La respuesta correcta era " + correctFood;
                
                // Mostrar siguiente después de un retraso
                setTimeout(() => {
                    nextAnimal();
                }, 2000);
            }
        }
        
        function getRandomCompliment() {
            const compliments = [
                "¡Bien hecho!",
                "¡Excelente!",
                "¡Así se hace!",
                "¡Perfecto!",
                "¡Increíble!",
                "¡Fantástico!"
            ];
            return compliments[Math.floor(Math.random() * compliments.length)];
        }
        
        function createFloatingFood(food) {
            for (let i = 0; i < 10; i++) {
                const foodElement = document.createElement('div');
                foodElement.className = 'floating-emoji';
                foodElement.textContent = food;
                foodElement.style.left = Math.random() * 100 + 'vw';
                foodElement.style.animationDelay = Math.random() * 0.5 + 's';
                document.body.appendChild(foodElement);
                
                setTimeout(() => {
                    foodElement.remove();
                }, 5000);
            }
        }
        
        function nextAnimal() {
            document.getElementById('victory').style.display = 'none';
            currentAnimal++;
            
            if (currentAnimal < totalAnimals) {
                initGame();
            } else {
                // Juego terminado
                endGame(true);
            }
        }
        
        function initTimer() {
            currentGameStartTime = new Date();
            const timerElement = document.getElementById('timer-adivina');
            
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
            
            let finalScore = Math.round((score / totalAnimals) * 1000);
            if (completed) finalScore += 500;
            finalScore = Math.max(finalScore - timeUsed, 0);
            
            document.getElementById('final-aciertos-adivina').textContent = score;
            document.getElementById('total-animales-adivina').textContent = totalAnimals;
            document.getElementById('final-time-adivina').textContent = formatTime(timeUsed);
            document.getElementById('final-score-adivina').textContent = finalScore;
            document.getElementById('score-adivina').textContent = finalScore;
            document.getElementById('game-over-adivina').style.display = 'block';
            document.getElementById('victory').style.display = 'none';
        }
        
        function formatTime(seconds) {
            const minutes = Math.floor(seconds / 60);
            const remainingSeconds = seconds % 60;
            return `${minutes.toString().padStart(2, '0')}:${remainingSeconds.toString().padStart(2, '0')}`;
        }
    </script>
    
</body>
</html>
