<main class="page-main" id="signup">
	<div class="auth-wrap">
		<section class="auth-card">
			<h1 class="auth-head">Create your account</h1>
			<p class="auth-sub">Join readers who grow every day with Bookhub.</p>

			<?php if (!empty($errors['general'])): ?>
			<p class="error"><?= htmlspecialchars($errors['general']) ?></p>
			<?php endif; ?>

			<form method="post" novalidate>
				<!-- CSRF -->
				<input type="hidden" name="csrf" value="<?= csrf_token() ?>">

				<div class="field">
					<label for="name">Name</label>
					<input id="name" name="name"
						value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
						required aria-invalid="<?= !empty($errors['name']) ? 'true' : 'false' ?>">
					<?php if (!empty($errors['name'])): ?>
					<div class="error"><?= htmlspecialchars($errors['name']) ?></div>
					<?php endif; ?>
				</div>

				<div class="field">
					<label for="email">Email</label>
					<input id="email" name="email" type="email"
						value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
						required aria-invalid="<?= !empty($errors['email']) ? 'true' : 'false' ?>">
					<?php if (!empty($errors['email'])): ?>
					<div class="error"><?= htmlspecialchars($errors['email']) ?></div>
					<?php endif; ?>
				</div>

				<div class="field">
					<label for="password">Password</label>
					<input id="password" name="password" type="password"
						minlength="6" required
						aria-invalid="<?= !empty($errors['password']) ? 'true' : 'false' ?>">
					<?php if (!empty($errors['password'])): ?>
					<div class="error"><?= htmlspecialchars($errors['password']) ?></div>
					<?php endif; ?>
				</div>

				<div class="field">
					<label for="confirm">Confirm password</label>
					<input id="confirm" name="confirm" type="password"
						minlength="6" required
						aria-invalid="<?= !empty($errors['confirm']) ? 'true' : 'false' ?>">
					<?php if (!empty($errors['confirm'])): ?>
					<div class="error"><?= htmlspecialchars($errors['confirm']) ?></div>
					<?php endif; ?>
				</div>

				<div class="actions">
					<button class="btn" type="submit">Create account <i class="fa-solid fa-arrow-right"></i></button>
					<div class="links">
						Already have an account? <a href="/login">Sign in</a>
					</div>
				</div>
			</form>
		</section>

		<aside class="sidebar">
			<h3>Why join?</h3>
			<p>Track your reading, save highlights, and get personalized recommendations.</p>
		</aside>
	</div>
</main>
<link rel="stylesheet" href="css/login.css">
