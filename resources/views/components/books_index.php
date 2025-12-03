<?php
function price_fmt($v): string { return '$' . number_format((float)$v, 0, '.', ','); }
?>
<section class="page-hero">
	<div class="container">
		<h1 class="page-title">Books</h1>
		<p class="page-sub">Find your next favorite read.</p>
	</div>
</section>

<section class="books-wrap">
	<div class="container grid">
		<aside class="sidebar">
			<form class="search-box" method="get" action="/books" autocomplete="off">
				<?php if ($catId): ?><input type="hidden" name="cat" value="<?= (int)$catId ?>"><?php endif; ?>
				<div class="search-wrap">
					<input id="searchInput" class="search-input" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search books...">
					<div id="searchSuggest" class="search-suggest" hidden></div>
				</div>
				<button class="btn" type="submit">Search</button>
			</form>

			<div class="cats">
				<h3 class="cats-title">Categories</h3>
				<ul id="catList" class="cat-list">
					<?php foreach ($cats as $c):
					$href = '/books?'.http_build_query(['cat'=>$c['id'],'q'=>$q,'sort'=>$sort,'size'=>$size,'page'=>1]); ?>
					<li><a class="cat-link <?= $catId===(int)$c['id']?'is-active':'' ?>" href="<?= $href ?>"><?= htmlspecialchars($c['name']) ?></a></li>
					<?php endforeach; ?>
				</ul>
				<?php if ($totalCats > count($cats)): ?>
				<button id="loadMoreCats" class="btn btn-light" data-offset="<?= count($cats) ?>" data-limit="<?= $catLimit ?>">More</button>
				<?php endif; ?>
			</div>
		</aside>

		<div class="content">
			<form class="tools" method="get" action="/books">
				<?php if ($catId): ?><input type="hidden" name="cat" value="<?= (int)$catId ?>"><?php endif; ?>
				<?php if ($q !== ''): ?><input type="hidden" name="q" value="<?= htmlspecialchars($q) ?>"><?php endif; ?>

				<div class="tool-row">
					<div class="tool-left muted">
						<?= (int)$total ?> result<?= $total==1?'':'s' ?><?= $q!=='' ? ' · for “'.htmlspecialchars($q).'”':'' ?>
					</div>
					<div class="tool-right">
						<label for="sort">Sort</label>
						<select id="sort" name="sort" onchange="this.form.submit()">
							<option value="newest"     <?= $sort==='newest'?'selected':'' ?>>Newest</option>
							<option value="price_asc"  <?= $sort==='price_asc'?'selected':'' ?>>Price ↑</option>
							<option value="price_desc" <?= $sort==='price_desc'?'selected':'' ?>>Price ↓</option>
							<option value="views_desc" <?= $sort==='views_desc'?'selected':'' ?>>Most viewed</option>
						</select>
						<input type="hidden" name="page" value="1">
						<input type="hidden" name="size" value="<?= (int)$size ?>">
					</div>
				</div>
			</form>

			<?php if (!$items): ?>
			<p class="muted">No books found.</p>
			<?php else: ?>
			<div class="book-grid">
				<?php foreach ($items as $p): ?>
				<article class="b-card">
					<a class="thumb" href="/books?slug=<?= urlencode($p['slug']) ?>">
						<img src="<?= htmlspecialchars($p['image_url']) ?>"
							alt="<?= htmlspecialchars($p['title']) ?>">
					</a>
					<h3 class="b-title">
						<a href="/books?slug=<?= urlencode($p['slug']) ?>"><?= htmlspecialchars($p['title']) ?></a>
					</h3>
					<?php if (!empty($p['subtitle'])): ?>
					<div class="b-sub muted"><?= htmlspecialchars($p['subtitle']) ?></div>
					<?php endif; ?>
					<div class="b-meta">
						<span class="price"><?= price_fmt($p['price']) ?></span>
						<span class="views" title="Views"><i class="fa-regular fa-eye"></i> <?= (int)$p['views_count'] ?></span>
					</div>
				</article>
				<?php endforeach; ?>
			</div>

			<?php if ($pages > 1): ?>
			<nav class="pagination">
				<?php for ($i=1; $i <= $pages; $i++): ?>
				<a class="page-link <?= $i===$page ? 'is-active':'' ?>"
					href="/books?<?= http_build_query(['cat'=>$catId?:null,'q'=>$q?:null,'sort'=>$sort,'size'=>$size,'page'=>$i]) ?>">
					<?= $i ?>
				</a>
				<?php endfor; ?>
			</nav>
			<?php endif; ?>
			<?php endif; ?>
		</div>
	</div>
</section>

<link rel="stylesheet" href="css/books_index.css">
<script>
(function(){
	// ==== Lazy categories ====
	const btn  = document.getElementById('loadMoreCats');
	const list = document.getElementById('catList');
	if (btn && list) {
		const limit = parseInt(btn.dataset.limit || '12', 10);

		btn.addEventListener('click', async () => {
			if (btn.disabled) return;        // chặn double click
			btn.disabled = true;

			// offset = số item hiện có trong list -> luôn đúng
			const offset = list.children.length;

			const url = `/books?partial=categories&offset=${offset}&limit=${limit}`;
			const res = await fetch(url, { headers: { 'X-Requested-With': 'fetch' } });
			const html = (await res.text()).trim();

			if (!html) {                     // hết dữ liệu
				btn.remove();
				return;
			}

			const tmp = document.createElement('div');
			tmp.innerHTML = `<ul>${html}</ul>`;
			const newItems = tmp.querySelectorAll('li');
			newItems.forEach(li => list.appendChild(li));

			// nếu số item trả về < limit => đã hết, ẩn nút
			if (newItems.length < limit) {
				btn.remove();
			} else {
				btn.disabled = false;          // còn nữa, bật lại nút
			}
		});
	}
	// ==== Search suggest (debounced) ====
	const input = document.getElementById('searchInput');
	const box   = document.getElementById('searchSuggest');
	if (!input || !box) return;

	let timer, last = '';
	function hide(){ box.hidden = true; box.innerHTML=''; }
	function show(html){ box.innerHTML = html; box.hidden = false; }

	input.addEventListener('input', () => {
		const q = input.value.trim();
		if (q === '') { hide(); return; }
		if (q === last) return;
		last = q;
		clearTimeout(timer);
		timer = setTimeout(async () => {
			const url = '/books?partial=suggest&q=' + encodeURIComponent(q);
			const res = await fetch(url, {headers:{'X-Requested-With':'fetch'}});
			const html = await res.text();
			if (html.trim()==='') { hide(); return; }
			show(html);
		}, 180); // debounce ~180ms
	});

	document.addEventListener('click', (e) => {
		if (!box.contains(e.target) && e.target !== input) hide();
	});
})();
</script>
