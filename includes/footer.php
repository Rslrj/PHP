<?php
// includes/footer.php
?>
</main>

<footer>
    <div class="footer-content">
        <p>&copy;
            <?php echo date('Y'); ?> Informasters.
        </p>
    </div>
</footer>

<!-- Cookie Banner -->
<div id="cookieBanner" class="cookie-banner">
    <div class="cookie-text">
        <p><strong>Nós usamos cookies!</strong> 🍪</p>
        <p>Utilizamos cookies para analisar o tráfego e personalizar a sua experiência. Você autoriza o uso de cookies?
        </p>
    </div>
    <div class="cookie-actions">
        <button id="acceptCookies" class="btn" style="white-space: nowrap;">Sim, Autorizo</button>
    </div>
</div>

<script src="<?php echo $base_path ?? ''; ?>assets/js/main.js"></script>
</body>

</html>