<?php
/** @var ?string $modal @var ?string $toast */
?>
        </main>
    </div>

    <?php if (!empty($modal)) { include __DIR__ . '/../partials/modal.php'; } ?>

    <?php if (!empty($toast)): ?>
        <div class="toast" role="status">
            <span><?= icon('shield', 17) ?></span>
            <div>
                <strong>Action completed</strong>
                <p><?= e($toast) ?></p>
            </div>
        </div>
    <?php endif; ?>
</div>
<script>
(function () {
    var btn = document.getElementById('nav-toggle');
    var bd  = document.getElementById('sidebar-backdrop');
    if (!btn) return;
    function setOpen(open) {
        document.body.classList.toggle('nav-open', open);
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    btn.addEventListener('click', function () { setOpen(!document.body.classList.contains('nav-open')); });
    if (bd) bd.addEventListener('click', function () { setOpen(false); });
    document.querySelectorAll('#app-sidebar .nav-item').forEach(function (a) {
        a.addEventListener('click', function () { setOpen(false); });
    });
    window.addEventListener('resize', function () { if (window.innerWidth > 760) setOpen(false); });
})();
(function () {
    var wrap = document.getElementById('account-menu-wrap');
    var btn  = document.getElementById('account-avatar-btn');
    if (!wrap || !btn) return;
    function setAccountOpen(open) {
        wrap.classList.toggle('open', open);
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    btn.addEventListener('click', function (e) {
        e.stopPropagation();
        setAccountOpen(!wrap.classList.contains('open'));
    });
    document.addEventListener('click', function (e) {
        if (!wrap.contains(e.target)) setAccountOpen(false);
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') setAccountOpen(false);
    });
})();
</script>
</body>
</html>
