document.addEventListener('DOMContentLoaded', function(){
    const starInputs = document.querySelectorAll('.star-rating input[type="radio"]');
    const ratingLabel = document.getElementById('rating-label');
    const labels = {
        '1': '1 - Nada útil',
        '2': '2 - Poco útil',
        '3': '3 - Neutral',
        '4': '4 - Útil',
        '5': '5 - Muy útil'
    };

    starInputs.forEach(input => {
        input.addEventListener('change', function(){
            if (this.checked) {
                ratingLabel.textContent = labels[this.value];
                ratingLabel.style.color = 'var(--bs-primary)'; // Le damos color
            }
        });
    });
});