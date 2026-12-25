/* Sign in page of the admin area: show or hide the password, a caps lock
   hint, a busy button, and the picture that follows the pointer. */
(() => {
    const form = document.getElementById('login');
    const pass = document.getElementById('password');
    const eye = document.getElementById('eye');
    const caps = document.getElementById('caps');

    const show = (on) => {
        const at = [pass.selectionStart, pass.selectionEnd];
        pass.type = on ? 'text' : 'password';
        eye.setAttribute('aria-pressed', String(on));
        eye.setAttribute('aria-label', on ? 'Hide password' : 'Show password');
        eye.title = on ? 'Hide password' : 'Show password';
        return at;
    };
    eye.hidden = false;
    eye.addEventListener('pointerdown', (e) => e.preventDefault());     // the field keeps the focus and the cursor
    eye.addEventListener('click', () => {
        const at = show(pass.type === 'password');
        if (document.activeElement === pass) pass.setSelectionRange(...at);
    });

    const lock = (e) => { if (e.getModifierState) caps.hidden = !e.getModifierState('CapsLock'); };
    pass.addEventListener('keydown', lock);
    pass.addEventListener('keyup', lock);
    pass.addEventListener('blur', () => { caps.hidden = true; });

    // Hidden again before sending, so the browser offers to save it as a password.
    form.addEventListener('submit', () => { show(false); form.classList.add('busy'); });
    addEventListener('pageshow', () => form.classList.remove('busy'));

    if (matchMedia('(hover: hover) and (min-width: 1001px) and (prefers-reduced-motion: no-preference)').matches) {
        const stage = document.getElementById('stage');
        addEventListener('pointermove', (e) => {
            const x = e.clientX / innerWidth - .5, y = e.clientY / innerHeight - .5;
            stage.style.transform = `perspective(1200px) rotateY(${x * 9}deg) rotateX(${y * -7}deg)`;
        }, { passive: true });
    }
})();
