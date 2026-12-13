<?php
/** @var ?string $modal @var ?string $toast */
?>
        </main>
    </div>

    <?php if (($role ?? '') === 'Patient'):
        $ptMobileTabs = [
            ['Home',    'home',     'dashboard'],
            ['Visits',  'calendar', 'appointments'],
            ['Doctors', 'search',   'doctors'],
            ['History', 'history',  'history'],
            ['Meds',    'pill',     'prescriptions'],
            ['Bills',   'card',     'bills'],
        ];
        $ptActiveTab = $navActive ?? ($page ?? 'dashboard');
    ?>
    <nav class="pt-bottom-nav" aria-label="Patient mobile navigation">
        <?php foreach ($ptMobileTabs as [$mLabel, $mIcon, $mSlug]): $mActive = ($mSlug === $ptActiveTab); ?>
            <a class="pt-bottom-tab<?= $mActive ? ' active' : '' ?>" href="<?= e(url(['page' => $mSlug])) ?>">
                <?= icon($mIcon, 19) ?>
                <span><?= e($mLabel) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
    <?php endif; ?>

    <?php if (!empty($modal)) { include __DIR__ . '/../partials/modal.php'; } ?>

    <div id="global-confirm-modal" class="modal-backdrop" style="display:none; z-index:300;" role="dialog" aria-modal="true" aria-labelledby="global-confirm-title" aria-describedby="global-confirm-msg">
        <div class="modal-dismiss" data-confirm-close></div>
        <div class="modal" style="width:min(100%, 440px);">
            <div class="modal-head">
                <div>
                    <h2 id="global-confirm-title">Confirm Action</h2>
                    <p>Please confirm before proceeding</p>
                </div>
                <button type="button" class="icon-btn" data-confirm-close aria-label="Close" style="background:transparent; border:none; cursor:pointer; font-size:20px; line-height:1; color:var(--gray-500); padding:4px 8px;">&times;</button>
            </div>
            <div class="modal-body">
                <p id="global-confirm-msg" style="margin:0; font-size:14px; line-height:1.55; color:var(--navy-900);"></p>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" data-confirm-close>Cancel</button>
                <button type="button" id="global-confirm-ok" class="btn btn-primary">Confirm</button>
            </div>
        </div>
    </div>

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
(function () {
    var modal   = document.getElementById('global-confirm-modal');
    var titleEl = document.getElementById('global-confirm-title');
    var msgEl   = document.getElementById('global-confirm-msg');
    var okBtn   = document.getElementById('global-confirm-ok');
    if (!modal || !titleEl || !msgEl || !okBtn) return;

    var pendingForm = null;
    var pendingSubmitter = null;
    var dangerPattern = /\b(delete|remove|disable|deactivate|unlink|cancel|revoke|archive|discharge|clear|reset)\b/i;

    function closeModal() {
        modal.style.display = 'none';
        pendingForm = null;
        pendingSubmitter = null;
    }

    function openModal(form, submitter) {
        pendingForm = form;
        pendingSubmitter = submitter || null;

        var msg = form.getAttribute('data-confirm') || 'Are you sure about this action?';
        var customTitle = form.getAttribute('data-confirm-title');
        var customBtn = form.getAttribute('data-confirm-btn');
        var submitText = (submitter && submitter.textContent ? submitter.textContent.trim() : '');
        var btnLabel = customBtn || submitText || 'Confirm';

        var isDanger = form.getAttribute('data-confirm-danger') === '1'
            || (submitter && submitter.classList && submitter.classList.contains('btn-danger'))
            || dangerPattern.test(btnLabel)
            || dangerPattern.test(msg);

        titleEl.textContent = customTitle || (isDanger ? 'Confirm Action' : 'Confirm Action');
        msgEl.textContent = msg;
        okBtn.textContent = btnLabel;
        okBtn.className = 'btn ' + (isDanger ? 'btn-danger' : 'btn-primary');

        modal.style.display = 'grid';
        okBtn.focus();
    }

    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form || !form.matches || !form.matches('form[data-confirm]')) return;
        if (form.dataset.confirmed === '1') {
            delete form.dataset.confirmed;
            return;
        }
        e.preventDefault();
        openModal(form, e.submitter || null);
    });

    okBtn.addEventListener('click', function () {
        if (!pendingForm) return;
        var form = pendingForm;
        var submitter = pendingSubmitter;
        closeModal();

        form.dataset.confirmed = '1';
        if (submitter && submitter.name) {
            var hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = submitter.name;
            hidden.value = submitter.value || '';
            form.appendChild(hidden);
        }
        HTMLFormElement.prototype.submit.call(form);
    });

    modal.querySelectorAll('[data-confirm-close]').forEach(function (el) {
        el.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.style.display !== 'none') {
            closeModal();
        }
    });
})();
</script>
</body>
</html>
