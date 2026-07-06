document.addEventListener('DOMContentLoaded', () => {
    const board = document.getElementById('memoryBoard');
    if (!board) {
        return;
    }

    const levelDisplay = document.getElementById('levelCount');
    const movesDisplay = document.getElementById('movesCount');
    const pairsDisplay = document.getElementById('pairsCount');
    const timeDisplay = document.getElementById('timeCount');
    const scoreDisplay = document.getElementById('scoreCount');
    const statusDisplay = document.getElementById('gameStatus');
    const resetButton = document.getElementById('resetButton');
    const leaderboardList = document.getElementById('leaderboardList');

    const allSymbols = [
        '🍎', '🍌', '🍇', '🍊', '🍓', '🍒', '🥝', '🍑',
        '🍉', '🥭', '🍍', '🫐', '⭐', '🌙', '☀️', '🎵',
        '🎮', '🎯', '🎲', '🎸', '🚀', '🌈', '🔥', '💎',
    ];

    const baseLevels = [
        { pairs: 4, timeLimit: 45, cols: 4 },
        { pairs: 6, timeLimit: 40, cols: 4 },
        { pairs: 8, timeLimit: 35, cols: 4 },
        { pairs: 10, timeLimit: 30, cols: 5 },
        { pairs: 12, timeLimit: 25, cols: 4 },
        { pairs: 14, timeLimit: 22, cols: 4 },
        { pairs: 16, timeLimit: 20, cols: 4 },
    ];

    let cards = [];
    let deck = [];
    let flippedCards = [];
    let matchedPairs = 0;
    let totalPairs = 0;
    let moves = 0;
    let lockBoard = false;
    let gameStarted = false;
    let gameFinished = false;
    let currentLevel = 1;
    let totalScore = 0;
    let timeRemaining = 0;
    let timerId = null;
    let resultSent = false;

    resetButton.addEventListener('click', () => initGame(true));

    function getLevelConfig(level) {
        if (level <= baseLevels.length) {
            return { ...baseLevels[level - 1] };
        }

        const extra = level - baseLevels.length;
        const last = baseLevels[baseLevels.length - 1];

        return {
            pairs: Math.min(last.pairs + extra * 2, allSymbols.length),
            timeLimit: Math.max(12, last.timeLimit - extra * 2),
            cols: 4,
        };
    }

    function getCardClasses(totalCards) {
        if (totalCards <= 8) {
            return 'memory-card w-20 h-20 text-3xl';
        }
        if (totalCards <= 16) {
            return 'memory-card w-16 h-16 sm:w-[4.5rem] sm:h-[4.5rem] text-2xl';
        }
        if (totalCards <= 24) {
            return 'memory-card w-14 h-14 sm:w-16 sm:h-16 text-xl';
        }

        return 'memory-card w-12 h-12 sm:w-14 sm:h-14 text-lg';
    }

    function getCardBaseClass() {
        return `${getCardClasses(totalPairs * 2)} bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-600 text-white rounded-2xl flex items-center justify-center font-bold shadow-md transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-400 active:scale-95`;
    }

    function initGame(fullReset = true) {
        stopTimer();

        if (fullReset) {
            currentLevel = 1;
            totalScore = 0;
            resultSent = false;
            scoreDisplay.textContent = '0';
        }

        startLevel(currentLevel);
    }

    function startLevel(level) {
        stopTimer();

        const config = getLevelConfig(level);
        totalPairs = config.pairs;
        timeRemaining = config.timeLimit;
        matchedPairs = 0;
        moves = 0;
        flippedCards = [];
        lockBoard = false;
        gameStarted = false;
        gameFinished = false;
        deck = shuffle([...allSymbols.slice(0, totalPairs), ...allSymbols.slice(0, totalPairs)]);

        levelDisplay.textContent = level;
        movesDisplay.textContent = '0';
        pairsDisplay.textContent = `0 / ${totalPairs}`;
        updateTimeDisplay();
        statusDisplay.textContent = `Level ${level} — klik kartu untuk mulai (${timeRemaining}s)`;
        statusDisplay.className = 'text-xl font-bold text-gray-700 dark:text-gray-300 min-h-[2rem] mb-6';

        renderBoard(config.cols);
    }

    function renderBoard(cols) {
        board.innerHTML = '';
        board.className = `grid gap-2 sm:gap-3 mx-auto mb-8 justify-center grid-cols-${cols}`;
        board.style.gridTemplateColumns = `repeat(${cols}, minmax(0, 1fr))`;
        board.style.maxWidth = `${cols * 5.5}rem`;

        cards = deck.map((symbol, index) => {
            const card = document.createElement('button');
            card.type = 'button';
            card.dataset.index = index;
            card.dataset.symbol = symbol;
            card.textContent = '?';
            card.className = getCardBaseClass();
            card.addEventListener('click', handleCardClick);
            board.appendChild(card);
            return card;
        });
    }

    function handleCardClick(event) {
        const card = event.currentTarget;

        if (lockBoard || gameFinished || card.disabled || flippedCards.includes(card)) {
            return;
        }

        if (!gameStarted) {
            gameStarted = true;
            startTimer();
            statusDisplay.textContent = 'Temukan semua pasangan sebelum waktu habis!';
            statusDisplay.className = 'text-xl font-bold text-blue-600 min-h-[2rem] mb-6';
        }

        flipCard(card);
        flippedCards.push(card);

        if (flippedCards.length === 2) {
            moves++;
            movesDisplay.textContent = moves;
            checkMatch();
        }
    }

    function flipCard(card) {
        card.textContent = card.dataset.symbol;
        card.classList.remove('bg-blue-600', 'hover:bg-blue-700', 'dark:bg-blue-700', 'dark:hover:bg-blue-600');
        card.classList.add('bg-white', 'dark:bg-gray-700', 'text-gray-900', 'dark:text-white', 'border-2', 'border-blue-300', 'dark:border-blue-500');
    }

    function unflipCards(first, second) {
        first.textContent = '?';
        second.textContent = '?';
        first.className = getCardBaseClass();
        second.className = getCardBaseClass();
    }

    function markMatched(first, second) {
        first.disabled = true;
        second.disabled = true;
        first.classList.remove('border-blue-300', 'dark:border-blue-500');
        first.classList.add('bg-green-100', 'dark:bg-green-900/40', 'border-green-400', 'dark:border-green-600');
        second.classList.remove('border-blue-300', 'dark:border-blue-500');
        second.classList.add('bg-green-100', 'dark:bg-green-900/40', 'border-green-400', 'dark:border-green-600');
    }

    function checkMatch() {
        const [first, second] = flippedCards;
        const isMatch = first.dataset.symbol === second.dataset.symbol;

        lockBoard = true;

        if (isMatch) {
            markMatched(first, second);
            matchedPairs++;
            pairsDisplay.textContent = `${matchedPairs} / ${totalPairs}`;
            flippedCards = [];
            lockBoard = false;

            if (matchedPairs === totalPairs) {
                completeLevel();
            }

            return;
        }

        statusDisplay.textContent = 'Tidak cocok — coba lagi!';
        statusDisplay.className = 'text-xl font-bold text-orange-500 min-h-[2rem] mb-6';

        setTimeout(() => {
            if (gameFinished) {
                return;
            }

            unflipCards(first, second);
            flippedCards = [];
            lockBoard = false;
            statusDisplay.textContent = 'Temukan semua pasangan sebelum waktu habis!';
            statusDisplay.className = 'text-xl font-bold text-blue-600 min-h-[2rem] mb-6';
        }, 900);
    }

    function completeLevel() {
        gameFinished = true;
        stopTimer();

        const timeBonus = timeRemaining * 10;
        const movePenalty = moves * 5;
        const levelBonus = currentLevel * 100;
        const levelScore = Math.max(50, levelBonus + timeBonus - movePenalty);

        totalScore += levelScore;
        scoreDisplay.textContent = totalScore;

        statusDisplay.textContent = `🎉 Level ${currentLevel} selesai! +${levelScore} poin`;
        statusDisplay.className = 'text-xl font-bold text-green-600 min-h-[2rem] mb-6 animate-bounce';

        lockBoard = true;
        cards.forEach(card => {
            card.disabled = true;
        });

        setTimeout(() => {
            currentLevel++;
            initGame(false);
        }, 1800);
    }

    function failLevel() {
        if (gameFinished) {
            return;
        }

        gameFinished = true;
        stopTimer();
        lockBoard = true;

        cards.forEach(card => {
            card.disabled = true;
        });

        const completedLevels = currentLevel - 1;
        const isWin = completedLevels >= 3;

        statusDisplay.textContent = isWin
            ? `⏰ Waktu habis! Level ${currentLevel} — Skor akhir: ${totalScore}`
            : `⏰ Waktu habis di Level ${currentLevel}! Skor: ${totalScore}`;
        statusDisplay.className = 'text-xl font-bold text-red-600 min-h-[2rem] mb-6';

        sendGameResult({
            game: 'memory-card',
            result: isWin ? 'win' : 'lose',
            score: totalScore,
        });
    }

    function startTimer() {
        timerId = setInterval(() => {
            timeRemaining--;
            updateTimeDisplay();

            if (timeRemaining <= 0) {
                failLevel();
            }
        }, 1000);
    }

    function stopTimer() {
        if (timerId) {
            clearInterval(timerId);
            timerId = null;
        }
    }

    function updateTimeDisplay() {
        timeDisplay.textContent = `${timeRemaining}s`;

        if (!gameStarted || gameFinished) {
            timeDisplay.className = 'text-3xl font-bold text-purple-600 mt-1';
            return;
        }

        if (timeRemaining <= 5) {
            timeDisplay.className = 'text-3xl font-bold text-red-600 mt-1 animate-pulse';
        } else if (timeRemaining <= 10) {
            timeDisplay.className = 'text-3xl font-bold text-orange-500 mt-1';
        } else {
            timeDisplay.className = 'text-3xl font-bold text-purple-600 mt-1';
        }
    }

    function shuffle(array) {
        for (let i = array.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [array[i], array[j]] = [array[j], array[i]];
        }
        return array;
    }

    function sendGameResult(payload) {
        if (resultSent) {
            return;
        }

        resultSent = true;

        try {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (!token) {
                return;
            }

            fetch('/games/result', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                },
                credentials: 'same-origin',
                body: JSON.stringify(payload),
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

        fetch('/games/memory-card/leaderboard', {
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
                <div class="font-bold text-amber-500">${player.best_score}</div>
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

    initGame(true);
    loadLeaderboard();
});
