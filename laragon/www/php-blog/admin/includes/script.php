<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="js/scripts.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Jab bhi user Title mein type karega yeh function chalega
    $('#slug-source').on('keyup', function() {
        var title = $(this).val();
        
        // Slugify logic: lowercase karna, spaces ko hyphens mein convert karna, aur special characters remove karna
        var slug = title.toLowerCase()
                        .replace(/[^\w ]+/g, '')  // Special characters remove karega
                        .replace(/ +/g, '-');       // Spaces ko '-' se replace karega
                        
        // Generated slug ko slug input field mein dal dega
        $('#slug-target').val(slug);
    });
</script>