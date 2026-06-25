document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        card.addEventListener('click', function() {
            this.style.transform = 'scale(0.96)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
    });

    const forms = document.querySelectorAll('form[data-ajax]');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const action = this.getAttribute('action');
            const msgDiv = document.getElementById('resultMsg');

            fetch(action, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                msgDiv.style.display = 'block';
                if (data.status === 'success') {
                    msgDiv.innerHTML = `<strong>✅ Başarılı!</strong> ${data.message}`;
                    msgDiv.style.borderColor = '#00ffc8';
                    msgDiv.style.color = '#00ffc8';
                    this.querySelector('input[type="text"], input[type="email"], input[type="number"]').value = '';
                } else {
                    msgDiv.innerHTML = `<strong>❌ Hata!</strong> ${data.message}`;
                    msgDiv.style.borderColor = '#ff4444';
                    msgDiv.style.color = '#ff4444';
                }
            })
            .catch(() => {
                msgDiv.style.display = 'block';
                msgDiv.innerHTML = `<strong>❌ Bağlantı hatası!</strong> Tekrar dene.`;
                msgDiv.style.borderColor = '#ff4444';
                msgDiv.style.color = '#ff4444';
            });
        });
    });
});
