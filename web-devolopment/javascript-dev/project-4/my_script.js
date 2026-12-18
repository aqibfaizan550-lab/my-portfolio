async function geocode(city) {
    const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(city)}`);
    const data = await res.json();
    if (!data.length) throw new Error(`City not found: ${city}`); // Fixed 'Error' syntax
    return { lat: data[0].lat, lon: data[0].lon };
}

async function getWeather(lat, lon) {
    const res = await fetch(`https://api.open-meteo.com/v1/forecast?latitude=${lat}&longitude=${lon}&current_weather=true`);
    return await res.json();   
}

document.getElementById('get').addEventListener('click', async () => {
    const city = document.getElementById('city').value.trim();
    if (!city) return;
    
    const out = document.getElementById('output');
    out.textContent = 'loading ...';
    
    try {
        const geo = await geocode(city);
        const w = await getWeather(geo.lat, geo.lon); 
        
        out.innerHTML = `<h2>Weather in ${city}</h2>
        Temperature: ${w.current_weather.temperature}°C<br>`; 
    } catch (err) {
        out.textContent = 'Error: ' + err.message;
    }
});