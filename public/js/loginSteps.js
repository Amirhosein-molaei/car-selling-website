(() => {
    const RESEND_SECONDS = 120;
    const twoDigits = new Intl.NumberFormat('fa-IR', { minimumIntegerDigits: 2 });
    const formatTime = (seconds) =>
        `${twoDigits.format(Math.floor(seconds / 60))}:${twoDigits.format(seconds % 60)}`;

    /**
     * Login flow demo: phone step -> code step, with a resend countdown.
     * In the real app the backend sends the SMS; keep the step switch and timer.
     */
    function initLogin(root) {
        const steps = root.querySelectorAll('[data-step]');
        const phoneForm = root.querySelector('[data-phone-form]');
        const phoneDisplay = root.querySelector('[data-phone-display]');
        const resendButton = root.querySelector('[data-resend]');
        const timerLabel = root.querySelector('[data-timer]');
        let interval;

        const showStep = (name) =>
            steps.forEach((step) => step.classList.toggle('hidden', step.dataset.step !== name));

        const startTimer = () => {
            let remaining = RESEND_SECONDS;
            const render = () => {
                timerLabel.textContent = formatTime(remaining);
                resendButton.disabled = remaining > 0;
            };

            clearInterval(interval);
            render();
            interval = setInterval(() => {
                remaining -= 1;
                render();
                if (remaining === 0) clearInterval(interval);
            }, 1000);
        };

        phoneForm.addEventListener('submit', (event) => {
            event.preventDefault();
            phoneDisplay.textContent = new FormData(phoneForm).get('phone');
            showStep('code');
            root.querySelector('[data-otp-box]').focus();
            startTimer();
        });

        root.querySelector('[data-edit-phone]').addEventListener('click', () => showStep('phone'));
        resendButton.addEventListener('click', startTimer);
    }

    document.querySelectorAll('[data-login]').forEach(initLogin);
})();
