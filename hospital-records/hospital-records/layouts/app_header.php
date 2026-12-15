<?php
/** @var string $role @var array $nav @var string $page @var string $title */
if (!empty($_GET['clear_sim'])) {
    unset($_SESSION['sim_messages']);
}
if (!empty($_SESSION['sim_messages']) && is_array($_SESSION['sim_messages'])) {
    $_SESSION['sim_messages'] = array_values(array_filter($_SESSION['sim_messages'], static fn ($m) => ($m['channel'] ?? '') === 'SMS'));
}
$name   = current_user_name($role);
$notes  = $state['notifications'][$role] ?? [];
$unread = count(array_filter($notes, static fn ($n) => is_array($n) && empty($n[3])));
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> · <?= e(APP_NAME) ?> (Zamboanga City)</title>
    <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
    <style>
        /* Topbar User Avatar Dropdown (Settings & Logout across all roles) */
        .account-menu-wrap {
            position: relative;
            display: inline-flex;
            align-items: center;
        }
        .account-avatar-btn {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--teal-700, #0f766e);
            color: #ffffff;
            border: none;
            font-weight: 800;
            font-size: 13.5px;
            letter-spacing: 0.02em;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.16);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
            font-family: inherit;
            padding: 0;
        }
        .account-avatar-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.22);
        }
        .account-avatar-chevron {
            position: absolute;
            bottom: -2px;
            right: -3px;
            width: 17px;
            height: 17px;
            border-radius: 50%;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.16);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--teal-700, #0f766e);
            transition: transform 0.18s ease;
        }
        .account-menu-wrap.open .account-avatar-chevron {
            transform: rotate(180deg);
        }
        .account-dropdown-card {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            min-width: 265px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 18px 36px -10px rgba(15, 23, 42, 0.18), 0 4px 12px -2px rgba(15, 23, 42, 0.08);
            padding: 8px 0;
            z-index: 500;
            display: none;
        }
        .account-menu-wrap.open .account-dropdown-card {
            display: block;
            animation: acctMenuFade 0.14s ease-out;
        }
        @keyframes acctMenuFade {
            from { opacity: 0; transform: translateY(-5px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .account-dropdown-head {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px 14px;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 6px;
        }
        .account-dropdown-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--teal-700, #0f766e);
            color: #ffffff;
            font-weight: 800;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .account-dropdown-meta {
            min-width: 0;
            flex: 1;
        }
        .account-dropdown-name {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .account-dropdown-role {
            display: block;
            font-size: 12.5px;
            color: #64748b;
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .account-dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 10px 18px;
            font-size: 14px;
            font-weight: 500;
            color: #1e293b;
            background: transparent;
            border: none;
            text-align: left;
            text-decoration: none;
            cursor: pointer;
            font-family: inherit;
            transition: background 0.12s ease;
        }
        .account-dropdown-item:hover {
            background: #f8fafc;
            text-decoration: none;
        }
        .account-dropdown-item svg {
            width: 18px;
            height: 18px;
            color: #64748b;
            flex-shrink: 0;
        }
        .account-dropdown-item.is-logout {
            color: #e11d48;
            font-weight: 600;
        }
        .account-dropdown-item.is-logout svg {
            color: #e11d48;
        }
        .account-dropdown-item.is-logout:hover {
            background: #fff1f2;
        }
    </style>
    <script src="assets/js/ph_address.js?v=<?= filemtime(__DIR__ . '/../assets/js/ph_address.js') ?>"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        function colorizeAsterisks(context) {
            (context || document).querySelectorAll('.field-label, label').forEach(function(el) {
                if (el.querySelector('.req-star')) return;
                el.childNodes.forEach(function(node) {
                    if (node.nodeType === 3 && node.nodeValue && node.nodeValue.indexOf('*') !== -1) {
                        var wrap = document.createElement('span');
                        wrap.innerHTML = node.nodeValue.replace(/\*/g, '<span class="req-star" style="color:#dc2626; font-weight:700;">*</span>');
                        el.replaceChild(wrap, node);
                    }
                });
            });
        }
        colorizeAsterisks();
        window.addEventListener('load', function() { colorizeAsterisks(); });
        var obs = new MutationObserver(function() { colorizeAsterisks(); });
        obs.observe(document.body, { childList: true, subtree: true });
    });
    </script>
</head>
<body>
<div class="sidebar-backdrop" id="sidebar-backdrop"></div>
<div class="app-shell doc-portal<?= $role === 'Patient' ? ' pt-portal' : '' ?>">
    <?php
    $isSettingsView = in_array($page, ['settings', 'profile'], true);
    $settingsFlow   = (string) ($_GET['flow'] ?? '');
    $activeSettingsTab = ((string) ($_GET['tab'] ?? 'profile') === 'security' || in_array($settingsFlow, ['verify_phone', 'verify_email'], true)) ? 'security' : 'profile';
    $portalBackLabel = $role === 'Staff' ? 'Front Desk' : ($role . ' Portal');
    ?>
    <aside class="sidebar" id="app-sidebar">
        <a class="doc-rail-logo" href="<?= e(url(['page' => 'dashboard'])) ?>" aria-label="West Metro Medical Center">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
        </a>
        <?php if ($isSettingsView): ?>
            <div style="width:100%; padding:0 0 12px; margin-bottom:10px; border-bottom:1px solid rgba(255,255,255,0.1);">
                <a href="<?= e(url(['page' => 'dashboard'])) ?>"
                   title="Back to <?= e($portalBackLabel) ?>"
                   style="display:flex; flex-direction:column; align-items:center; justify-content:center; gap:6px; width:100%; padding:10px 6px; border-radius:14px; background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.14); color:#e2e8f0; font-size:11px; font-weight:600; line-height:1.2; text-align:center; text-decoration:none; transition:background 0.15s;"
                   onmouseover="this.style.background='rgba(255,255,255,0.15)'"
                   onmouseout="this.style.background='rgba(255,255,255,0.08)'">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 12H5M12 19l-7-7 7-7"/>
                    </svg>
                    <span>Back</span>
                </a>
            </div>
            <div class="role-chip"><span>Account</span> Settings</div>
            <nav>
                <a class="nav-item <?= $activeSettingsTab === 'profile' ? 'active' : '' ?>" href="<?= e(url(['page' => 'settings', 'tab' => 'profile'])) ?>">
                    <?= icon('user') ?>
                    <span>Profile</span>
                    <?= $activeSettingsTab === 'profile' ? icon('chevron', 15) : '' ?>
                </a>
                <a class="nav-item <?= $activeSettingsTab === 'security' ? 'active' : '' ?>" href="<?= e(url(['page' => 'settings', 'tab' => 'security'])) ?>">
                    <?= icon('shield') ?>
                    <span>Security</span>
                    <?= $activeSettingsTab === 'security' ? icon('chevron', 15) : '' ?>
                </a>
            </nav>
        <?php else: ?>
            <div class="role-chip"><span><?= e($role === 'Staff' ? 'Front Desk' : $role) ?></span> Portal</div>
            <nav>
                <?php foreach ($nav as [$label, $iconName, $slug]): $active = $slug === ($navActive ?? $page); ?>
                    <a class="nav-item <?= $active ? 'active' : '' ?>" href="<?= e(url(['page' => $slug])) ?>">
                        <?= icon($iconName) ?>
                        <span><?= e($label) ?></span>
                        <?= $active ? icon('chevron', 15) : '' ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>
        <div class="support-card">
            <span class="support-icon"><?= icon('shield') ?></span>
            <strong>West Metro Medical Center</strong>
            <p>Veterans Ave. Ext., Zamboanga City · Data Privacy Act Compliant.</p>
        </div>
        <p class="sidebar-footer">WMMC Records System · Zamboanga City</p>
    </aside>

    <div class="main-shell">
        <header class="topbar">
            <button type="button" class="icon-btn nav-toggle" id="nav-toggle" aria-label="Open menu" aria-controls="app-sidebar" aria-expanded="false"><?= icon('menu', 22) ?></button>
            <?php if ($role === 'Patient'):
                $ptTopInfo  = function_exists('resolve_patient_identity') ? resolve_patient_identity($state) : ['name' => $name, 'id' => (string) ($_SESSION['user_id'] ?? '')];
                $ptTopRec   = $ptTopInfo['record'] ?? null;
                $ptTopMrn   = $ptTopRec ? patient_mrn_display($ptTopRec) : format_mrn($ptTopInfo['id'] ?? ($_SESSION['active_patient_mrn'] ?? ''));
                $ptTopFirst = explode(' ', trim((string) ($ptTopInfo['name'] ?? $name)))[0] ?: 'Patient';
            ?>
            <div class="mobile-brand pt-mobile-brand"><span class="pt-plus-mark">+</span> <strong>West Metro</strong></div>
            <div class="pt-topbar-ident">
                <?= e($ptTopMrn !== '' ? $ptTopMrn : 'PATIENT') ?> · <?= e($ptTopFirst) ?>
            </div>
            <?php else: ?>
            <div class="mobile-brand"><?= logo() ?></div>
            <?php endif; ?>
            <div class="top-actions">
                <div class="doc-brand-block">
                    <strong>West Metro</strong>
                    <span>Medical Center · ZC</span>
                </div>
                <div class="top-divider"></div>
                <details class="notif">
                    <?php if ($role === 'Patient'): ?>
                    <summary class="btn btn-secondary pt-top-alerts" aria-label="Alerts">
                        Alerts<?= $unread ? '<span class="pt-alerts-dot"></span>' : '' ?>
                    </summary>
                    <?php else: ?>
                    <summary class="icon-btn" aria-label="Notifications">
                        <?= icon('bell') ?><?= $unread ? '<span class="notification"></span>' : '' ?>
                    </summary>
                    <?php endif; ?>
                    <div class="notif-panel">
                        <div class="notif-head">
                            <strong>Notifications</strong>
                            <span><?= $unread ? e((string) $unread) . ' unread' : 'All caught up' ?></span>
                        </div>
                        <?php foreach ($notes as $n): if (!is_array($n) || !isset($n[0])) continue; ?>
                            <div class="notif-item<?= !empty($n[3]) ? '' : ' unread' ?>">
                                <strong><?= e((string) $n[0]) ?></strong>
                                <p><?= e((string) ($n[1] ?? '')) ?></p>
                                <small><?= e((string) ($n[2] ?? 'Just now')) ?></small>
                            </div>
                        <?php endforeach; ?>
                        <?php if (!$notes): ?><p class="notif-empty">No notifications.</p><?php endif; ?>
                        <?php if ($unread): ?>
                            <form method="post" action="index.php" class="notif-foot">
                                <input type="hidden" name="action" value="read_notifications">
                                <input type="hidden" name="return" value="<?= e(url($_GET)) ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="text-link">Mark all as read</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </details>
                <div class="top-divider"></div>
                <?php
                // Portal Switcher (Rules 1, 2, 5)
                $userId     = (string) ($_SESSION['user_id'] ?? '');
                $activeRole = $role;
                $loginRole  = (string) ($_SESSION['login_role'] ?? $activeRole);

                $myAvailableRoles = ($userId !== '' && function_exists('db_get_available_portals'))
                    ? db_get_available_portals($userId)
                    : [$activeRole];

                $portalLabels = [
                    'Admin'   => 'Admin portal',
                    'Doctor'  => 'Doctor portal',
                    'Staff'   => 'Front desk',
                    'Cashier' => 'Cashier portal',
                    'Patient' => 'My patient records',
                ];

                if (count($myAvailableRoles) > 1):
                ?>
                    <div class="portal-switcher-dropdown" style="display:inline-flex; align-items:center; gap:6px; background:#f1f5f9; padding:3px 8px; border-radius:20px; border:1px solid var(--gray-200); margin-right:8px;">
                        <label for="header-portal-select" style="font-size:10.5px; font-weight:800; color:var(--gray-500); text-transform:uppercase; letter-spacing:0.5px; padding-left:4px; margin:0; cursor:pointer;">PORTAL:</label>
                        <div style="position:relative; display:inline-flex; align-items:center;">
                            <select id="header-portal-select"
                                    aria-label="Switch active portal"
                                    onchange="handlePortalSwitch(this)"
                                    style="height:26px; padding:0 24px 0 10px; font-size:11.5px; font-weight:700; color:var(--teal-800); background:#fff; border:1px solid var(--gray-300); border-radius:14px; outline:none; cursor:pointer; appearance:none; -webkit-appearance:none; -moz-appearance:none; max-width:200px;">
                                <?php foreach ($myAvailableRoles as $rOpt):
                                    $isActiveOpt = ($rOpt === $activeRole);
                                    $optLabel    = $portalLabels[$rOpt] ?? $rOpt;
                                    // Rule 2: Switching INTO Admin always requires password; switching to patient requires password.
                                    $isToAdmin       = ($rOpt === 'Admin');
                                    $isToPatient     = ($rOpt === 'Patient');
                                    $isFromPt        = ($activeRole === 'Patient' && in_array($rOpt, ['Staff', 'Doctor', 'Cashier', 'Admin'], true));
                                    $isDiffFromLogin = ($rOpt !== $loginRole);
                                    $needsPw         = ($isToAdmin || $isToPatient || $isFromPt || $isDiffFromLogin);
                                ?>
                                    <option value="<?= e($rOpt) ?>"
                                            data-needs-pw="<?= $needsPw ? '1' : '0' ?>"
                                            data-label="<?= e($optLabel) ?>"
                                            <?= $isActiveOpt ? 'selected' : '' ?>>
                                        <?= e($optLabel) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <span style="position:absolute; right:7px; pointer-events:none; color:var(--teal-700); display:flex; align-items:center;">
                                <?= icon('down', 12) ?>
                            </span>
                        </div>
                    </div>
                    <!-- Hidden form for direct role switch when password is not required -->
                    <form id="header-direct-role-switch-form" method="post" action="index.php" style="display:none;">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="switch_active_role">
                        <input type="hidden" name="target_role" id="header-direct-target-role" value="">
                    </form>
                <?php endif; ?>
                <?php
                if ($role === 'Patient' && function_exists('db_get_account_linked_patients') && $userId !== '') {
                    $linkedProfiles = db_get_account_linked_patients($userId);
                    $activePid      = (string) ($_SESSION['active_patient_id'] ?? '');
                    if (count($linkedProfiles) > 1) {
                ?>
                    <div class="patient-profile-dropdown" style="display:inline-flex; align-items:center; gap:6px; background:#f1f5f9; padding:3px 8px; border-radius:20px; border:1px solid var(--gray-200); margin-right:8px;">
                        <label for="header-profile-select" style="font-size:10.5px; font-weight:800; color:var(--gray-500); text-transform:uppercase; letter-spacing:0.5px; padding-left:4px; margin:0; cursor:pointer;">Profile:</label>
                        <div style="position:relative; display:inline-flex; align-items:center;">
                            <select id="header-profile-select"
                                    aria-label="Switch active patient profile"
                                    onchange="if (this.value) window.location.href = this.value;"
                                    style="height:26px; padding:0 24px 0 10px; font-size:11.5px; font-weight:700; color:var(--teal-800); background:#fff; border:1px solid var(--gray-300); border-radius:14px; outline:none; cursor:pointer; appearance:none; -webkit-appearance:none; -moz-appearance:none; max-width:340px;">
                                <?php foreach ($linkedProfiles as $lp):
                                    $isCur = strcasecmp((string) $lp['patient_id'], $activePid) === 0;
                                    $pTag = $lp['is_primary'] ? 'Self' : ($lp['relationship_label'] ?: 'Dependent');
                                    $lpMrn = format_mrn($lp['mrn'] ?: $lp['patient_id']);
                                    $lpFullName = (string) $lp['patient_name'];
                                ?>
                                    <option value="<?= e(url_with(['switch_patient' => $lp['patient_id']])) ?>" <?= $isCur ? 'selected' : '' ?>>
                                        <?= e($lpFullName) ?> (<?= e($lpMrn) ?>) · <?= e($pTag) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <span style="position:absolute; right:7px; pointer-events:none; color:var(--teal-700); display:flex; align-items:center;">
                                <?= icon('down', 12) ?>
                            </span>
                        </div>
                    </div>
                <?php
                    }
                }
                $headerDisplayName = ($role === 'Patient' && !empty($_SESSION['active_patient_name'])) ? (string) $_SESSION['active_patient_name'] : $name;
                $activeMrn = format_mrn($_SESSION['active_patient_mrn'] ?? '');
                $headerDisplaySub  = ($role === 'Patient' && $activeMrn !== '') ? $activeMrn : current_user_title($role);
                $headerInitials    = initials($headerDisplayName, 2);
                ?>
                <div class="account-menu-wrap" id="account-menu-wrap">
                    <?php
                        if ($role === 'Doctor') {
                            $docNameParts = preg_split('/\s+/', trim(preg_replace('/^Dr\.?\s*/i', '', $headerDisplayName))) ?: [];
                            $pillShortName = 'Dr. ' . ($docNameParts ? end($docNameParts) : $headerDisplayName);
                        } else {
                            $nameParts = preg_split('/\s+/', trim($headerDisplayName)) ?: [];
                            $pillShortName = count($nameParts) >= 2 ? ($nameParts[0] . ' ' . end($nameParts)) : $headerDisplayName;
                        }
                    ?>
                    <button type="button" class="doc-account-pill" id="account-avatar-btn" aria-label="Account menu, <?= e($pillShortName) ?>" aria-expanded="false" aria-haspopup="true">
                        <span class="doc-account-pill-av"><?= e($headerInitials) ?></span>
                        <span class="doc-account-pill-name"><?= e($pillShortName) ?></span>
                    </button>
                    <div class="account-dropdown-card" id="account-dropdown-card" role="menu">
                        <div class="account-dropdown-head">
                            <div class="account-dropdown-avatar"><?= e($headerInitials) ?></div>
                            <div class="account-dropdown-meta">
                                <span class="account-dropdown-name" title="<?= e($headerDisplayName) ?>"><?= e($headerDisplayName) ?></span>
                                <span class="account-dropdown-role" title="<?= e($headerDisplaySub) ?>"><?= e($headerDisplaySub) ?></span>
                            </div>
                        </div>
                        <a href="<?= e(url(['page' => 'settings', 'tab' => 'profile'])) ?>" class="account-dropdown-item" role="menuitem">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span>Settings</span>
                        </a>
                        <form method="post" action="index.php" style="margin:0;">
                            <input type="hidden" name="action" value="logout">
                            <?= csrf_field() ?>
                            <button type="submit" class="account-dropdown-item is-logout" role="menuitem">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Role Switch Password Modal -->
            <div id="role-switch-password-modal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.6); backdrop-filter:blur(3px); z-index:9999; align-items:center; justify-content:center;">
                <div style="background:#ffffff; border-radius:14px; width:90%; max-width:400px; box-shadow:0 20px 25px -5px rgba(0,0,0,0.25); overflow:hidden; border:1px solid #cbd5e1;">
                    <div style="padding:16px 20px; border-bottom:1px solid #e2e8f0; display:flex; align-items:center; justify-content:space-between; background:#f8fafc;">
                        <div style="display:flex; align-items:center; gap:8px;">
                            <span style="color:#0f766e;"><?= icon('shield', 20) ?></span>
                            <strong style="font-size:14.5px; color:#0f172a;">Confirm Password to Switch</strong>
                        </div>
                        <button type="button" onclick="closeRoleSwitchModal()" style="border:0; background:none; color:#64748b; font-size:22px; cursor:pointer; line-height:1;">&times;</button>
                    </div>
                    <form method="post" action="index.php" style="padding:20px 20px 24px; display:grid; gap:16px; margin:0;">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="switch_active_role">
                        <input type="hidden" name="target_role" id="role-switch-target-input" value="">
                        <p id="role-switch-prompt-text" style="font-size:13px; color:#475569; margin:0; line-height:1.45;">
                            Switching into this portal requires re-entering your account password.
                        </p>
                        <label class="field" style="display:grid; gap:6px; margin:0;">
                            <span class="field-label" style="font-size:12px; font-weight:700; color:#334155;">Account Password *</span>
                            <input type="password" name="password" id="role-switch-pw-input" required class="form-control" style="height:38px; border:1px solid #cbd5e1; border-radius:8px; padding:0 12px; font-size:14px;" placeholder="Enter account password">
                        </label>
                        <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:6px;">
                            <button type="button" onclick="closeRoleSwitchModal()" class="btn btn-secondary btn-sm" style="height:34px; padding:0 14px;">Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm" style="height:34px; padding:0 16px;">Verify &amp; Switch</button>
                        </div>
                    </form>
                </div>
            </div>
            <script>
            function handlePortalSwitch(sel) {
                if (!sel) return;
                var opt = sel.options[sel.selectedIndex];
                var targetRole = opt ? opt.value : '';
                var currentRole = '<?= e($activeRole) ?>';
                if (!targetRole || targetRole === currentRole) return;

                var needsPw = opt.getAttribute('data-needs-pw') === '1';
                var roleLabel = opt.getAttribute('data-label') || targetRole;

                if (needsPw) {
                    // Reset select display back to current active role while password modal is pending
                    sel.value = currentRole;
                    openRoleSwitchModal(targetRole, roleLabel);
                } else {
                    var form = document.getElementById('header-direct-role-switch-form');
                    var input = document.getElementById('header-direct-target-role');
                    if (form && input) {
                        input.value = targetRole;
                        form.submit();
                    }
                }
            }
            function openRoleSwitchModal(targetRole, roleLabel) {
                var modal = document.getElementById('role-switch-password-modal');
                var targetInput = document.getElementById('role-switch-target-input');
                var promptText = document.getElementById('role-switch-prompt-text');
                var pwInput = document.getElementById('role-switch-pw-input');
                if (!modal || !targetInput) return;
                targetInput.value = targetRole;
                if (promptText) {
                    promptText.textContent = 'Switching into ' + roleLabel + ' requires re-entering your account password.';
                }
                if (pwInput) {
                    pwInput.value = '';
                }
                modal.style.display = 'flex';
                setTimeout(function() { if (pwInput) pwInput.focus(); }, 100);
            }
            function closeRoleSwitchModal() {
                var modal = document.getElementById('role-switch-password-modal');
                if (modal) modal.style.display = 'none';
            }
            </script>
        </header>
        <main class="page-content">
            <?= render_sim_banners() ?>
