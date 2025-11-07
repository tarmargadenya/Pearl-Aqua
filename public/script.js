$(document).ready(function () {
    // Validate form inputs on submit
    $('form').on('submit', function (event) {
        let isValid = true;

        // Check all required fields
        $(this).find('[required]').each(function () {
            if (!$(this).val().trim()) {
                isValid = false;
                $(this).addClass('error'); // Add error class for styling
            } else {
                $(this).removeClass('error');
            }
        });

        // Check if the email input is valid
        const $emailInput = $(this).find('input[type="email"]');
        if ($emailInput.length && !$emailInput.val().includes('@')) {
            alert('Please enter a valid email address!');
            isValid = false;
            $emailInput.addClass('error');
        }

        // Prevent form submission if validation fails
        if (!isValid) {
            event.preventDefault();
            alert('Please fill out all required fields correctly.');
        }
    const modal = document.getElementById('authModal');
const loginForm = document.getElementById('loginForm');
const signupForm = document.getElementById('signupForm');

document.getElementById('openLoginBtn').onclick = () => {
  signupForm.classList.add('hidden');
  loginForm.classList.remove('hidden');
  modal.style.display = 'flex';
};

document.getElementById('openSignupBtn').onclick = () => {
  loginForm.classList.add('hidden');
  signupForm.classList.remove('hidden');
  modal.style.display = 'flex';
};

document.querySelector('.close').onclick = () => modal.style.display = 'none';

window.onclick = e => { if (e.target === modal) modal.style.display = 'none'; };

});
});