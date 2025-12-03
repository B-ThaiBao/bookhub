<main class="page-main" id="login">
	<div class="auth-wrap">
		<section class="auth-card">
			<h1 class="auth-head">Welcome back</h1>
			<p class="auth-sub">Sign in to continue your reading journey.</p>

			<?php if (!empty($errors['general'])): ?>
			<p class="error"><?= htmlspecialchars($errors['general']) ?></p>
			<?php endif; ?>

			<form method="post" novalidate>
				<!-- CSRF -->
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

				<div class="field">
					<label for="password">Password</label>
					<input id="password" name="password" type="password"
						placeholder="••••••••" required
						aria-invalid="<?= !empty($errors['password']) ? 'true' : 'false' ?>">
					<?php if (!empty($errors['password'])): ?>
					<div class="error"><?= htmlspecialchars($errors['password']) ?></div>
					<?php endif; ?>
				</div>

				<div class="actions">
					<button class="btn" type="submit">Sign in <i class="fa-solid fa-arrow-right"></i></button>
					<div class="links">
						<a href="/forgot">Forgot password?</a>
						<span>·</span>
						<a href="/signup">Create account</a>
					</div>
				</div>
			</form>

			<div class="socials">
				<a href="/oauth_start?provider=google">Continue with Google</a>
				<a href="/oauth_start?provider=facebook">Continue with Facebook</a>
			</div>
		</section>

		<aside class="sidebar">
			<h3>New to Bookhub?</h3>
			<p><a href="/signup">Create an account</a> in seconds and start reading smarter.</p>
		</aside>
	</div>
</main>
<link rel="stylesheet" href="css/login.css">
