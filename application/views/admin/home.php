<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container">
            <div class="row mb-2">

            </div>
        </div>
    </div>

    <!-- Main content -->
    <div class="col-lg-12">
        <div class="card shadow-sm">
            <div class="card-header bg-dark">
                <h3 class="card-title text-white">
                    Daily Beans
                </h3>
            </div>

            <div class="card-body">

                <?php if ($daily_bean) : ?>

                    <h4 class="font-weight-bold"><?= $daily_bean['bean_name']; ?></h4>

                    <p class="text-muted">
                        <?= $daily_bean['description']; ?>
                    </p>

                    <hr>

                    <h5>
                        Price:
                        <span class="badge badge-success">
                            $ <?= number_format($daily_bean['sale_price'], 2, ',', '.'); ?>
                        </span>
                    </h5>

                <?php else : ?>

                    <div class="alert alert-warning">
                        No Daily Beans Available
                    </div>

                <?php endif; ?>

            </div>
        </div>
    </div>
</div>