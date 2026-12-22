<?php
/**
 * =====================================================================
 * SGEI – views/layouts/footer.php
 * ---------------------------------------------------------------------
 * Cierra lo que abrió header.php (<main>, columnas, <body>, <html>),
 * muestra el pie de página y carga los scripts.
 *
 * Opcional: la pantalla puede definir antes de incluir el header
 *   $scriptsExtra = ['assets/js/mi-pantalla.js'];
 * (rutas desde la raíz del proyecto; usarlo solo si hace falta).
 * =====================================================================
 */
$scriptsExtra = $scriptsExtra ?? [];
?>
<!-- ↑↑↑ acá termina el contenido de cada pantalla ↑↑↑ -->
        </main>

        <!-- ================= PIE DE PÁGINA ================= -->
        <footer class="sgei-footer">
            <span><i class="bi bi-sun-fill me-1" aria-hidden="true"></i>SGEI · Sistema de Gestión Educativa Integral</span>
            <span>Software libre y gratuito para escuelas · <?= date('Y') ?></span>
        </footer>
    </div><!-- /.sgei-contenido -->
</div><!-- /.sgei-layout -->

<!-- Bootstrap (incluye Popper para menús desplegables y tooltips) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

<!-- JS común del SGEI -->
<script src="<?= e(sgei_url('assets/js/app.js')) ?>?v=<?= e(sgei_version('assets/js/app.js')) ?>"></script>

<?php foreach ($scriptsExtra as $script): ?>
    <script src="<?= e(sgei_url($script)) ?>?v=<?= e(sgei_version($script)) ?>"></script>
<?php endforeach; ?>
</body>
</html>
