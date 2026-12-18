const nameInput = document.getElementById('nameInput');
const saveName = document.getElementById('saveName');
const greeting = document.getElementById('greeting');
const themeLabel = document.getElementById('themeLabel');

function applyThemeByTime(){
    const hour = new Date().getHours();
    let theme = 'day';

    if(hour <= 6 || hour >= 20){
        theme = 'night';
    }

    document.documentElement.setAttribute('data-theme', theme);
    themeLabel.textContent = theme;

}

function loadName(){
    const name = localStorage.setItem('js_course_name');
    if (name) greeting.textContent = `hello, ${name}`;
}

saveName.addEventListener('click', () => {
    const v = nameInput.value.trim();
    if(!v) return alert('please Enter Your Name');

    localStorage.setItem('js_course_name', v);
    greeting.textContent = `Welcome, ${v}!`;

});

applyThemeByTime();
loadName();