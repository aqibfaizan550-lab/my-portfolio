const express = require('express');
const path = require('path');

const blogRoutes = require('./routes/blog');

const app = express();

const PORT = 3000;

app.use(express.static(path.join(__dirname, 'public')));

app.set("view engine", "pug");
app.set("views", path.join(__dirname, 'template'));

app.use('/blog', blogRoutes);

app.get('/', (req, res) => {
    res.send("welcome to blogExpress")
});


app.listen(PORT, (req, res) => {
    console.log(`server running on ${PORT}`);
    
})