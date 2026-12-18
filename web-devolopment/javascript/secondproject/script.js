const score = document.querySelector('#score');
const num1 = document.querySelector('#num1');
const num2 = document.querySelector('#num2');
const inputElement = document.querySelector('#input');
const submit = document.querySelector('#submit');

let count = 0;

submit.addEventListener('click', () => {
    const userValue = inputElement.value.trim();

    if (userValue === '') {
        alert('Please Enter A Number');
        return;
    }

    const val = Number(userValue);
    const correctAns = Number(num1.textContent) * Number(num2.textContent);

    if (val === correctAns) {
        count++;
        score.textContent = count;
    } else {
        if (count > 0) count--;
        score.textContent = count;
    }

    num1.textContent = Math.floor(Math.random() * 10);
    num2.textContent = Math.floor(Math.random() * 10);
    inputElement.value = '';
});