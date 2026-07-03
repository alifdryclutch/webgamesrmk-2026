document.addEventListener('DOMContentLoaded', () => {
    console.log("Dice JS Loaded");

    const button = document.getElementById("rollButton");

    if (!button) {
        console.warn("Dice roll button not found on this page.");
        return;
    }

    console.log("Button Found");

    const diceFaces = ["⚀", "⚁", "⚂", "⚃", "⚄", "⚅"];
    const playerDice = document.getElementById("playerDice");
    const computerDice = document.getElementById("computerDice");
    const result = document.getElementById("result");

    button.addEventListener("click", () => {
        console.log("Clicked");

        const player = Math.floor(Math.random() * 6) + 1;
        const computer = Math.floor(Math.random() * 6) + 1;

        playerDice.textContent = diceFaces[player - 1];
        computerDice.textContent = diceFaces[computer - 1];

        if (player > computer) {
                result.textContent = "🎉 You Win";
                sendGameResult({ game: 'dice', result: 'win', score: player });
        } else if (player < computer) {
                result.textContent = "😢 You Lose";
                sendGameResult({ game: 'dice', result: 'lose', score: player });
        } else {
                result.textContent = "🤝 Draw";
                sendGameResult({ game: 'dice', result: 'draw', score: player });
        }
    });
});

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