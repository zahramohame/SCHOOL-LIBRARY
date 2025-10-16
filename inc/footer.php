
</main>
<footer class="site-footer">
    <div class="container">
        <p>&copy; <?php echo date('Y'); ?> School Library</p>
    </div>
</footer>
<script>
document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('.book-card .btn').forEach(function(btn){
        btn.addEventListener('click', function(e){
            var card = e.target.closest('.book-card');
            if(card){
                card.classList.add('active');
                setTimeout(function(){ card.classList.remove('active'); }, 180);
            }
        });
    });

    document.querySelectorAll('.book-card').forEach(function(card){
        card.addEventListener('mousedown', function(){ card.classList.add('pressed'); });
        card.addEventListener('mouseup', function(){ card.classList.remove('pressed'); });
        card.addEventListener('mouseleave', function(){ card.classList.remove('pressed'); });
    });

    // welcome animation hover pulse
    var welcome = document.querySelector('.welcome-text');
    if(welcome){
        welcome.addEventListener('mouseenter', function(){ welcome.classList.add('hover'); });
        welcome.addEventListener('mouseleave', function(){ welcome.classList.remove('hover'); });
    }
});
</script>
</body>
</html>
