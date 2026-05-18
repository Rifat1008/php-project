function switchTab(tab, btn) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.box form').forEach(f => f.style.display = 'none');
    btn.classList.add('active');
    document.getElementById(tab).style.display = 'flex';
}

const flash = document.getElementById('flash');
if (flash) {
    setTimeout(() => {
        flash.style.cssText = 'transition: opacity 0.5s; opacity: 0;';
        setTimeout(() => flash.remove(), 500);
    }, 3000);
}