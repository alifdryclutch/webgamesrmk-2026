document.addEventListener('DOMContentLoaded', () => {
    console.log("Snake JS Loaded");

    // Get canvas and context
    const canvas = document.getElementById('snakeCanvas');
    if (!canvas) {
        console.warn("Snake canvas not found on this page.");
        return;
    }

    const ctx = canvas.getContext('2d');
    const tileSize = 20;
    const tileCount = canvas.width / tileSize;

    // Game variables
    let snake = [{ x: 10, y: 10 }];
    let food = { x: 15, y: 15 };
    let dx = 1;
    let dy = 0;
    let nextDx = 1;
    let nextDy = 0;
    let score = 0;
    let bestScore = localStorage.getItem('snakeBestScore') || 0;
    let gameRunning = false;
    let gamePaused = false;
    let gameOver = false;
    let gameLoopId = null;
    let resultSent = false;

    // UI Elements
    const scoreDisplay = document.getElementById('score');
    const bestScoreDisplay = document.getElementById('bestScore');
    const gameStatusDisplay = document.getElementById('gameStatus');
    const startButton = document.getElementById('startButton');
    const pauseButton = document.getElementById('pauseButton');
    const resetButton = document.getElementById('resetButton');
    const leaderboardList = document.getElementById('leaderboardList');

    // Initialize best score display
    bestScoreDisplay.textContent = bestScore;

    // Event listeners for buttons
    startButton.addEventListener('click', startGame);
    pauseButton.addEventListener('click', togglePause);
    resetButton.addEventListener('click', resetGame);

    // Keyboard controls
    document.addEventListener('keydown', handleKeyPress);

    function startGame() {
        if (gameRunning) return;
        
        gameRunning = true;
        gameOver = false;
        gamePaused = false;
        resultSent = false;
        gameStatusDisplay.textContent = "🎮 Game Running";
        gameStatusDisplay.className = "text-xl font-bold text-green-600 h-8 mb-6";
        
        startButton.disabled = true;
        pauseButton.disabled = false;

        gameLoopId = setInterval(gameLoop, 100);
    }

    function togglePause() {
        if (!gameRunning) return;

        gamePaused = !gamePaused;
        
        if (gamePaused) {
            gameStatusDisplay.textContent = "⏸️ Game Paused";
            gameStatusDisplay.className = "text-xl font-bold text-yellow-600 h-8 mb-6";
            pauseButton.textContent = "RESUME";
            clearInterval(gameLoopId);
        } else {
            gameStatusDisplay.textContent = "🎮 Game Running";
            gameStatusDisplay.className = "text-xl font-bold text-green-600 h-8 mb-6";
            pauseButton.textContent = "PAUSE";
            gameLoopId = setInterval(gameLoop, 100);
        }
    }

    function resetGame() {
        clearInterval(gameLoopId);
        
        snake = [{ x: 10, y: 10 }];
        food = { x: 15, y: 15 };
        dx = 1;
        dy = 0;
        nextDx = 1;
        nextDy = 0;
        score = 0;
        gameRunning = false;
        gamePaused = false;
        gameOver = false;
        resultSent = false;
        
        scoreDisplay.textContent = '0';
        gameStatusDisplay.textContent = "Press START to play";
        gameStatusDisplay.className = "text-xl font-bold text-gray-700 dark:text-gray-300 h-8 mb-6";
        
        startButton.disabled = false;
        pauseButton.disabled = true;
        pauseButton.textContent = "PAUSE";
        
        draw();
    }

    function handleKeyPress(e) {
        if (!gameRunning || gamePaused) return;

        const key = e.key.toLowerCase();
        
        // Arrow keys and WASD
        if (key === 'arrowup' || key === 'w') {
            if (dy === 0) { nextDx = 0; nextDy = -1; }
            e.preventDefault();
        }
        else if (key === 'arrowdown' || key === 's') {
            if (dy === 0) { nextDx = 0; nextDy = 1; }
            e.preventDefault();
        }
        else if (key === 'arrowleft' || key === 'a') {
            if (dx === 0) { nextDx = -1; nextDy = 0; }
            e.preventDefault();
        }
        else if (key === 'arrowright' || key === 'd') {
            if (dx === 0) { nextDx = 1; nextDy = 0; }
            e.preventDefault();
        }
    }

    function gameLoop() {
        // Update direction for next move
        dx = nextDx;
        dy = nextDy;

        // Calculate new head position
        const head = snake[0];
        const newHead = {
            x: (head.x + dx + tileCount) % tileCount,
            y: (head.y + dy + tileCount) % tileCount
        };

        // Check collision with self
        for (let segment of snake) {
            if (newHead.x === segment.x && newHead.y === segment.y) {
                endGame();
                return;
            }
        }

        // Add new head
        snake.unshift(newHead);

        // Check if food is eaten
        if (newHead.x === food.x && newHead.y === food.y) {
            score += 10;
            scoreDisplay.textContent = score;
            
            // Generate new food
            generateFood();
            
        } else {
            // Remove tail if no food eaten
            snake.pop();
        }

        draw();
    }

    function generateFood() {
        let newFood;
        let foodOnSnake = true;

        while (foodOnSnake) {
            newFood = {
                x: Math.floor(Math.random() * tileCount),
                y: Math.floor(Math.random() * tileCount)
            };

            foodOnSnake = snake.some(segment => 
                segment.x === newFood.x && segment.y === newFood.y
            );
        }

        food = newFood;
    }

    function draw() {
        // Clear canvas
        ctx.fillStyle = '#000000';
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        // Draw snake
        ctx.fillStyle = '#00ff00';
        for (let segment of snake) {
            ctx.fillRect(
                segment.x * tileSize + 1,
                segment.y * tileSize + 1,
                tileSize - 2,
                tileSize - 2
            );
        }

        // Draw snake head in different color
        if (snake.length > 0) {
            ctx.fillStyle = '#ffff00';
            const head = snake[0];
            ctx.fillRect(
                head.x * tileSize + 1,
                head.y * tileSize + 1,
                tileSize - 2,
                tileSize - 2
            );
        }

        // Draw food
        ctx.fillStyle = '#ff0000';
        ctx.beginPath();
        ctx.arc(
            food.x * tileSize + tileSize / 2,
            food.y * tileSize + tileSize / 2,
            tileSize / 2 - 2,
            0,
            Math.PI * 2
        );
        ctx.fill();

        // Draw grid (optional, for visual aid)
        ctx.strokeStyle = '#333333';
        ctx.lineWidth = 0.5;
        for (let i = 0; i <= tileCount; i++) {
            // Horizontal lines
            ctx.beginPath();
            ctx.moveTo(0, i * tileSize);
            ctx.lineTo(canvas.width, i * tileSize);
            ctx.stroke();

            // Vertical lines
            ctx.beginPath();
            ctx.moveTo(i * tileSize, 0);
            ctx.lineTo(i * tileSize, canvas.height);
            ctx.stroke();
        }
    }

    function endGame() {
        gameRunning = false;
        gameOver = true;
        clearInterval(gameLoopId);

        gameStatusDisplay.textContent = `💀 Game Over! Final Score: ${score}`;
        gameStatusDisplay.className = "text-xl font-bold text-red-600 h-8 mb-6 animate-bounce";

        startButton.disabled = false;
        pauseButton.disabled = true;
        pauseButton.textContent = "PAUSE";

        // Update best score if current score is better
        if (score > bestScore) {
            bestScore = score;
            bestScoreDisplay.textContent = bestScore;
            localStorage.setItem('snakeBestScore', bestScore);
            
            // Send win result
            sendGameResult({ game: 'snake', result: 'win', score: score });
        } else {
            // Send lose/normal result
            sendGameResult({ game: 'snake', result: 'lose', score: score });
        }

        draw();
    }

    function sendGameResult(payload) {
        if (resultSent) {
            return;
        }

        resultSent = true;

        try {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (!token) return;

            fetch('/games/result', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },
                credentials: 'same-origin',
                body: JSON.stringify(payload)
            })
                .then(() => loadLeaderboard())
                .catch(() => {});
        } catch (e) {
            // noop
        }
    }

    function loadLeaderboard() {
        if (!leaderboardList) {
            return;
        }

        fetch('/games/snake/leaderboard', {
            headers: { 'Accept': 'application/json' },
            credentials: 'same-origin',
        })
            .then(response => response.ok ? response.json() : Promise.reject())
            .then(data => renderLeaderboard(data.leaderboard || []))
            .catch(() => {
                leaderboardList.textContent = 'Leaderboard belum tersedia.';
            });
    }

    function renderLeaderboard(players) {
        if (!players.length) {
            leaderboardList.textContent = 'Belum ada skor tersimpan.';
            return;
        }

        leaderboardList.innerHTML = players.map(player => `
            <div class="flex items-center justify-between gap-3 rounded-lg bg-white dark:bg-gray-800 px-3 py-2">
                <div class="min-w-0">
                    <div class="font-semibold text-gray-800 dark:text-white">#${player.rank} ${escapeHtml(player.name)}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">${player.plays} main • ${player.wins} menang</div>
                </div>
                <div class="font-bold text-green-600">${player.best_score}</div>
            </div>
        `).join('');
    }

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;',
        }[character]));
    }

    // Initial draw
    draw();
    loadLeaderboard();
});
