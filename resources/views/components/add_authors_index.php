<?php
$defaultAvatar = 'https://cdn-icons-png.flaticon.com/512/149/149071.png';
?>

<section class="page-hero">
	<div class="container">
		<h1 class="page-title">Add Authors</h1>
		<p class="page-sub">Create author profiles with name, slug, avatar and bio.</p>
	</div>
</section>

<section class="aa-wrap">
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

		<div class="aa-grid">
			<form class="card aa-form" method="post" action="/add-authors" autocomplete="off" enctype="multipart/form-data">
				<input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

				<div class="two-cols">
					<div class="left">
						<div class="field">
							<label for="name">Name <span class="req">*</span></label>
							<input id="name" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required placeholder="e.g. Haruki Murakami">
							<div class="hint">Required. Max 255 chars.</div>
						</div>

						<div class="field">
							<label for="slug">Slug</label>
							<input id="slug" name="slug" value="<?= htmlspecialchars($_POST['slug'] ?? '') ?>" placeholder="auto-generated from name">
							<div class="hint">Leave blank to auto-generate from name.</div>
						</div>

						<div class="field">
							<label for="image">Avatar image</label>
							<input id="image" name="image" type="file" accept="image/*">
							<div class="hint">Optional. Upload an avatar (JPG/PNG/WEBP, up to ~2MB). Leave empty to use default avatar.</div>
						</div>
					</div>

					<div class="right">
						<div class="preview">
							<img
								id="imgPreview"
								src="<?= htmlspecialchars($defaultAvatar) ?>"
								alt="Preview"
							>
						</div>
					</div>
				</div>

				<div class="field">
					<label for="bio">Bio</label>
					<textarea id="bio" name="bio" rows="6" placeholder="Short biography..."><?= htmlspecialchars($_POST['bio'] ?? '') ?></textarea>
				</div>

				<div class="actions">
					<button class="btn" type="submit">Create author</button>
					<a class="btn btn-ghost" href="/admin">Back to admin</a>
				</div>
			</form>

			<div class="card aa-recent">
				<div class="card-head">
					<h3>Recent authors</h3>
					<a class="link" href="/authors">View all</a>
				</div>
				<?php if (!$recent): ?>
				<p class="muted">No authors yet.</p>
				<?php else: ?>
				<ul class="auth-list">
					<?php foreach ($recent as $a): ?>
					<a class="auth-item" href="/authors?slug=<?= htmlspecialchars($a['slug']) ?>">
						<img
							class="avatar"
							src="<?= htmlspecialchars($a['image_url'] ?: $defaultAvatar) ?>"
							alt="<?= htmlspecialchars($a['name']) ?>"
						>
						<div class="meta">
							<div class="name"><?= htmlspecialchars($a['name']) ?></div>
							<div class="slug">/authors?slug=<?= htmlspecialchars($a['slug']) ?></div>
						</div>
						<div class="id">#<?= (int)$a['id'] ?></div>
					</a>
					<?php endforeach; ?>
				</ul>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<link rel="stylesheet" href="css/add_authors.css">

<script>
/* Auto-slug from name + avatar preview */
(function(){
	const nameInput = document.getElementById('name');
	const slugInput = document.getElementById('slug');

	function toSlug(s){
		// approximate server-side slugify in JS
		s = s.normalize('NFD').replace(/[\u0300-\u036f]/g,'');
		s = s.toLowerCase().replace(/[^a-z0-9]+/g,'-')
			.replace(/^-+|-+$/g,'')
			.replace(/-+/g,'-');
		return s || 'author';
	}

	if (nameInput && slugInput) {
		nameInput.addEventListener('input', () => {
			if (slugInput.value.trim() === '' || slugInput.dataset.touched !== '1'){
				slugInput.value = toSlug(nameInput.value);
			}
		});
		slugInput.addEventListener('input', () => { slugInput.dataset.touched = '1'; });
	}

	// Avatar preview from file upload
	const imgInput = document.getElementById('image');
	const imgPrev  = document.getElementById('imgPreview');
	const defaultAvatar = <?= json_encode($defaultAvatar) ?>;

	if (imgInput && imgPrev){
		imgInput.addEventListener('change', () => {
			const file = imgInput.files && imgInput.files[0];
			if (!file) {
				imgPrev.src = defaultAvatar;
				return;
			}
			if (!file.type.startsWith('image/')) {
				alert('Please select a valid image file.');
				imgInput.value = '';
				imgPrev.src = defaultAvatar;
				return;
			}
			const reader = new FileReader();
			reader.onload = function(e){
				imgPrev.src = e.target.result;
			};
			reader.readAsDataURL(file);
		});
	}
})();
</script>
