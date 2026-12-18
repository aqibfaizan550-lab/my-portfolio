document.querySelectorAll('#faq .q').forEach((btn) => {
    btn.addEventListener('click', () => {
        const item = btn.parentElement;
        item.classList.toggle('open');
    });
});

const root = document.getElementById('notiRoot');

function notify(text, type = 'success', timeout = 3000) {
    const n = document.createElement('div');
    n.className = `noti ${type}`;
    n.textContent = text;
    root.appendChild(n);
    setTimeout(() => n.classList.add('show'), 10);
    setTimeout(() => {
        n.classList.remove('show');
        setTimeout(() => n.remove(), 300);
    }, timeout);   
}

document.getElementById('notifybtn').addEventListener('click', () => {
    notify('this is a success message', 'success', 3500);
});

document.getElementById('notifyBtn').addEventListener('click', () => {
    notify('this is a error message', 'error', 3500);
});