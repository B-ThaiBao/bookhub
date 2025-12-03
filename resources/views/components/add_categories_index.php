<section class="page-hero">
	<div class="container">
		<h1 class="page-title">Add Categories</h1>
		<p class="page-sub">Create one or many categories. You can paste multiple names at once.</p>
	</div>
</section>

<section class="ac-wrap">
	<div class="container">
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

		<div class="ac-grid">
			<form class="card ac-form" method="post" action="/add-categories" autocomplete="off">
				<input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
				<div class="field">
					<label for="names">Category names</label>
					<textarea id="names" name="names" rows="8" placeholder="One name per line
						or separate with commas, e.g.
						Fiction
						Philosophy, Psychology, Travel" required><?= htmlspecialchars($_POST['names'] ?? '') ?></textarea>
					<div class="hint">Max 160 characters per name. Duplicates will be skipped.</div>
				</div>
				<div class="actions">
					<button class="btn" type="submit">Add categories</button>
					<a class="btn btn-ghost" href="/admin">Back to admin</a>
				</div>
			</form>

			<div class="card ac-recent">
				<div class="card-head">
					<h3>Recent categories</h3>
					<a class="link" href="/books">View in catalog</a>
				</div>
				<?php if (!$recent): ?>
				<p class="muted">No categories yet.</p>
				<?php else: ?>
				<ul class="cat-list">
					<?php foreach ($recent as $c): ?>
					<li class="cat-item">
						<span class="dot"></span>
						<span class="name"><?= htmlspecialchars($c['name']) ?></span>
						<span class="id">#<?= (int)$c['id'] ?></span>
					</li>
					<?php endforeach; ?>
				</ul>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<link rel="stylesheet" href="css/add_categories.css">
