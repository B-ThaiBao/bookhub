<section class="page-hero">
	<div class="container">
		<h1 class="page-title">Admin Dashboard</h1>
		<p class="page-sub">Manage categories, books, authors, stores, users and review user feedback.</p>
	</div>
</section>

<div class="d-flex flex-column">
	<section class="admin-wrap">
		<div class="container">
			<div class="admin-grid">
				<a class="adm-card" href="/add-categories">
					<div class="adm-ico">
						<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
							<path fill="currentColor" d="M10.59 3.41C10.21 3.03 9.7 2.8 9.17 2.8H4c-1.1 0-2 .9-2 2v5.17c0 .53.21 1.04.59 1.41l8.49 8.49c.78.78 2.05.78 2.83 0l5.17-5.17c.78-.78.78-2.05 0-2.83L10.59 3.41zM6.5 7C5.67 7 5 6.33 5 5.5S5.67 4 6.5 4 8 4.67 8 5.5 7.33 7 6.5 7z"/>
						</svg>
					</div>
					<h3>Add Categories</h3>
					<p>Create and organize reading categories.</p>
				</a>

				<a class="adm-card" href="/add-books">
					<div class="adm-ico">
						<svg viewBox="0 0 24 24" width="22" height="22"><path fill="currentColor" d="M18 2H8a2 2 0 0 0-2 2v16a1 1 0 0 0 1.447.894L12 19.118l4.553 1.776A1 1 0 0 0 18 20V2zM6 4a2 2 0 0 0-2 2v14h2V4z"/></svg>
					</div>
					<h3>Add Books</h3>
					<p>Insert new titles with authors, stores & categories.</p>
				</a>

				<a class="adm-card" href="/add-authors">
					<div class="adm-ico">
						<svg viewBox="0 0 24 24" width="22" height="22"><path fill="currentColor" d="M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5Zm0 2c-4.33 0-8 2.17-8 5v1h16v-1c0-2.83-3.67-5-8-5Z"/></svg>
					</div>
					<h3>Add Authors</h3>
					<p>Manage author profiles and photos.</p>
				</a>

				<a class="adm-card" href="/add-stores">
					<div class="adm-ico">
						<svg viewBox="0 0 24 24" width="22" height="22"><path fill="currentColor" d="M4 4h16l1 5H3l1-5Zm0 7h16v9H4v-9Zm2 2v5h4v-5H6Z"/></svg>
					</div>
					<h3>Add Stores</h3>
					<p>Add physical locations with Google Maps coords.</p>
				</a>

				<a class="adm-card" href="/feedbacks">
					<div class="adm-ico">
						<svg viewBox="0 0 24 24" width="22" height="22"><path fill="currentColor" d="M2 4a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H8l-4 4v-4H4a2 2 0 0 1-2-2Z"/></svg>
					</div>
					<h3>Feedback</h3>
					<p>Review all user feedback and respond quickly.</p>
				</a>
			</div>

			<div class="adm-stats">
				<div class="stat">
					<span class="stat-num"><?= (int)($stats['users'] ?? 0) ?></span>
					<span class="stat-label">Users</span>
				</div>
				<div class="stat">
					<span class="stat-num"><?= (int)($stats['books'] ?? 0) ?></span>
					<span class="stat-label">Books</span>
				</div>
				<div class="stat">
					<span class="stat-num"><?= (int)($stats['authors'] ?? 0) ?></span>
					<span class="stat-label">Authors</span>
				</div>
				<div class="stat">
					<span class="stat-num"><?= (int)($stats['categories'] ?? 0) ?></span>
					<span class="stat-label">Categories</span>
				</div>
				<div class="stat">
					<span class="stat-num"><?= (int)($stats['stores'] ?? 0) ?></span>
					<span class="stat-label">Stores</span>
				</div>
			</div>
		</div>
	</section>
</div>

<link rel="stylesheet" href="css/admin.css">
