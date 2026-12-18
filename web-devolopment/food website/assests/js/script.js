let menu = document.querySelector('#menu-bars');
let navbar = document.querySelector('.navbar');

menu.onclick = () => {
    menu.classList.toggle('fa-times');
    navbar.classList.toggle('active');
    document.querySelector('#search-form').classList.remove('active'); 
}

document.querySelector('#searchicon').onclick = () => {
    document.querySelector('#search-form').classList.toggle('active');
    
    menu.classList.remove('fa-times');
    navbar.classList.remove('active');
}

document.querySelector('#close').onclick = () => {
    document.querySelector('#search-form').classList.remove('active'); 
}


let section = document.querySelectorAll('section');
let navlinks = document.querySelectorAll('header .navbar a');

window.onscroll = () => {
    menu.classList.remove('fa-times');
    navbar.classList.remove('active');
    document.querySelector('#search-form').classList.remove('active'); 

    let current = ''; 
    const scrollY = window.scrollY; 
    
    
    section.forEach(sec => {
        const height = sec.offsetHeight;
        
        const offset = sec.offsetTop - 150; 
        const id = sec.getAttribute('id');
        
        
        if (scrollY >= offset) {
            current = id; 
        }
    });

    
    navlinks.forEach(link => {
        link.classList.remove('active'); 
        
      
        if (link.getAttribute('href').includes(current)) {
            link.classList.add('active');
        }
    });
}



var swiper = new Swiper(".review-slider", {
    spaceBetween: 20,
    centeredSlides: true,
    autoplay: {
        delay: 7500,
        disableOnInteraction: false,
    },
    loop: true,
    breakpoints: {
        0: { slidesPerView: 1 }, 
        640: { slidesPerView: 2 },
        768: { slidesPerView: 2 }, 
        1024: { slidesPerView: 3 },
    },
});
function loader(){
  document.querySelector('.loader-container').classList.add('fade-out')
}
function fadeout(){
 setInterval(loader, 3000)
}
window .onload = fadeout;