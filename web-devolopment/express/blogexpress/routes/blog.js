const express = require('express');
const router = express.Router();
const blogs = require('../data/blogs');

router.get('/', (req, res) => {
  res.render('blog-home', { blogs });
});

router.get('/:slug', (req, res) => {
  const post = blogs.find((e) => e.slug === req.params.slug);
  if (!post) {
    return res.status(404).send('Post not found');
  }
  res.render('blog-post', { post });
});

module.exports = router;