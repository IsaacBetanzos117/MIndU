document.addEventListener('DOMContentLoaded', function(){
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('password_confirm');
    const passwordError = document.getElementById('password_error');
    const form = document.querySelector('form');
    
    function validatePassword(){
        // Limpiar validación previa
        confirmPassword.setCustomValidity(''); 
        confirmPassword.classList.remove('is-invalid'); // Bootstrap error class
        passwordError.textContent = '';
        
        if(password.value !== '' && confirmPassword.value !== '' && password.value !== confirmPassword.value){
            const errorMessage = "Las contraseñas no coinciden.";
            confirmPassword.setCustomValidity(errorMessage);
            confirmPassword.classList.add('is-invalid'); // Agrega borde rojo de Bootstrap
            passwordError.textContent = errorMessage;
            passwordError.className = 'invalid-feedback'; // Clase de error de Bootstrap
        }else{
            confirmPassword.setCustomValidity(''); 
            confirmPassword.classList.remove('is-invalid');
        }
    }

    if(password && confirmPassword){
        password.addEventListener('input', validatePassword);
        confirmPassword.addEventListener('input', validatePassword);
    }
});