<?php
// Helper: link mở Google Maps app/web
$lat = (float)$store['latitude'];
$lng = (float)$store['longitude'];
$maps_q = $lat . ',' . $lng;
$maps_link = 'https://www.google.com/maps?q=' . urlencode($maps_q);
?>
<section class="page-hero">
	<div class="container">
		<h1 class="page-title"><?= htmlspecialchars($store['name']) ?></h1>
		<p class="page-sub">Visit our bookstore location</p>
	</div>
</section>

<section class="store-head">
	<div class="container sh-row">
		<img class="sh-cover" src="<?= htmlspecialchars($store['image_url'] ?: '/images/store_placeholder.png') ?>"
			alt="<?= htmlspecialchars($store['name']) ?>">
		<div class="sh-meta">
			<h2 class="sh-name"><?= htmlspecialchars($store['name']) ?></h2>
			<ul class="sh-info">
				<li>
					<strong>Address:</strong>
					<span><?= htmlspecialchars($store['address']) ?>, <?= htmlspecialchars($store['postcode']) ?></span>
				</li>
				<li>
					<strong>Phone:</strong>
					<a href="tel:<?= htmlspecialchars($store['phone']) ?>"><?= htmlspecialchars($store['phone']) ?></a>
				</li>
				<li>
					<strong>Email:</strong>
					<a href="mailto:<?= htmlspecialchars($store['email']) ?>"><?= htmlspecialchars($store['email']) ?></a>
				</li>
				<li>
					<strong>Coordinates:</strong>
					<span><?= number_format($lat, 6) ?>, <?= number_format($lng, 6) ?></span>
				</li>
			</ul>
			<div class="sh-actions">
				<a class="btn" target="_blank" rel="noopener" href="<?= $maps_link ?>">Open in Google Maps</a>
			</div>
		</div>
	</div>
</section>

<section class="store-map">
	<div class="container">
		<div class="map-wrap">
			<?php if (!empty($gmapsKey)): ?>
			<div id="map"
				data-lat="<?= htmlspecialchars((string)$lat) ?>"
				data-lng="<?= htmlspecialchars((string)$lng) ?>"
				data-name="<?= htmlspecialchars($store['name']) ?>"></div>
			<?php else: ?>
			<!-- Fallback không cần API key -->
			<iframe
				title="Map"
				width="100%" height="100%" style="border:0;"
				loading="lazy" referrerpolicy="no-referrer-when-downgrade"
				src="https://www.google.com/maps?q=<?= urlencode($maps_q) ?>&z=15&output=embed">
			</iframe>
			<?php endif; ?>
		</div>
	</div>
</section>

<link rel="stylesheet" href="/css/store.css">

<?php if (!empty($gmapsKey)): ?>
<script>
function initMap(){
	const el = document.getElementById('map');
	const lat = parseFloat(el.dataset.lat), lng = parseFloat(el.dataset.lng);
	const name = el.dataset.name;
	const center = {lat, lng};
	const map = new google.maps.Map(el, {
		center, zoom: 15, mapId: 'bookhubMap'
	});
	const marker = new google.maps.Marker({ position: center, map, title: name });
	const infowin = new google.maps.InfoWindow({ content: `<strong>${name}</strong><br><?= htmlspecialchars($store['address']) ?>` });
	marker.addListener('click', () => infowin.open({anchor: marker, map}));
	infowin.open({anchor: marker, map});
}
</script>
<script async defer src="https://maps.googleapis.com/maps/api/js?key=<?= urlencode($gmapsKey) ?>&callback=initMap"></script>
<?php endif; ?>
