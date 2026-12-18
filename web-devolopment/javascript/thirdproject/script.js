const months = document.querySelector(".month");
const years = document.querySelector(".year");
const day = document.querySelector(".day");
const weekday = document.querySelector(".weekday");


window.addEventListener("DOMContentLoaded", () => {
    const date = new Date();
    console.log(date, "Date");
    console.log("months", date.toLocaleString("en-us", {month:"long"}));
    console.log("day", date.getDay());
    console.log("year", date.getFullYear());
    
    console.log();
    
    day.textContent = date.getDay();
    years.textContent = date.getFullYear();
    months.textContent = date.toLocaleString("en-us", {month:"long"})
    weekday.textContent = date.toLocaleString("en-us", {weekday:"long"})


    
})