<?php
// components/add_books_index.php

// Ảnh mặc định cho preview
$defaultCover = 'https://www.ilovephd.com/wp-content/uploads/2021/05/Screenshot_2021-05-04-22-43-02-10-768x502.png';
?>

<section class="page-hero">
	<div class="container">
		<h1 class="page-title">Add Books</h1>
		<p class="page-sub">Create book records and assign multiple categories.</p>
	</div>
</section>

<section class="ab-wrap">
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

		<div class="ab-grid">
			<form class="card ab-form" method="post" action="/add-books" autocomplete="off" enctype="multipart/form-data">
				<input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

				<div class="two-cols">
					<div class="left">
						<div class="field">
							<label for="title">Title <span class="req">*</span></label>
							<input id="title" name="title" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>" required placeholder="e.g. Atomic Habits">
							<div class="hint">Required. Max 255 chars.</div>
						</div>

						<div class="field">
							<label for="slug">Slug</label>
							<input id="slug" name="slug" value="<?= htmlspecialchars($_POST['slug'] ?? '') ?>" placeholder="auto-generated from title">
							<div class="hint">Leave blank to auto-generate from title.</div>
						</div>

						<div class="field">
							<label for="subtitle">Subtitle</label>
							<input id="subtitle" name="subtitle" value="<?= htmlspecialchars($_POST['subtitle'] ?? '') ?>" placeholder="An Easy & Proven Way to Build Good Habits...">
						</div>

						<div class="field two">
							<div>
								<label for="author_id">Author</label>
								<select id="author_id" name="author_id">
									<option value="">Select author</option>
									<?php foreach ($authors as $a): ?>
									<option value="<?= (int)$a['id'] ?>" <?= (isset($_POST['author_id']) && (int)$_POST['author_id']===(int)$a['id'])?'selected':'' ?>>
										<?= htmlspecialchars($a['name']) ?>
									</option>
									<?php endforeach; ?>
								</select>
							</div>
							<div>
								<label for="store_id">Store</label>
								<select id="store_id" name="store_id">
									<option value="">Select store</option>
									<?php foreach ($stores as $s): ?>
									<option value="<?= (int)$s['id'] ?>" <?= (isset($_POST['store_id']) && (int)$_POST['store_id']===(int)$s['id'])?'selected':'' ?>>
										<?= htmlspecialchars($s['name']) ?>
									</option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>

						<!-- Price: 1 field riêng -->
						<div class="field">
							<label for="price">Price (VND) <span class="req">*</span></label>
							<input id="price" name="price" inputmode="decimal" value="<?= htmlspecialchars($_POST['price'] ?? '') ?>" required placeholder="120000">
						</div>

						<!-- Cover image: xuống hàng -->
						<div class="field">
							<label for="image">Cover image</label>
							<input id="image" name="image" type="file" accept="image/*">
							<div class="hint">Upload image (JPG/PNG/WEBP, max ~2MB). Can be left blank.</div>
						</div>
					</div>

					<div class="right">
						<div class="preview">
							<img
								id="imgPreview"
								src="<?= htmlspecialchars($defaultCover) ?>"
								alt="Preview"
							>
						</div>
					</div>
				</div>

				<div class="field">
					<label for="description">Description</label>
					<textarea id="description" name="description" rows="6" placeholder="Short description..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
				</div>

				<!-- Categories multi-select (checkbox list) -->
				<div class="field">
					<label>Categories</label>
					<div class="cat-box">
						<?php foreach ($cats as $c):
						$checked = in_array((string)$c['id'], (array)($_POST['categories'] ?? []), true) ? 'checked' : '';
						?>
						<label class="cat-tag">
							<input type="checkbox" name="categories[]" value="<?= (int)$c['id'] ?>" <?= $checked ?>>
							<span><?= htmlspecialchars($c['name']) ?></span>
						</label>
						<?php endforeach; ?>
					</div>
					<div class="hint">You can pick multiple categories.</div>
				</div>

				<div class="actions">
					<button class="btn" type="submit">Create book</button>
					<a class="btn btn-ghost" href="/admin">Back to admin</a>
				</div>
			</form>

			<div class="card ab-recent">
				<div class="card-head">
					<h3>Recent books</h3>
					<a class="link" href="/books">View all</a>
				</div>
				<?php if (!$recent): ?>
				<p class="muted">No books yet.</p>
				<?php else: ?>
				<ul class="book-list">
					<?php foreach ($recent as $b): ?>
					<li class="book-item">
						<img class="thumb" src="<?= htmlspecialchars($b['image_url']) ?>" alt="<?= htmlspecialchars($b['title']) ?>">
						<div class="meta">
							<a class="name" href="/books?slug=<?= htmlspecialchars($b['slug']) ?>"><?= htmlspecialchars($b['title']) ?></a>
							<div class="sub muted"><?= htmlspecialchars($b['author_name'] ?? 'Unknown author') ?></div>
							<div class="slug">/books?slug=<?= htmlspecialchars($b['slug']) ?></div>
						</div>
						<div class="price"><?= number_format((float)$b['price'], 0, '.', ',') ?>₫</div>
					</li>
					<?php endforeach; ?>
				</ul>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<link rel="stylesheet" href="css/add_books.css">

<script>
/* Auto-slug từ title + preview ảnh */
(function(){
	const title = document.getElementById('title');
	const slug  = document.getElementById('slug');

	function toSlug(s){
		return s.normalize('NFD').replace(/[\u0300-\u036f]/g,'')
			.toLowerCase().replace(/[^a-z0-9]+/g,'-')
			.replace(/^-+|-+$/g,'').replace(/-+/g,'-') || 'book';
	}

	if (title && slug) {
		title.addEventListener('input', () => {
			if (slug.value.trim() === '' || slug.dataset.touched !== '1'){
				slug.value = toSlug(title.value);
			}
		});
		slug.addEventListener('input', () => { slug.dataset.touched = '1'; });
	}

	// Preview ảnh từ file upload
	const imgInput = document.getElementById('image');
	const imgPrev  = document.getElementById('imgPreview');
	const defaultCover = <?= json_encode($defaultCover) ?>;

	if (imgInput && imgPrev){
		imgInput.addEventListener('change', () => {
			const file = imgInput.files && imgInput.files[0];
			if (!file) {
				imgPrev.src = defaultCover;
				return;
			}
			if (!file.type.startsWith('image/')) {
				alert('Vui lòng chọn một file hình ảnh hợp lệ.');
				imgInput.value = '';
				imgPrev.src = defaultCover;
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
