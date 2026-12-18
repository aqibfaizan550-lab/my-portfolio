const form = document.getElementById('contactForm');
const error = document.querySelector('.error');

function setError(name, message){
    const element = document.querySelector(`.error[data-for="${name}"]`);
    element.textContent = message || '';
}

function validateEmail(email){
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

form.addEventListener('submit', (e) => {
    e.preventDefault();
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const message = document.getElementById('message').value.trim();

    let isValid = true;

    if(!name){
        setError('name', name ? '' : 'The name is required');
        isValid = false;
    }else{
        setError('name');
    }


    if(!email){
        setError('email', email ? '' : 'The email is required');
        isValid = false;
    }else if(!validateEmail(email)){
        setError('email', 'Email Is Invalid');
        isValid = false;
    }else{
        setError('email');
    }


    if(!message){
        setError('message', message ? '' : 'The message is required');
        isValid = false;
    }else{
        setError('message');
    }

    if(isValid){
        document.getElementById('success').classList.remove('hidden');
    }


    
});