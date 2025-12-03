<section class="lf-wrap">
	<div class="lf-card">
		<img class="lf-illust" src="https://cohota.com/images/404_notfound.svg" alt="Login failed illustration">
		<h1 class="lf-title">Login Failed</h1>

		<?php if (!empty($reason)): ?>
		<p class="lf-sub"><?= htmlspecialchars($reason) ?></p>
		<?php else: ?>
		<p class="lf-sub">We couldn’t sign you in. Please check and try again.</p>
		<?php endif; ?>

		<a class="btn lf-btn" href="/login"><i class="fa-solid fa-arrow-left"></i> Back to login</a>
	</div>
</section>

<link rel="stylesheet" href="css/login_failed.css">
