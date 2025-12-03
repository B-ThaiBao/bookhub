<section class="page-hero">
	<div class="container">
		<h1 class="page-title">Discover Authors</h1>
		<p class="page-sub">Find your favorite writers and explore their books.</p>
	</div>
</section>

<section class="authors-toolbar">
	<div class="container tools-row">
		<form class="d-flex w-100 gap-2 flex-wrap flex-sm-nowrap" method="get" action="/authors">
			<div class="flex-grow-1 min-w-0">
				<input class="form-control w-100" id="authorSearch" name="q" type="text" placeholder="Search authors..."
					value="<?= htmlspecialchars($q) ?>" autocomplete="off" aria-label="Search authors">
				<ul id="searchSuggest" class="suggest-list" hidden></ul>
			</div>

			<div class="d-flex align-items-center" style="margin-left: 10px">
				<label class="text-uppercase small fw-bold" for="sort" style="margin-right: 8px">Sort</label>
				<select class="form-select w-100" id="sort" name="sort" onchange="this.form.submit()">
					<option value="name_asc"  <?= $sort==='name_asc'?'selected':'' ?>>Name A → Z</option>
					<option value="name_desc" <?= $sort==='name_desc'?'selected':'' ?>>Name Z → A</option>
					<option value="books_desc"<?= $sort==='books_desc'?'selected':'' ?>>Most Books</option>
					<option value="recent_desc"<?= $sort==='recent_desc'?'selected':'' ?>>Recently Added</option>
				</select>
				<input type="hidden" name="page" value="1">
				<input type="hidden" name="size" value="<?= (int)($_GET['size'] ?? 12) ?>">
			</div>
		</form>
	</div>
</section>

<section class="authors-list">
	<div class="container">
		<div class="grid">
			<?php foreach ($items as $a): ?>
			<article class="card">
				<div class="top">
					<img src="<?= htmlspecialchars($a['image_url'] ?: 'https://cdn-icons-png.flaticon.com/512/149/149071.png') ?>"
						alt="<?= htmlspecialchars($a['name']) ?>">
					<div class="meta">
						<h3 class="name"><?= htmlspecialchars($a['name']) ?></h3>
						<div class="sub"><?= (int)$a['books_count'] ?> books</div>
					</div>
				</div>
				<div class="bio">
					<?= htmlspecialchars(mb_strimwidth(trim((string)$a['bio']), 0, 180, '…', 'UTF-8')) ?>
				</div>
				<div class="actions">
					<a class="benefit-card__more" href="/authors?slug=<?= htmlspecialchars($a['slug']) ?>">View profile</a>
				</div>
			</article>
			<?php endforeach; ?>
		</div>

		<?php if ($pages > 1): ?>
		<nav class="pagination">
			<?php for ($i=1; $i <= $pages; $i++): ?>
			<a class="page-link <?= $i===$page ? 'is-active':'' ?>"
				href="/authors?<?= http_build_query(['q'=>$q,'sort'=>$sort,'size'=>$size,'page'=>$i]) ?>">
				<?= $i ?>
			</a>
			<?php endfor; ?>
		</nav>
		<?php endif; ?>
	</div>
</section>
<link rel="stylesheet" href="css/authors.css">

<script>
// Dropdown suggest gọi lại CHÍNH TRANG NÀY với ?partial=suggest&q=...
(function(){
	const input = document.getElementById('authorSearch');
	const list  = document.getElementById('searchSuggest');
	let t = 0;

	input.addEventListener('input', () => {
		const q = input.value.trim();
		clearTimeout(t);
		if(!q){ list.hidden = true; return; }
		t = setTimeout(async () => {
			const res = await fetch(`/authors?partial=suggest&q=${encodeURIComponent(q)}`, {headers:{'X-Requested-With':'fetch'}});
			const rows = await res.json();
			if(!Array.isArray(rows) || !rows.length){ list.hidden = true; return; }
			list.innerHTML = rows.map(r => `<li><a href="/authors/${r.slug}">${r.name}</a></li>`).join('');
			list.hidden = false;
		}, 220);
	});
	document.addEventListener('click', (e)=>{
		if(!list.contains(e.target) && e.target !== input) list.hidden = true;
	});
})();
</script>
