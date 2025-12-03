<?php
function price_fmt($v): string {
	// VND: hiển thị đơn giản; tuỳ bạn thêm "₫"
	return number_format((float)$v, 0, '.', ',');
}
?>
<link rel="stylesheet" href="/css/author_show.css">
<section class="page-hero">
	<div class="container">
		<h1 class="page-title">Discover author's profile</h1>
		<p class="page-sub">Author profile & highlighted books</p>
	</div>
</section>

<section class="author-header">
	<div class="container ah-row">
		<img class="ah-avatar"
			src="<?= htmlspecialchars($author['image_url'] ?: 'https://cdn-icons-png.flaticon.com/512/149/149071.png') ?>"
			alt="<?= htmlspecialchars($author['name']) ?>">
		<div class="ah-meta">
			<h2><?= htmlspecialchars($author['name']) ?></h2>
			<?php if (!empty($author['bio'])): ?>
			<p class="ah-bio"><?= nl2br(htmlspecialchars(trim($author['bio']))) ?></p>
			<?php else: ?>
			<p class="ah-bio mute">This author’s biography will be updated soon.</p>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="author-books">
	<div class="container">
		<div class="ab-head">
			<h3>Some featured books</h3>
		</div>

		<?php if (!$books): ?>
		<p class="mute">No books to show yet.</p>
		<?php else: ?>
		<div class="grid">
			<?php foreach ($books as $b): ?>
			<article class="p-card">
				<a class="thumb" href="/books/<?= htmlspecialchars($b['slug']) ?>">
					<img src="<?= htmlspecialchars($b['image_url'] ?: '/images/products/placeholder.jpg') ?>"
						alt="<?= htmlspecialchars($b['title']) ?>">
				</a>
				<h3 class="p-title">
					<a href="/books/<?= htmlspecialchars($b['slug']) ?>"><?= htmlspecialchars($b['title']) ?></a>
				</h3>
				<div class="p-meta">
					<span class="price"><?= price_fmt($b['price']) ?></span>
				</div>
			</article>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
	</div>
</section>
