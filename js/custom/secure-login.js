function updateRemainingTime() {
    let remainingTimeElement = document.getElementById('remaining-time');
    if (remainingTimeElement) {
        let remainingTime = parseInt(remainingTimeElement.innerText, 10);

        if (remainingTime > 0) {
            remainingTime--;
            remainingTimeElement.innerText = remainingTime.toString();
            setTimeout(updateRemainingTime, 1000);
        } else {
            let errorDiv = document.getElementById('error-message');
            if (errorDiv) {
                errorDiv.style.display = 'none';
            }
        }
    }
}

// Combine both DOMContentLoaded event listeners
document.addEventListener('DOMContentLoaded', function() {
    updateRemainingTime();

    let passwordInput = document.getElementById('user_pass');
    let togglePasswordLink = document.querySelector('.show-pass a');

    if (passwordInput && togglePasswordLink) {
        togglePasswordLink.addEventListener('click', function(event) {
            event.preventDefault();

            let isPasswordVisible = passwordInput.type === 'text';
            passwordInput.type = isPasswordVisible ? 'password' : 'text';
            togglePasswordLink.textContent = isPasswordVisible
                ? togglePasswordLink.dataset.showLabel
                : togglePasswordLink.dataset.hideLabel;
            togglePasswordLink.setAttribute('aria-pressed', isPasswordVisible ? 'false' : 'true');
        });
    }

    let emailErrorDiv = document.querySelector('.email-valid-error');
    if (emailErrorDiv) {
        emailErrorDiv.addEventListener('click', function() {
            emailErrorDiv.style.display = 'none';
        });
    }
});
