<?php
function price_fmt($v): string { return '$' . number_format((float)$v, 0, '.', ','); }
$img = $book['image_url'] ?: 'https://thumbs.dreamstime.com/b/colorful-open-book-d-render-pastel-rainbow-pages-384024627.jpg';
$authorUrl = !empty($book['author_slug']) ? '/authors?slug=' . urlencode($book['author_slug']) : '/authors';
$storeUrl  = !empty($book['store_slug'])  ? '/stores?slug=' . urlencode($book['store_slug'])   : '/stores';
?>
<section class="page-hero">
	<div class="container">
		<h1 class="page-title"><?= htmlspecialchars($book['title']) ?></h1>
		<?php if (!empty($book['subtitle'])): ?>
		<p class="page-sub"><?= htmlspecialchars($book['subtitle']) ?></p>
		<?php endif; ?>
	</div>
</section>

<section class="book-head">
	<div class="container bh-row">
		<div class="bh-cover">
			<img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($book['title']) ?>">
		</div>

		<div class="bh-meta" style="margin-left: 2rem">
			<?php if (!empty($book['author_name'])): ?>
			<div class="bh-author">
				<img class="bh-author__avatar" src="<?= htmlspecialchars($book['author_image'] ?: 'https://cdn-icons-png.flaticon.com/512/149/149071.png') ?>" alt="<?= htmlspecialchars($book['author_name']) ?>">
				<div>
					<div class="muted">Author</div>
					<a class="link-strong" href="<?= $authorUrl ?>"><?= htmlspecialchars($book['author_name']) ?></a>
				</div>
			</div>
			<?php endif; ?>

			<ul class="bh-stats">
				<li><strong>Published:</strong> <span><?= htmlspecialchars(date('M d, Y', strtotime($book['published_at']))) ?></span></li>
				<li><strong>Views:</strong> <span><?= (int)$book['views_count'] ?></span></li>
				<?php if (!empty($book['store_name'])): ?>
				<li><strong>Available at:</strong> <a href="<?= $storeUrl ?>"><?= htmlspecialchars($book['store_name']) ?></a></li>
				<?php endif; ?>
			</ul>

			<div class="bh-price">
				<span class="price"><?= price_fmt($book['price']) ?></span>
			</div>

			<div class="bh-actions">
				<a class="btn" href="<?= $storeUrl ?>">Visit the store</a>
			</div>
		</div>
	</div>
</section>

<section class="book-desc">
	<div class="container">
		<h2 class="h2">About this book</h2>
		<?php if (!empty($book['description'])): ?>
		<div class="prose"><?= nl2br(htmlspecialchars(trim($book['description']))) ?></div>
		<?php else: ?>
		<p class="muted">No description available yet.</p>
		<?php endif; ?>
	</div>
</section>

<?php if ($more): ?>
<section class="book-more">
	<div class="container">
		<h3 class="h3">More by this author</h3>
		<div class="grid">
			<?php foreach ($more as $m): ?>
			<article class="p-card">
				<a class="thumb" href="/books?slug=<?= urlencode($m['slug']) ?>">
					<img src="<?= htmlspecialchars($m['image_url'] ?: '/images/products/placeholder.jpg') ?>"
						alt="<?= htmlspecialchars($m['title']) ?>">
				</a>
				<h4 class="p-title"><a href="/books?slug=<?= urlencode($m['slug']) ?>"><?= htmlspecialchars($m['title']) ?></a></h4>
				<div class="p-meta">
					<span class="price"><?= price_fmt($m['price']) ?></span>
				</div>
			</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<section id="store-locations" class="book-store" style="transform: translateZ(1px);">
	<div class="container book-store-box">
		<h3 class="h3">Store location</h3>
		<?php if (!empty($book['store_slug'])): ?>
		<div class="store-card">
			<div>
				<div class="strong"><?= htmlspecialchars($book['store_name']) ?></div>
				<div class="muted"><?= htmlspecialchars($book['address']) ?>, <?= htmlspecialchars($book['postcode']) ?></div>
				<div><a class="link" href="/stores?slug=<?= urlencode($book['store_slug']) ?>">View store details</a></div>
			</div>
		</div>
		<?php else: ?>
		<p class="muted">This title is not linked to a specific store yet.</p>
		<?php endif; ?>
	</div>
</section>

<link rel="stylesheet" href="/css/book.css">
