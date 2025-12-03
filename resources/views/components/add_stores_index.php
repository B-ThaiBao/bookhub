<section class="page-hero">
	<div class="container">
		<h1 class="page-title">Add Stores</h1>
		<p class="page-sub">Create store locations with contacts and map coordinates.</p>
	</div>
</section>

<section class="as-wrap">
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

		<div class="as-grid">
			<form class="card as-form" method="post" action="/add-stores" autocomplete="off">
				<input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

				<div class="field">
					<label for="name">Name <span class="req">*</span></label>
					<input id="name" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required placeholder="e.g. Bookhub District 1">
					<div class="hint">Required. Max 255 chars.</div>
				</div>

				<div class="field">
					<label for="slug">Slug</label>
					<input id="slug" name="slug" value="<?= htmlspecialchars($_POST['slug'] ?? '') ?>" placeholder="auto-generated from name">
					<div class="hint">Leave blank to auto-generate from name.</div>
				</div>

				<div class="field two">
					<div>
						<label for="phone">Phone <span class="req">*</span></label>
						<input id="phone" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required placeholder="+84 90 123 4567">
					</div>
					<div>
						<label for="email">Email <span class="req">*</span></label>
						<input id="email" name="email" type="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required placeholder="store@example.com">
					</div>
				</div>

				<div class="field">
					<label for="address">Address <span class="req">*</span></label>
					<input id="address" name="address" value="<?= htmlspecialchars($_POST['address'] ?? '') ?>" required placeholder="123 Nguyen Hue, District 1, Ho Chi Minh City">
				</div>

				<div class="field two">
					<div>
						<label for="postcode">Postcode <span class="req">*</span></label>
						<input id="postcode" name="postcode" value="<?= htmlspecialchars($_POST['postcode'] ?? '') ?>" required placeholder="700000">
					</div>
					<div class="two">
						<div>
							<label for="latitude">Latitude <span class="req">*</span></label>
							<input id="latitude" name="latitude" value="<?= htmlspecialchars($_POST['latitude'] ?? '') ?>" required placeholder="10.776889">
						</div>
						<div>
							<label for="longitude">Longitude <span class="req">*</span></label>
							<input id="longitude" name="longitude" value="<?= htmlspecialchars($_POST['longitude'] ?? '') ?>" required placeholder="106.700806">
						</div>
					</div>
				</div>

				<!-- MAP đã được đưa xuống dưới phần nhập liệu -->
				<div class="map-card">
					<div class="map-head">
						<strong>Map preview</strong>
						<a id="gmapsLink" class="link" target="_blank" rel="noopener" href="#">Open in Google Maps</a>
					</div>
					<div class="map-frame">
						<iframe id="mapFrame"
							src="about:blank"
							loading="lazy"
							referrerpolicy="no-referrer-when-downgrade"
							allowfullscreen></iframe>
					</div>
					<div class="map-hint">Preview uses Google Maps embed without API key. Enter latitude & longitude to update.</div>
				</div>

				<div class="actions">
					<button class="btn" type="submit">Create store</button>
					<a class="btn btn-ghost" href="/admin">Back to admin</a>
				</div>
			</form>

			<div class="card as-recent">
				<div class="card-head">
					<h3>Recent stores</h3>
				</div>
				<?php if (!$recent): ?>
				<p class="muted">No stores yet.</p>
				<?php else: ?>
				<ul class="store-list">
					<?php foreach ($recent as $s):
					$lat = (float)$s['latitude']; $lng = (float)$s['longitude'];
					$map = 'https://maps.google.com/?q='.urlencode($lat.','.$lng);
					?>
					<li class="store-item">
						<div class="meta">
							<a class="name" href="/stores?slug=<?= htmlspecialchars($s['slug']) ?>"><?= htmlspecialchars($s['name']) ?></a>
							<div class="addr muted"><?= htmlspecialchars($s['address']) ?></div>
							<div class="slug">/stores?slug=<?= htmlspecialchars($s['slug']) ?></div>
						</div>
						<a class="mini-link" target="_blank" rel="noopener" href="<?= htmlspecialchars($map) ?>">Map</a>
						<div class="id">#<?= (int)$s['id'] ?></div>
					</li>
					<?php endforeach; ?>
				</ul>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<link rel="stylesheet" href="css/add_stores.css">

<script>
/* Auto-slug từ name + cập nhật map preview khi lat/lng thay đổi */
(function(){
	const name = document.getElementById('name');
	const slug = document.getElementById('slug');
	function toSlug(s){
		return s.normalize('NFD').replace(/[\u0300-\u036f]/g,'')
			.toLowerCase().replace(/[^a-z0-9]+/g,'-')
			.replace(/^-+|-+$/g,'').replace(/-+/g,'-') || 'store';
	}
	if (name && slug) {
		name.addEventListener('input', () => {
			if (slug.value.trim() === '' || slug.dataset.touched !== '1'){
				slug.value = toSlug(name.value);
			}
		});
		slug.addEventListener('input', () => { slug.dataset.touched = '1'; });
	}

	const lat = document.getElementById('latitude');
	const lng = document.getElementById('longitude');
	const frame = document.getElementById('mapFrame');
	const link  = document.getElementById('gmapsLink');

	function updateMap(){
		const la = (lat.value || '').trim();
		const lo = (lng.value || '').trim();
		const ok = la !== '' && lo !== '' && !isNaN(+la) && !isNaN(+lo);
		if (!ok){ frame.src = 'about:blank'; link.href = '#'; return; }
		const src = `https://maps.google.com/maps?q=${encodeURIComponent(la+','+lo)}&z=15&output=embed`;
		frame.src = src;
		link.href = `https://maps.google.com/?q=${encodeURIComponent(la+','+lo)}`;
	}
	if (lat && lng && frame && link){
		lat.addEventListener('input', updateMap);
		lng.addEventListener('input', updateMap);
		updateMap(); // init
	}
})();
</script>
