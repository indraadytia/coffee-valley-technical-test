<!-- Navbar -->
<nav class="main-header navbar navbar-expand-md navbar-light navbar-white">
	<div class="container">
		<a href="<?= base_url() ?>" class="navbar-brand text-align-center">
			<img src="<?= base_url() ?>assets/img/logo/coffee.png" alt="Logo" style="opacity: .8; width: 40px;">
			<span class="brand-text font-weight-bold">Coffee Valley</span>
		</a>

		<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
			<span class="navbar-toggler-icon"></span>
		</button>

		<div class="collapse navbar-collapse justify-content-center" id="navbarCollapse">
			<!-- Left navbar links – dynamic menu based on user level -->
			<ul class="navbar-nav ml-auto ml-md-0">
				<?php if ($this->session->userdata('level') == 1) : // Admin menu 
				?>
					<li class="nav-item">
						<a href="<?= base_url() ?>Admin/" class="nav-link <?= $this->uri->segment(1) == "Admin" ? "active" : ""; ?>">
							<i class="fas fa-home"></i> Home
						</a>
					</li>
					<li class="nav-item">
						<a href="<?= base_url() ?>admin/catalog/" class="nav-link <?= $this->uri->segment(2) == "catalog" ? "active" : ""; ?>">
							<i class="fas fa-th-list"></i> Catalog
						</a>
					</li>
					<li class="nav-item">
						<a href="<?= base_url() ?>admin/orders/" class="nav-link <?= $this->uri->segment(2) == "orders" ? "active" : ""; ?>">
							<i class="fas fa-calendar"></i> Orders
						</a>
					</li>
					<li class="nav-item">
						<a href="<?= base_url() ?>admin/distributor" class="nav-link <?= $this->uri->segment(2) == "distributor" ? "active" : ""; ?>">
							<i class="fas fa-users"></i> Distributors
						</a>
					</li>
					<li class="nav-item">
						<a href="<?= base_url() ?>admin/uploads" class="nav-link <?= $this->uri->segment(2) == "uploads" ? "active" : ""; ?>">
							<i class="fas fa-file-alt"></i> Uploads
						</a>
					</li>


				<?php endif; ?>
			</ul>
		</div>

		<!-- Right navbar links (User profile & logout) - More user friendly -->
		<ul class="navbar-nav ml-auto">
			<li class="nav-item dropdown">
				<a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
					<img src="<?= base_url() ?>assets/img/profile/user.png" class="img-circle elevation-2" alt="User Image" style="width: 30px; height: 30px; object-fit: cover; margin-right: 8px;">
					<span class="d-none d-md-inline"><?= $user['name']; ?></span>
					<span class="d-inline d-md-none">Profil</span>
				</a>
				<div class="dropdown-menu dropdown-menu-right shadow-lg" style="border: none;">
					<a href="<?= base_url('auth/logout') ?>" class="dropdown-item text-danger" onclick="return confirm('Yakin ingin keluar?')">
						<i class="fas fa-sign-out-alt"></i> Logout
					</a>
				</div>
			</li>
		</ul>
	</div>
</nav>
<!-- /.navbar -->