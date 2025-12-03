<section class="page-hero">
	<div class="container">
		<h1 class="page-title">User Feedback</h1>
		<p class="page-sub">Browse what readers say about Bookhub. Total: <?= (int)$total ?></p>
	</div>
</section>

<section class="fb-wrap">
	<div class="container">
		<?php if ($total === 0): ?>
		<div class="card empty">
			<p class="muted">No feedback yet.</p>
			<!-- <a class="btn btn-ghost" href="/admin">Back to admin</a> -->
		</div>
		<?php else: ?>
		<ul id="fbList" class="fb-list">
			<?php foreach ($list as $f): ?>
			<li class="fb-item">
				<div class="fb-head">
					<div class="fb-who">
						<span class="fb-name"><?= htmlspecialchars($f['name']) ?></span>
						<span class="fb-email">&lt;<?= htmlspecialchars($f['email']) ?>&gt;</span>
					</div>
					<span class="fb-id">#<?= (int)$f['id'] ?></span>
				</div>
				<div class="fb-subj"><?= htmlspecialchars($f['subject']) ?></div>
				<div class="fb-msg"><?= nl2br(htmlspecialchars($f['message'])) ?></div>
			</li>
			<?php endforeach; ?>
		</ul>

		<?php if ($total > count($list)): ?>
		<button id="loadMoreFb"
			class="btn fb-more"
			data-offset="<?= (int)count($list) ?>"
			data-limit="<?= (int)$limit ?>">
			Load more
		</button>
		<?php endif; ?>
		<?php endif; ?>

		<div class="tools">
			<a class="btn btn-ghost" href="/admin">Back to admin</a>
		</div>
	</div>
</section>

<link rel="stylesheet" href="css/feedbacks.css">

<script>
(function(){
	const btn  = document.getElementById('loadMoreFb');
	const list = document.getElementById('fbList');
	if (!btn || !list) return;

	const limit = parseInt(btn.dataset.limit || '12', 10);

	btn.addEventListener('click', async () => {
		if (btn.disabled) return;
		btn.disabled = true;

		// offset = số item hiện có trong list (ổn định, tránh lặp)
		const offset = list.children.length;

		const url = `/feedbacks.php?partial=items&offset=${offset}&limit=${limit}`;
		const res = await fetch(url, { headers: { 'X-Requested-With': 'fetch' } });
		const html = (await res.text()).trim();

		if (!html) { btn.remove(); return; }

		const tmp = document.createElement('div');
		tmp.innerHTML = `<ul>${html}</ul>`;
		tmp.querySelectorAll('li').forEach(li => list.appendChild(li));

		// nếu ít hơn limit => hết dữ liệu
		if (tmp.querySelectorAll('li').length < limit) {
			btn.remove();
		} else {
			btn.disabled = false;
		}
	});
})();
</script>
