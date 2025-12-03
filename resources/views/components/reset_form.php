<main class="page-main" id="reset">
	<div class="auth-wrap">
		<section class="auth-card">
			<h1 class="auth-head">Set a new password</h1>

			<?php if (!empty($done)): ?>
			<p>Your password has been updated.</p>
			<p class="links"><a href="/login">Sign in</a></p>
			<?php else: ?>
			<?php if (!empty($errors['general'])): ?>
			<p class="error"><?= htmlspecialchars($errors['general']) ?></p>
			<?php endif; ?>

			<form method="post" novalidate>
				<input type="hidden" name="csrf" value="<?= csrf_token() ?>">
				<input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

				<div class="field">
					<label for="password">New password</label>
					<input id="password" name="password" type="password" minlength="6" required
						aria-invalid="<?= !empty($errors['password']) ? 'true' : 'false' ?>">
					<?php if (!empty($errors['password'])): ?>
					<div class="error"><?= htmlspecialchars($errors['password']) ?></div>
					<?php endif; ?>
				</div>

				<div class="field">
					<label for="confirm">Confirm new password</label>
					<input id="confirm" name="confirm" type="password" minlength="6" required
						aria-invalid="<?= !empty($errors['confirm']) ? 'true' : 'false' ?>">
					<?php if (!empty($errors['confirm'])): ?>
					<div class="error"><?= htmlspecialchars($errors['confirm']) ?></div>
					<?php endif; ?>
				</div>

				<div class="actions">
					<button class="btn" type="submit">Update password</button>
					<div class="links"><a href="/login">Back to login</a></div>
				</div>
			</form>
			<?php endif; ?>
		</section>

		<aside class="sidebar">
			<h3>Security</h3>
			<p>Please do not share your password with anyone.</p>
		</aside>
	</div>
</main>
