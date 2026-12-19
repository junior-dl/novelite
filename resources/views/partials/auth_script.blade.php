<script>
    // Show / hide password
    document.querySelectorAll('.auth-eye').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.target);
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            btn.querySelector('i').className = show ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
        });
    });

    // Password strength (signup only)
    (function () {
        const meter = document.querySelector('.auth-strength');
        const input = document.getElementById('password');
        const confirm = document.getElementById('password_confirmation');
        if (!meter || !input) return;
        const bar = meter.querySelector('.auth-strength__bar span');
        const text = meter.querySelector('.auth-strength__text');
        const labels = ['Too short', 'Weak', 'Okay', 'Good', 'Strong'];

        const update = () => {
            const v = input.value;
            let score = 0;
            if (v.length >= 6) score++;
            if (v.length >= 10) score++;
            if (/[0-9]/.test(v) && /[a-zA-Z]/.test(v)) score++;
            if (/[^a-zA-Z0-9]/.test(v) || /[A-Z]/.test(v) && /[a-z]/.test(v)) score++;
            if (v.length < 6) score = 0;
            meter.dataset.score = v ? score : '';
            bar.style.width = v ? `${Math.max(score, 0.5) * 25}%` : '0';
            let msg = v ? labels[score] : 'Use 6 or more characters. Mixing in numbers and symbols makes it stronger.';
            if (confirm && confirm.value && confirm.value !== v) msg += ' · Passwords don\u2019t match yet';
            text.textContent = msg;
        };
        input.addEventListener('input', update);
        confirm && confirm.addEventListener('input', update);
    })();
</script>
