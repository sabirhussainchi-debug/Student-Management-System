document.addEventListener('DOMContentLoaded', () => {
    const loader = document.getElementById('loader');

    // Show loading spinner on form submit
    document.querySelectorAll('form[data-validate]').forEach(form => {
        form.addEventListener('submit', (e) => {
            const required = form.querySelectorAll('[required]');
            let valid = true;

            required.forEach(input => {
                if (!input.value.trim()) {
                    valid = false;
                    input.style.borderColor = '#dc2626';
                } else {
                    input.style.borderColor = '#cbd5e1';
                }
            });

            // Simple email check
            const emailInput = form.querySelector('input[type="email"]');
            if (emailInput && emailInput.value && !/^\S+@\S+\.\S+$/.test(emailInput.value)) {
                valid = false;
                emailInput.style.borderColor = '#dc2626';
                alert('Please enter a valid email address.');
            }

            if (!valid) {
                e.preventDefault();
                return;
            }
            if (loader) loader.classList.add('active');
        });
    });

    // Mobile menu toggle
    const menuBtn = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    if (menuBtn && sidebar) {
        menuBtn.addEventListener('click', () => sidebar.classList.toggle('open'));
    }
});

function confirmDelete(id, name) {
    if (confirm(`Are you sure you want to delete "${name}"? This action cannot be undone.`)) {
        const loader = document.getElementById('loader');
        if (loader) loader.classList.add('active');
        window.location.href = `api/delete_student.php?id=${id}`;
    }
}