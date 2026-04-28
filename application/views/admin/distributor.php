<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <?php echo $this->session->flashdata('message'); ?>
            <!-- Info boxes -->
            <div class="row">
                <div class="div col-lg">
                    <div class="card card-dark">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-sm-6">
                                    <b><?= $title ?></b>
                                </div>
                                <div class="col-sm-6">
                                    <button type="button" class="btn btn-sm btn-dark float-sm-right" data-toggle="modal" data-target="#modal_tambah">Add New</button>

                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Distributor Name</th>
                                        <th>Country</th>
                                        <th>State</th>
                                        <th>City</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Button</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1; ?>
                                    <?php foreach ($distributor as $d) : ?>
                                        <tr>
                                            <td scope="row"><?= $i; ?></td>
                                            <td><?= $d['distributor_name'] ?></td>
                                            <td><?= $d['country'] ?></td>
                                            <td><?= $d['state'] ?></td>
                                            <td><?= $d['city'] ?></td>
                                            <td><?= $d['phone'] ?></td>
                                            <td><?= $d['email'] ?></td>
                                            <td>
                                                <button type="button" class="btn btn-primary btn-sm" onclick="get_data_distributor(<?= $d['distributor_id'] ?>)" data-toggle="modal" data-target="#modal_edit"><i class="fas fa-edit"></i></button>
                                                <a href="<?= base_url('admin/delete_distributor/') . $d['distributor_id']; ?>" class="btn btn-danger btn-sm" title="Delete" onClick="return confirm('Data will be deleted! ')"><i class="fas fa-trash"></i></a>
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

<!-- modal tambah -->
<div class="modal fade" id="modal_tambah" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <form action="<?= base_url('admin/distributor'); ?>" method="post">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add New Distributor</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

                    <div class="form-group">
                        <label for="distributor_name" class="col-form-label">Distributor Name</label>
                        <div class="input-group mb-2 mr-sm-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="fas fa-users"></i></div>
                            </div>
                            <input type="text" class="form-control" id="distributor_name" name="distributor_name" value="<?= set_value('distributor_name'); ?>" required>
                        </div>
                    </div>


                    <!-- Country -->
                    <div class="form-group">
                        <label>Country</label>
                        <select class="form-control" id="country" name="country" required>
                            <option value="">-- Select Country --</option>
                        </select>
                    </div>

                    <!-- State -->
                    <div class="form-group">
                        <label>State</label>
                        <select class="form-control" id="state" name="state" required>
                            <option value="">-- Select State --</option>
                        </select>
                    </div>

                    <!-- City -->
                    <div class="form-group">
                        <label>City</label>
                        <select class="form-control" id="city" name="city" required>
                            <option value="">-- Select City --</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="phone" class="col-form-label">Phone</label>
                        <div class="input-group mb-2 mr-sm-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="fas fa-phone"></i></div>
                            </div>
                            <input type="text" class="form-control" id="phone" name="phone" value="<?= set_value('phone'); ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email" class="col-form-label">Email</label>
                        <div class="input-group mb-2 mr-sm-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="fas fa-envelope"></i></div>
                            </div>
                            <input type="email" class="form-control" id="email" name="email" value="<?= set_value('email'); ?>" required>
                        </div>
                    </div>

                    <div class="modal-footer" id="modal_button">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-dark" id="btn_send" name="btn_send">Send</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>



<!-- modal edit -->
<div class="modal fade" id="modal_edit" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <form action="<?= base_url('admin/edit_distributor'); ?>" method="post">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Edit Distributor</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

                    <div class="form-group">
                        <label for="edit_distributor_name" class="col-form-label">Distributor Name</label>
                        <div class="input-group mb-2 mr-sm-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="fas fa-users"></i></div>
                            </div>
                            <input type="hidden" class="form-control" id="distributor_id" name="distributor_id" value="<?= set_value('distributor_id'); ?>">
                            <input type="text" class="form-control" id="edit_distributor_name" name="edit_distributor_name" value="<?= set_value('edit_distributor_name'); ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="edit_country" class="col-form-label">Country</label>
                        <div class="input-group mb-2 mr-sm-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="fas fa-globe-europe"></i></div>
                            </div>
                            <input type="text" class="form-control" id="edit_country" name="edit_country" value="<?= set_value('edit_country'); ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="edit_state" class="col-form-label">State</label>
                        <div class="input-group mb-2 mr-sm-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="fas fa-city"></i></div>
                            </div>
                            <input type="text" class="form-control" id="edit_state" name="edit_state" value="<?= set_value('edit_state'); ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="edit_city" class="col-form-label">City</label>
                        <div class="input-group mb-2 mr-sm-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="fas fa-building"></i></div>
                            </div>
                            <input type="text" class="form-control" id="edit_city" name="edit_city" value="<?= set_value('edit_city'); ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="edit_phone" class="col-form-label">Phone</label>
                        <div class="input-group mb-2 mr-sm-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="fas fa-phone"></i></div>
                            </div>
                            <input type="text" class="form-control" id="edit_phone" name="edit_phone" value="<?= set_value('edit_phone'); ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="edit_email" class="col-form-label">Email</label>
                        <div class="input-group mb-2 mr-sm-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="fas fa-envelope"></i></div>
                            </div>
                            <input type="email" class="form-control" id="edit_email" name="edit_email" value="<?= set_value('edit_email'); ?>" required>
                        </div>
                    </div>


                </div>
                <div class="modal-footer" id="modal_button">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark" id="btn_send" name="btn_send">Send</button>
                </div>
            </div>
        </div>
    </form>
</div>