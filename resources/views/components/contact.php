<section class="contact" id="contact">
	<div class="contact__wrap">
		<header class="contact__head">
			<p class="eyebrow">Contact</p>
			<h2 class="contact__title">Write me anything</h2>
			<div class="contact__divider" aria-hidden="true"></div>
		</header>

		<?php if (!empty($messages['ok'])): ?>
		<div class="alert alert--ok">
			<?php foreach ($messages['ok'] as $m): ?><div><?= htmlspecialchars($m) ?></div><?php endforeach; ?>
		</div>
		<?php endif; ?>
		<?php if (!empty($messages['err'])): ?>
		<div class="alert alert--err">
			<?php foreach ($messages['err'] as $m): ?><div><?= htmlspecialchars($m) ?></div><?php endforeach; ?>
		</div>
		<?php endif; ?>

		<div class="contact__grid">
			<form class="contact__form" action="/contact" method="post" novalidate>
				<input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
				<label class="field">
					<input type="text" name="name" placeholder="Your Name" required
						value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
				</label>
				<label class="field">
					<input type="email" name="email" placeholder="Your Email" required
						value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
				</label>
				<label class="field">
					<input type="text" name="subject" placeholder="Your Subject" required
						value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>">
				</label>
				<label class="field field--textarea">
					<textarea name="message" placeholder="Your Message" rows="6" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
				</label>
				<button class="btn btn--primary" type="submit">Send Now</button>
			</form>

			<aside class="contact__info">
				<dl class="info">
					<dt>Address:</dt>
					<dd>1A/4 Bach Dang<br>HCM City, Vietnam</dd>

					<dt>Phone:</dt>
					<dd>(+84) 902968720</dd>

					<dt>Email:</dt>
					<dd><a href="mailto:support@bookhub.com">support@bookhub.com</a></dd>
				</dl>

				<div class="socials">
					<h3>Connect book socials</h3>
					<nav class="socials__list">
						<a class="socials__item" href="https://facebook.com" aria-label="Facebook">
							<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true">
								<path d="M22 12a10 10 0 1 0-11.6 9.9v-7H7.7V12h2.7V9.7c0-2.7 1.6-4.2 4-4.2 1.2 0 2.5.2 2.5.2v2.7h-1.4c-1.4 0-1.8.9-1.8 1.8V12h3l-.5 2.9h-2.5v7A10 10 0 0 0 22 12z" fill="#fff"/>
							</svg>
						</a>
						<a class="socials__item" href="https://linkedin.com" aria-label="LinkedIn">
							<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true">
								<path d="M4.98 3.5a2.5 2.5 0 1 1 0 5.001 2.5 2.5 0 0 1 0-5zM3 9h4v12H3zM14.5 9c-2.2 0-3.5 1.2-3.5 3.1V21h4v-6.1c0-1 .7-1.9 1.9-1.9 1.1 0 1.7.8 1.7 1.9V21h4v-6.5C22 11 20.6 9 18 9c-1.5 0-2.6.6-3.2 1.5V9h-0.3z" fill="#fff"/>
							</svg>
						</a>
					</nav>
				</div>
			</aside>
		</div>
	</div>
</section>
<link rel="stylesheet" href="css/contact.css">
