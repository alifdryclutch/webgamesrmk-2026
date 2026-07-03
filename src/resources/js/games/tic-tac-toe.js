document.addEventListener('DOMContentLoaded', () => {
    const cells = document.querySelectorAll('.tictactoe-cell');
    if (cells.length === 0) {
        return; // Not on the Tic Tac Toe page
    }

    const modeComputerBtn = document.getElementById('modeComputer');
    const modePlayerBtn = document.getElementById('modePlayer');
    const statusText = document.getElementById('status');
    const scoreXText = document.getElementById('scoreX');
    const scoreOText = document.getElementById('scoreO');
    const scoreDrawsText = document.getElementById('scoreDraws');
    const scoreOPlayerName = document.getElementById('scoreOPlayerName');
    const resetButton = document.getElementById('resetButton');
    const resetScoresButton = document.getElementById('resetScoresButton');

    let board = ["", "", "", "", "", "", "", "", ""];
    let currentPlayer = "X";
    let gameActive = true;
    let gameMode = "computer"; // 'computer' or 'player'
    let scores = { X: 0, O: 0, draws: 0 };

    const winningConditions = [
        [0, 1, 2],
        [3, 4, 5],
        [6, 7, 8], // Rows
        [0, 3, 6],
        [1, 4, 7],
        [2, 5, 8], // Columns
        [0, 4, 8],
        [2, 4, 6]  // Diagonals
    ];

    // Initialize UI and listeners
    function init() {
        cells.forEach(cell => {
            cell.addEventListener('click', handleCellClick);
        });

        modeComputerBtn.addEventListener('click', () => setMode('computer'));
        modePlayerBtn.addEventListener('click', () => setMode('player'));
        resetButton.addEventListener('click', resetBoard);
        resetScoresButton.addEventListener('click', resetScores);

        updateScoresUI();
        updateStatus();
    }

    function setMode(mode) {
        if (gameMode === mode) return;
        gameMode = mode;

        // Toggle button styling
        if (mode === 'computer') {
            modeComputerBtn.className = "px-4 py-2 rounded-lg text-sm font-semibold transition-all shadow-sm bg-white dark:bg-gray-700 text-blue-600 dark:text-blue-400";
            modePlayerBtn.className = "px-4 py-2 rounded-lg text-sm font-semibold transition-all text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white";
            scoreOPlayerName.textContent = "Computer (O)";
        } else {
            modePlayerBtn.className = "px-4 py-2 rounded-lg text-sm font-semibold transition-all shadow-sm bg-white dark:bg-gray-700 text-blue-600 dark:text-blue-400";
            modeComputerBtn.className = "px-4 py-2 rounded-lg text-sm font-semibold transition-all text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white";
            scoreOPlayerName.textContent = "Player O";
        }

        resetBoard();
        resetScores();
    }

    function handleCellClick(e) {
        const clickedCell = e.target;
        const cellIndex = parseInt(clickedCell.getAttribute('data-index'));

        if (board[cellIndex] !== "" || !gameActive) {
            return;
        }

        // If it's Player vs Computer, make sure it's player X's turn
        if (gameMode === "computer" && currentPlayer !== "X") {
            return;
        }

        makeMove(cellIndex, currentPlayer);

        if (gameActive && gameMode === "computer" && currentPlayer === "O") {
            // Disable clicks and let computer make a move after a short delay
            setTimeout(computerMove, 500);
        }
    }

    function makeMove(index, player) {
        board[index] = player;
        
        const cell = cells[index];
        cell.textContent = player;
        
        // Add color styles for X and O
        if (player === "X") {
            cell.classList.remove('text-red-500');
            cell.classList.add('text-blue-600');
        } else {
            cell.classList.remove('text-blue-600');
            cell.classList.add('text-red-500');
        }

        checkResult();
    }

    function computerMove() {
        if (!gameActive) return;

        // Smart move strategy:
        // 1. Try to win
        // 2. Block player from winning
        // 3. Take center if open
        // 4. Random move

        // Check if computer (O) can win in 1 move
        let moveIndex = findWinningMove("O");
        
        // Check if player (X) can win in 1 move (block them)
        if (moveIndex === -1) {
            moveIndex = findWinningMove("X");
        }

        // Take center cell (index 4) if open
        if (moveIndex === -1 && board[4] === "") {
            moveIndex = 4;
        }

        // Otherwise pick a random available cell
        if (moveIndex === -1) {
            const emptyIndices = [];
            board.forEach((val, idx) => {
                if (val === "") emptyIndices.push(idx);
            });
            if (emptyIndices.length > 0) {
                const randomIdx = Math.floor(Math.random() * emptyIndices.length);
                moveIndex = emptyIndices[randomIdx];
            }
        }

        if (moveIndex !== -1) {
            makeMove(moveIndex, "O");
        }
    }

    function findWinningMove(playerSymbol) {
        for (let i = 0; i < winningConditions.length; i++) {
            const [a, b, c] = winningConditions[i];
            
            // Check if 2 cells are occupied by the player and 1 is empty
            if (board[a] === playerSymbol && board[b] === playerSymbol && board[c] === "") return c;
            if (board[a] === playerSymbol && board[c] === playerSymbol && board[b] === "") return b;
            if (board[b] === playerSymbol && board[c] === playerSymbol && board[a] === "") return a;
        }
        return -1;
    }

    function checkResult() {
        let roundWon = false;
        let winningLine = null;

        for (let i = 0; i < winningConditions.length; i++) {
            const condition = winningConditions[i];
            let a = board[condition[0]];
            let b = board[condition[1]];
            let c = board[condition[2]];

            if (a === "" || b === "" || c === "") {
                continue;
            }

            if (a === b && b === c) {
                roundWon = true;
                winningLine = condition;
                break;
            }
        }

        if (roundWon) {
            gameActive = false;
            
            // Draw a visual highlight on winning cells
            winningLine.forEach(idx => {
                cells[idx].classList.remove('bg-white', 'bg-gray-50', 'dark:bg-gray-800', 'dark:hover:bg-gray-700');
                cells[idx].classList.add('bg-green-100', 'dark:bg-green-900/30', 'border-2', 'border-green-400', 'dark:border-green-600');
            });

            // Update scores
            const winner = currentPlayer;
            scores[winner]++;
            updateScoresUI();

            // Send result for player when playing vs computer
            if (gameMode === 'computer') {
                const payload = {
                    game: 'tic-tac-toe',
                    result: winner === 'X' ? 'win' : 'lose',
                    score: 0
                };
                sendGameResult(payload);
            }

            if (gameMode === "computer") {
                statusText.textContent = winner === "X" ? "🎉 You Win!" : "😢 Computer Wins!";
                statusText.className = winner === "X" ? "text-xl font-bold text-green-600 h-8 mb-6 animate-bounce" : "text-xl font-bold text-red-600 h-8 mb-6";
            } else {
                statusText.textContent = `🎉 Player ${winner} Wins!`;
                statusText.className = "text-xl font-bold text-green-600 h-8 mb-6 animate-bounce";
            }
            return;
        }

        // Draw check
        let roundDraw = !board.includes("");
        if (roundDraw) {
            gameActive = false;
            scores.draws++;
            updateScoresUI();
            if (gameMode === 'computer') {
                sendGameResult({ game: 'tic-tac-toe', result: 'draw', score: 0 });
            }
            statusText.textContent = "🤝 It's a Draw!";
            statusText.className = "text-xl font-bold text-gray-500 h-8 mb-6";
            return;
        }

        // Alternate player turn
        currentPlayer = currentPlayer === "X" ? "O" : "X";
        updateStatus();
    }

    function updateStatus() {
        if (!gameActive) return;

        if (gameMode === "computer") {
            if (currentPlayer === "X") {
                statusText.textContent = "Your Turn (X)";
                statusText.className = "text-xl font-bold text-blue-600 h-8 mb-6";
            } else {
                statusText.textContent = "Computer thinking...";
                statusText.className = "text-xl font-bold text-gray-400 h-8 mb-6";
            }
        } else {
            statusText.textContent = `Player ${currentPlayer}'s Turn`;
            statusText.className = currentPlayer === "X" ? "text-xl font-bold text-blue-600 h-8 mb-6" : "text-xl font-bold text-red-500 h-8 mb-6";
        }
    }

    function updateScoresUI() {
        scoreXText.textContent = scores.X;
        scoreOText.textContent = scores.O;
        scoreDrawsText.textContent = scores.draws;
    }

    function resetBoard() {
        board = ["", "", "", "", "", "", "", "", ""];
        currentPlayer = "X";
        gameActive = true;

        cells.forEach(cell => {
            cell.textContent = "";
            cell.className = "tictactoe-cell w-24 h-24 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 active:bg-gray-100 dark:active:bg-gray-900 text-gray-950 dark:text-white rounded-2xl flex items-center justify-center text-4xl font-black shadow-sm transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-blue-500";
        });

        updateStatus();
    }

    function resetScores() {
        scores = { X: 0, O: 0, draws: 0 };
        updateScoresUI();
    }

function sendGameResult(payload) {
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
        }).catch(() => {});
    } catch (e) {
        // noop
    }
}

    init();
});
