document.addEventListener('DOMContentLoaded', () => {
    setTimeout(() => {
        document.querySelectorAll('.toast').forEach((toast) => {
            toast.style.transition = 'opacity .35s ease, transform .35s ease';
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(-6px)';
            setTimeout(() => toast.remove(), 400);
        });
    }, 4500);

    document.querySelectorAll('[data-confirm]').forEach((element) => {
        element.addEventListener('click', (event) => {
            const message = element.getAttribute('data-confirm') || 'Confirmar ação?';
            if (!confirm(message)) {
                event.preventDefault();
            }
        });
    });

    document.querySelectorAll('[data-money]').forEach((input) => {
        input.addEventListener('input', () => {
            input.value = input.value.replace(/[^0-9,.]/g, '');
        });
    });
});
