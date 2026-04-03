<footer class="footer">
    <div class="footer-content">
        <p>2026 Arcadia.</p>
        <p><a href="support.php">Support</a></p>
        <p><a href="https://discord.gg/8NtYXm4xGe" target="_blank">Discord</a></p>
    </div>
</footer>
<audio id="background-music" loop>
    <source src="musique/C418 Haggstrom Minecraft Volume Alpha.mp3" type="audio/mpeg">
</audio>
<script>
    const music = document.getElementById('background-music');
    const toggleButton = document.getElementById('music-toggle');
    let isPlaying = false;

    toggleButton.addEventListener('click', () => {
        if (isPlaying) {
            music.pause();
            toggleButton.textContent = "🔈";
        } else {
            music.play();
            toggleButton.textContent = "🔊";
        }
        isPlaying = !isPlaying;
    });
</script>
</body>
</html>
