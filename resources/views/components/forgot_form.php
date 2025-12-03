<main class="page-main" id="forgot">
	<div class="auth-wrap">
		<section class="auth-card">
			<h1 class="auth-head">Forgot your password?</h1>
			<p class="auth-sub">Enter your email and we’ll send you a reset link.</p>

			<?php if (!empty($sent)): ?>
			<p>We’ve sent a reset link if that email exists in our system.</p>
			<p class="links"><a href="/auth/login.php">Back to login</a></p>
			<?php else: ?>
			<form method="post" novalidate>
				<input type="hidden" name="csrf" value="<?= csrf_token() ?>">

				<div class="field">
					<label for="email">Email</label>
					<input id="email" name="email" type="email"
						value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
						placeholder="you@example.com" required
						aria-invalid="<?= !empty($errors['email']) ? 'true' : 'false' ?>">
					<?php if (!empty($errors['email'])): ?>
					<div class="error"><?= htmlspecialchars($errors['email']) ?></div>
					<?php endif; ?>
				</div>

				<div class="actions">
					<button class="btn" type="submit">Send reset link <i class="fa-solid fa-arrow-right"></i></button>
					<div class="links">
						<a href="/login">Back to login</a>
					</div>
				</div>
			</form>
			<?php endif; ?>
		</section>

		<aside class="sidebar">
			<h3>Tip</h3>
			<p>Check your spam folder if you don’t see our message.</p>
		</aside>
	</div>
</main>
<link rel="stylesheet" href="css/login.css">
