(() => {
    const PERSIAN_DIGITS = '۰۱۲۳۴۵۶۷۸۹';
    const ARABIC_DIGITS = '٠١٢٣٤٥٦٧٨٩';

    /** Keeps only digits, converting Persian/Arabic numerals to Latin. */
    const toDigits = (text) =>
        text
            .replace(/[۰-۹]/g, (digit) => PERSIAN_DIGITS.indexOf(digit))
            .replace(/[٠-٩]/g, (digit) => ARABIC_DIGITS.indexOf(digit))
            .replace(/\D/g, '');

    /**
     * One-time-code boxes: typing moves forward, Backspace moves back, and a
     * pasted (or SMS-autofilled) code spreads across the boxes. The joined code
     * is mirrored into the hidden [data-otp-value] input for form submission.
     */
    function initOtp(group) {
        const boxes = [...group.querySelectorAll('[data-otp-box]')];
        const output = group.querySelector('[data-otp-value]');

        const sync = () => {
            output.value = boxes.map((box) => box.value).join('');
        };

        const fillFrom = (start, digits) => {
            [...digits].slice(0, boxes.length - start).forEach((digit, offset) => {
                boxes[start + offset].value = digit;
            });
            boxes[Math.min(start + digits.length, boxes.length - 1)].focus();
            sync();
        };

        boxes.forEach((box, index) => {
            box.addEventListener('focus', () => box.select());

            box.addEventListener('input', () => {
                const digits = toDigits(box.value);
                box.value = '';
                if (digits) fillFrom(index, digits);
                else sync();
            });

            box.addEventListener('keydown', (event) => {
                if (event.key !== 'Backspace' || box.value || index === 0) return;
                boxes[index - 1].value = '';
                boxes[index - 1].focus();
                sync();
            });

            box.addEventListener('paste', (event) => {
                event.preventDefault();
                fillFrom(index, toDigits(event.clipboardData.getData('text')));
            });
        });
    }

    document.querySelectorAll('[data-otp]').forEach(initOtp);
})();
