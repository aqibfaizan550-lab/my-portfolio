const express = require('express');
const PORT = 3000;
const path = require('path');
const app = express();

app.use(express.static(path.join(__dirname, "public")));

app.get('/hello/:name', (req, res) => {
    res.send("hello " + req.params.name);
})

app.listen(PORT, (req, res) => {
    console.log(`server is running on ${PORT}`)
});