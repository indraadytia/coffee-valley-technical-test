<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="card card-dark">
                <div class="card-header">
                    <h3 class="card-title">Orders</h3>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('admin/orders/') ?>" method="post" id="order_list" name="order_list" onsubmit="return validateForm()">

                        <div class="row">
                            <div class="col-sm-5">
                                <label for="tipe" class="col-form-label">Start Date</label>
                                <div class="form-group">
                                    <div class="input-group input-group-sm">
                                        <input type="date" class="form-control form-control-sm is-dark" id="start_date" name="start_date" value="<?= set_value("start_date") ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-5">
                                <label for="tipe" class="col-form-label">End Date</label>
                                <div class="form-group">
                                    <div class="input-group input-group-sm">
                                        <input type="date" class="form-control form-control-sm is-dark" id="end_date" name="end_date" value="<?= set_value("end_date") ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-1">
                                <button type="submit" class="btn btn-dark btn-sm" style="margin-top: 35px; width: 100%;" id="btn_send" name="btn_send"><i class="fas fa-search"></i></button>
                            </div>
                            <div class="col-sm-1">
                                <button type="button" class="btn btn-dark btn-sm" style="margin-top: 35px; width: 100%;" id="btn_send" data-toggle="modal" data-target="#modal_tambah">Add New</button>
                            </div>
                        </div>
                    </form>
                </div>


                <?php echo $this->session->flashdata('message'); ?>
                <!-- Info boxes -->
                <div class="row">
                    <div class="div col-lg">
                        <div class="cardw">
                            <div class="card-header">
                                <!-- <?= $title ?> -->
                            </div>
                            <div class="card-body">
                                <table id="example1" name="example1" class="table table-bordered table-striped" style="width:100%">
                                    <thead>
                                        <tr>
                                            <td>#</td>
                                            <th>Distributor Name</th>
                                            <th>Bean Name</th>
                                            <th>Qty</th>
                                            <th>Price Order</th>
                                            <th>Total</th>
                                            <th>Date</th>
                                            <th>Note</th>
                                            <th>Button</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1; ?>
                                        <?php foreach ($orders as $o) : ?>
                                            <tr>
                                                <td scope="row"><?= $i; ?></td>
                                                <td><?= $o['distributor_name'] ?></td>
                                                <td><?= $o['bean_name'] ?></td>
                                                <td><?= $o['quantity'] ?></td>
                                                <td>$<?= number_format($o['price_at_order'], 2, ',', '.') ?></td>
                                                <td>$<?= number_format($o['total_price'], 2, ',', '.') ?></td>
                                                <td><?= date("d M Y", strtotime($o['order_date'])) ?></td>
                                                <td><?= $o['notes'] ?></td>
                                                <td>
                                                    <button type="button" class="btn btn-primary btn-sm" onclick="get_data_order(<?= $o['order_id'] ?>)" data-toggle="modal" data-target="#modal_edit"><i class="fas fa-edit"></i></button>
                                                    <a href="<?= base_url('admin/delete_order/') . $o['order_id']; ?>" class="btn btn-danger btn-sm" title="Delete" onClick="return confirm('Data will be deleted! ')"><i class="fas fa-trash"></i></a>
                                                </td>
                                            </tr>
                                            <?php $i++; ?>
                                        <?php endforeach; ?>

                                    </tbody>

                                </table>

                            </div>
                        </div>

                    </div><!--/. container-fluid -->
                    </section>
                    <!-- /.content -->
                </div>
                <!-- /.content-wrapper -->
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modal_tambah" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <form action="<?= base_url('admin/add_order'); ?>" method="post">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Place New Order</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

                    <div class="form-group">
                        <label for="distributor_id" class="col-form-label">Distributor</label>
                        <div class="input-group mb-2 mr-sm-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="fas fa-truck"></i></div>
                            </div>
                            <select class="form-control" id="distributor_id" name="distributor_id" required>
                                <option value="">-- Select Distributor --</option>
                                <?php foreach ($distributor as $d) : ?>
                                    <option value="<?= $d['distributor_id']; ?>"><?= $d['distributor_name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="bean_id" class="col-form-label">Bean / Coffee Type</label>
                        <div class="input-group mb-2 mr-sm-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="fas fa-coffee"></i></div>
                            </div>
                            <select class="form-control" id="bean_id" name="bean_id" required>
                                <option value="">-- Select Bean --</option>
                                <?php foreach ($beans as $b) : ?>
                                    <option value="<?= $b['bean_id']; ?>"><?= $b['bean_name']; ?> ($<?= number_format($b['price_at_order'], 2); ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <small class="text-info">* If the bean is "Bean of the Day", price will be change automatically.</small>
                    </div>

                    <div class="form-group">
                        <label for="quantity" class="col-form-label">Quantity</label>
                        <div class="input-group mb-2 mr-sm-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="fas fa-box"></i></div>
                            </div>
                            <input type="number" class="form-control" id="quantity" name="quantity" min="1" placeholder="Enter amount" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="notes" class="col-form-label">Notes</label>
                        <div class="input-group mb-2 mr-sm-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="fas fa-sticky-note"></i></div>
                            </div>
                            <input type="text" class="form-control" id="notes" name="notes" placeholder="e.g. Promo Bean of the Day">
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark" id="btn_order" name="btn_order">Create Order</button>
                </div>
            </div>
        </div>
    </form>
</div>
<div class="modal fade" id="modal_edit" tabindex="-1" aria-hidden="true">
    <form action="<?= base_url('admin/edit_order'); ?>" method="post">

        <!-- hidden id -->
        <input type="hidden" name="order_id" id="edit_order_id">

        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Edit Order</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <!-- Distributor -->
                    <div class="form-group">
                        <label for="edit_distributor_id" class="col-form-label">Distributor</label>
                        <div class="input-group mb-2 mr-sm-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="fas fa-truck"></i></div>
                            </div>
                            <select class="form-control" id="edit_distributor_id" name="edit_distributor_id" required>
                                <option value="">-- Select Distributor --</option>
                                <?php foreach ($distributor as $d) : ?>
                                    <option value="<?= $d['distributor_id']; ?>">
                                        <?= $d['distributor_name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Bean -->
                    <div class="form-group">
                        <label for="edit_bean_id" class="col-form-label">Bean / Coffee Type</label>
                        <div class="input-group mb-2 mr-sm-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="fas fa-coffee"></i></div>
                            </div>
                            <select class="form-control" id="edit_bean_id" name="edit_bean_id" required>
                                <option value="">-- Select Bean --</option>
                                <?php foreach ($beans as $b) : ?>
                                    <option value="<?= $b['bean_id']; ?>">
                                        <?= $b['bean_name']; ?> ($<?= number_format($b['price_at_order'], 2); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <small class="text-info">* Price will be calculated automatically by system.</small>
                    </div>

                    <!-- Quantity -->
                    <div class="form-group">
                        <label for="edit_quantity" class="col-form-label">Quantity</label>
                        <div class="input-group mb-2 mr-sm-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="fas fa-box"></i></div>
                            </div>
                            <input type="number" class="form-control" id="edit_quantity" name="edit_quantity" min="1" required>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="form-group">
                        <label for="edit_notes" class="col-form-label">Notes</label>
                        <div class="input-group mb-2 mr-sm-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="fas fa-sticky-note"></i></div>
                            </div>
                            <input type="text" class="form-control" id="edit_notes" name="edit_notes" placeholder="e.g. Promo Bean of the Day">
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark">Update Order</button>
                </div>

            </div>
        </div>
    </form>
</div>


<script type="text/javascript">
    function validateForm() {
        var x = document.forms["order_list"]["start_date"].value;
        var y = document.forms["order_list"]["end_date"].value;
        if (x == "" && y == "") {
            alert("Start date & End date must be filled!");
            return false;
        } else if (x == "") {
            alert("Start Date cannot be empty!");
            return false;
        } else if (y == "") {
            alert("End Date cannot be empty!");
            return false;
        }
    }
</script>