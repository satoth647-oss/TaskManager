    </main>
    <?php foreach ($pageScripts ?? [] as $src): ?>
        <script src="<?= e($src) ?>"></script>
    <?php endforeach; ?>
    <script src="js/app.js"></script>
</body>
</html>
