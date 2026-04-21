<?php require 'verificar_sesion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🍎 Adivina la Comida</title>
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
        .animal-image {
            font-size: 5rem;
            text-align: center;
            animation: bounce 2s infinite;
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .floating-emoji {
            position: fixed;
            font-size: 2rem;
            pointer-events: none;
            animation: float 3s ease-out forwards;
            z-index: 1000;
        }
        @keyframes float {
            0% { transform: translateY(0) rotate(0deg); opacity: 1; }
            100% { transform: translateY(-100vh) rotate(360deg); opacity: 0; }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🍎 Adivina la Comida</h1>
            <p class="subtitle">¡Ayuda a los animales a encontrar su comida favorita!</p>
            <?php echo "Bienvenido: " . htmlspecialchars($_SESSION['user_name']); ?>
        </header>
        
        <div class="juego-container">
            <!-- Estadísticas del juego -->
            <div class="estadisticas-container" id="estadisticas-adivina">
                <div class="estadisticas-juego">
                    <h3>Estadísticas del Juego</h3>
                    <div class="estadisticas-grid">
                        <div class="estadistica-item">
                            <span class="estadistica-valor" id="correctas-adivina">0</span>
                            <span class="estadistica-label">Aciertos</span>
                        </div>
                        <div class="estadistica-item">
                            <span class="estadistica-valor" id="incorrectas-adivina">0</span>
                            <span class="estadistica-label">Errores</span>
                        </div>
                        <div class="estadistica-item">
                            <span class="estadistica-valor" id="precision-adivina">0%</span>
                            <span class="estadistica-label">Precisión</span>
                        </div>
                    </div>
                    <div class="progreso-juego">
                        <div class="barra-progreso" id="progreso-adivina"></div>
                    </div>
                </div>
                <div class="cronometro" id="cronometro-adivina">00:00</div>
            </div>
            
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
            
            <button onclick="finalizarJuego()" class="guardar-btn">Guardar y Salir</button>
            <button onclick="window.location.href='Memoria513años.php'" class="back-button"> <span style="font-size: 60px;">⬅️ </span></button>
        </div>
            
        <div id="victory" class="victory-overlay" style="display: none;">
            <div id="victory-text" class="victory-text">¡Correcto! 🎉</div>
            <div id="next-button" class="game-btn" style="margin-top: 20px; background-color: var(--color-blanco); color: var(--color-primario);">Siguiente Animal</div>
        </div>
    </div>

    <script src="estadisticas.js"></script>
    <script>
        let currentGameTimer = null;
        let currentGameStartTime = null;
        let timeLeft = 180; // 3 minutos
        let juegoCompletado = false;
        
        // Constantes para la base de datos
        const ID_JUEGO_ADIVINA = 12; // ID del juego adivina comida según tu tabla
        const ID_NIVEL_5_13 = 1;
        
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
        let aciertos = 0;
        let errores = 0;
        const totalAnimals = animals.length;
        
        // Cargar estadísticas e inicializar
        cargarEstadisticas();
        iniciarCronometro('adivina');
        actualizarUIEstadisticas('adivina');
        
        // Inicializar el juego al cargar
        window.addEventListener('DOMContentLoaded', function() {
            initGame();
            initTimer();
            document.getElementById('next-button').addEventListener('click', nextAnimal);
        });
        
        // Función para finalizar el juego y guardar estadísticas
        async function finalizarJuego() {
            detenerCronometro('adivina');
            const tiempoSegundos = obtenerTiempoSegundos('adivina');
            
            await guardarEstadisticasEnBD('adivina', ID_JUEGO_ADIVINA, ID_NIVEL_5_13, tiempoSegundos);
            
            window.location.href = 'Memoria513años.php';
        }
        
        function initGame() {
            if (juegoCompletado) return;
            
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
            const progreso = (currentAnimal / totalAnimals) * 100;
            document.getElementById('progress').style.width = `${progreso}%`;
            document.getElementById('progreso-adivina').style.width = `${(aciertos / totalAnimals) * 100}%`;
            
            // Actualizar puntuación
            document.getElementById('score-adivina').textContent = score * 100;
        }
        
        function handleChoice(event) {
            if (juegoCompletado) return;
            
            const selectedFood = this.dataset.food;
            const correctFood = animals[currentAnimal].food;
            
            // Deshabilitar todos los botones temporalmente
            document.querySelectorAll('.puzzle-piece').forEach(piece => {
                piece.style.pointerEvents = 'none';
            });
            
            if (selectedFood === correctFood) {
                // Correcto
                aciertos++;
                score++;
                document.getElementById('feedback').textContent = "¡Correcto! " + getRandomCompliment();
                document.getElementById('score-adivina').textContent = score * 100;
                
                // Marcar visualmente
                this.classList.add('correct');
                
                // Registrar acierto en estadísticas
                actualizarEstadisticas('adivina', true);
                
                // Mostrar victoria
                setTimeout(() => {
                    document.getElementById('victory').style.display = 'flex';
                    createFloatingFood(correctFood);
                }, 500);
            } else {
                // Incorrecto
                errores++;
                document.getElementById('feedback').textContent = "¡Oops! La respuesta correcta era " + correctFood;
                
                // Marcar visualmente
                this.classList.add('incorrect');
                
                // Marcar la respuesta correcta
                document.querySelectorAll('.puzzle-piece').forEach(piece => {
                    if (piece.dataset.food === correctFood) {
                        piece.classList.add('correct');
                    }
                });
                
                // Registrar error en estadísticas
                actualizarEstadisticas('adivina', false);
                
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
            
            // Reactivar eventos
            document.querySelectorAll('.puzzle-piece').forEach(piece => {
                piece.style.pointerEvents = 'auto';
                piece.classList.remove('correct', 'incorrect');
            });
            
            if (currentAnimal < totalAnimals) {
                initGame();
            } else {
                // Juego terminado - todos los animales completados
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
            if (juegoCompletado) return;
            
            if (currentGameTimer) {
                clearInterval(currentGameTimer);
            }
            
            juegoCompletado = true;
            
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
                detenerCronometro('adivina');
                const tiempoSegundos = obtenerTiempoSegundos('adivina');
                
                const stats = estadisticasJuegos['adivina'] || { correctas: 0, incorrectas: 0, precision: 0 };
                
                const datos = {
                    id_juego: ID_JUEGO_ADIVINA,
                    id_nivel: ID_NIVEL_5_13,
                    tiempototal: Math.round(tiempoSegundos),
                    aciertos: stats.correctas,
                    errores: stats.incorrectas,
                    porcentaje: stats.precision
                };
                
                navigator.sendBeacon('guardar_estadisticas.php', JSON.stringify(datos));
                
                incrementarVecesJugado('adivina');
            }
        });
    </script>
    
</body>
</html>