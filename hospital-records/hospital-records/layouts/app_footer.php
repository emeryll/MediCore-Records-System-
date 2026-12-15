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
        <div class="modal" style="width:min(100%, 440px); border-radius:16px; overflow:hidden; box-shadow:0 24px 48px -12px rgba(15, 23, 42, 0.28);">
            <div style="padding:24px 24px 20px; display:flex; align-items:flex-start; gap:16px; position:relative;">
                <div id="global-confirm-icon" style="width:44px; height:44px; border-radius:12px; display:flex; align-items:center; justify-content:center; flex:0 0 44px; background:var(--teal-50); color:var(--teal-700);">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg>
                </div>
                <div style="flex:1; min-width:0; padding-right:24px;">
                    <h2 id="global-confirm-title" style="margin:0; font-size:17px; font-weight:800; color:var(--navy-900); line-height:1.3;">Confirm Action</h2>
                    <p id="global-confirm-msg" style="margin:8px 0 0; font-size:13.5px; line-height:1.55; color:var(--gray-600);"></p>
                </div>
                <button type="button" data-confirm-close aria-label="Close" style="position:absolute; top:16px; right:16px; width:30px; height:30px; border-radius:8px; border:0; background:transparent; color:var(--gray-500); font-size:20px; line-height:1; cursor:pointer; display:inline-flex; align-items:center; justify-content:center;">&times;</button>
            </div>
            <div class="modal-actions" style="padding:14px 24px; background:var(--gray-50); border-top:1px solid var(--gray-200); display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" class="btn btn-secondary" data-confirm-close style="min-width:92px;">Cancel</button>
                <button type="button" id="global-confirm-ok" class="btn btn-primary" style="min-width:116px;">Confirm</button>
            </div>
        </div>
    </div>

    <?php if (!empty($toast)):
        $isErrToast = (bool) preg_match('/\b(already registered|already exists|failed|cannot|invalid|error|blocked|unable|not found|denied|please enter|required|expired)\b/i', (string) $toast);
    ?>
        <div class="toast<?= $isErrToast ? ' toast-error' : '' ?>" role="<?= $isErrToast ? 'alert' : 'status' ?>"<?= $isErrToast ? ' style="border-left:4px solid #dc2626; background:#fef2f2; color:#991b1b;"' : '' ?>>
            <span<?= $isErrToast ? ' style="background:#fee2e2; color:#dc2626;"' : '' ?>><?= icon($isErrToast ? 'alert' : 'shield', 17) ?></span>
            <div>
                <strong<?= $isErrToast ? ' style="color:#991b1b;"' : '' ?>><?= $isErrToast ? 'Action failed' : 'Action completed' ?></strong>
                <p<?= $isErrToast ? ' style="color:#7f1d1d;"' : '' ?>><?= e($toast) ?></p>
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
    var iconEl  = document.getElementById('global-confirm-icon');
    var okBtn   = document.getElementById('global-confirm-ok');
    if (!modal || !titleEl || !msgEl || !okBtn) return;

    var pendingForm = null;
    var pendingSubmitter = null;
    var dangerPattern = /\b(delete|remove|disable|deactivate|unlink|cancel|revoke|archive|discharge|clear|reset|no-show)\b/i;
    var warnSvg = '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/><path d="M12 9v4M12 17h.01"/></svg>';
    var infoSvg = '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 4.5 6v5.5c0 4.5 3.2 8 7.5 9.5 4.3-1.5 7.5-5 7.5-9.5V6z"/><path d="m9 12 2.2 2.2L15.5 10"/></svg>';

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

        titleEl.textContent = customTitle || 'Confirm Action';
        msgEl.textContent = msg;
        okBtn.textContent = btnLabel;
        okBtn.className = 'btn ' + (isDanger ? 'btn-danger' : 'btn-primary');
        if (iconEl) {
            iconEl.innerHTML = isDanger ? warnSvg : infoSvg;
            iconEl.style.background = isDanger ? '#fee2e2' : 'var(--teal-50)';
            iconEl.style.color = isDanger ? '#dc2626' : 'var(--teal-700)';
        }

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
