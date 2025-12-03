<?php
// nếu layout/controller chưa require thì bật lên:
require_once __DIR__ . '/../../../utils/auth.php';

$active = $active ?? '';
$me     = current_user();
$is_admin = is_admin();
$avatar = $me['image_url'] ?? null;
?>
<header class="header">
	<div class="container-fluid main-header">
		<!-- Logo -->
		<div class="logo-container">
			<a href="/">
				<img src="/images/logo.png" alt="Bookhub" class="logo">
			</a>
		</div>

		<!-- Navigation Menu -->
		<nav>
			<div class="navbar navbar-expand-lg navbar-light">
				<button id="navToggle" class="navbar-toggler" type="button" aria-label="Toggle menu" aria-controls="navbarNav" aria-expanded="false">
					<ion-icon name="menu-outline" class="open" aria-hidden="true"></ion-icon>
					<ion-icon name="close-outline" class="close" aria-hidden="true"></ion-icon>
				</button>

				<div class="collapse navbar-collapse" id="navbarNav">
					<ul class="navbar-nav ml-auto">
						<li class="nav-item"><a class="nav-link" href="/#home">Home</a></li>
						<li class="nav-item"><a class="nav-link" href="/#benefits">Benefits</a></li>
						<li class="nav-item"><a class="nav-link" href="/books">Books</a></li>
						<li class="nav-item"><a class="nav-link" href="/authors">Authors</a></li>
						<li class="nav-item"><a class="nav-link" href="/#contact">Contact</a></li>

						<!-- Auth area -->
						<li class="nav-item auth-area">
							<?php if ($is_admin): ?>
							<a class="nav-link" href="/admin">Admin</a>
							<?php endif; ?>
							<?php if ($me): ?>
							<a class="nav-link logout" href="/logout">Logout</a>
							<a class="avatar" href="/profile" title="<?= htmlspecialchars($me['name']) ?>">
								<?php if ($avatar): ?>
								<img src="<?= htmlspecialchars($avatar) ?>" alt="<?= htmlspecialchars($me['name']) ?>">
								<?php else: ?>
								<span class="avatar-fallback"><?= strtoupper(mb_substr($me['name'] ?? 'U', 0, 1)) ?></span>
								<?php endif; ?>
							</a>
							<?php else: ?>
							<a class="nav-link" href="/login">Login</a>
							<?php endif; ?>
						</li>
					</ul>
				</div>
			</div>
		</nav>
	</div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function () {
	const btn = document.getElementById('navToggle');
	const box = document.getElementById('navbarNav');
	if (!btn || !box) return;

	function openMenu(){ box.classList.add('is-open'); btn.classList.add('active'); btn.setAttribute('aria-expanded','true'); }
	function closeMenu(){ box.classList.remove('is-open'); btn.classList.remove('active'); btn.setAttribute('aria-expanded','false'); }
	function toggleMenu(){ box.classList.contains('is-open') ? closeMenu() : openMenu(); }

	btn.addEventListener('click', e => { e.stopPropagation(); toggleMenu(); });
	box.addEventListener('click', e => { if (e.target.closest('a.nav-link')) closeMenu(); });
	document.addEventListener('click', e => { if (!box.contains(e.target) && !btn.contains(e.target)) closeMenu(); });
	window.addEventListener('resize', () => { if (window.innerWidth >= 992) closeMenu(); });
});
</script>
<link rel="stylesheet" href="css/header.css">
