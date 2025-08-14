const logo = document.getElementById('logo');
const signin = document.getElementById('signin');
const signup = document.getElementById('signup');
let clickCount = 0;
let clickTimeout;

logo.addEventListener('click', () => {
  clickCount++;

  clearTimeout(clickTimeout);
  clickTimeout = setTimeout(() => {
    clickCount = 0;
  }, 2000); 

  if (clickCount === 5) {
    signin.style.display = 'none';
    signup.style.display = 'block';
    clickCount = 0;
  }
});

function switchForm(target) {
  if (target === 'signin') {
    signup.style.display = 'none';
    signin.style.display = 'block';
  }
}

const signupForm = document.querySelector('form[action="signup.php"]');

signupForm.addEventListener('submit', function (e) {
  const email = this.querySelector('input[name="email"]').value;

  if (!email.endsWith('@cvsu.edu.ph')) {
    e.preventDefault();
    alert('Sign-up is restricted to EcoLocate organization emails.');
  }
});