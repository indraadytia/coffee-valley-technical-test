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
                                        <th>Bean Name</th>
                                        <th>Description</th>
                                        <th>Price</th>
                                        <th>Button</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1; ?>
                                    <?php foreach ($beans as $b) : ?>
                                        <tr>
                                            <td scope="row"><?= $i; ?></td>
                                            <td><?= $b['bean_name'] ?></td>
                                            <td><?= $b['description'] ?></td>
                                            <td>$ <?= number_format($b['price'], 2, ',', '.') ?></td>
                                            <td>
                                                <button type="button" class="btn btn-primary btn-sm" onclick="get_data_catalog(<?= $b['bean_id'] ?>)" data-toggle="modal" data-target="#modal_edit"><i class="fas fa-edit"></i></button>
                                                <a href="<?= base_url('admin/delete_catalog/') . $b['bean_id']; ?>" class="btn btn-danger btn-sm" title="Delete" onClick="return confirm('Data will be deleted! ')"><i class="fas fa-trash"></i></a>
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
    <form action="<?= base_url('admin/catalog'); ?>" method="post">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add New Bean</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

                    <div class="form-group">
                        <label for="bean_name" class="col-form-label">Bean Name</label>
                        <div class="input-group mb-2 mr-sm-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="fas fa-globe-europe"></i></div>
                            </div>
                            <input type="text" class="form-control" id="bean_name" name="bean_name" value="<?= set_value('bean_name'); ?>" required>
                        </div>
                    </div>



                    <div class="form-group">
                        <label for="description" class="col-form-label">Description</label>
                        <div class="input-group mb-2 mr-sm-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="fas fa-file-alt"></i></div>
                            </div>
                            <textarea class="form-control" id="description" name="description" rows="3" required><?= set_value('description'); ?></textarea>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="price" class="col-form-label">Price</label>
                        <div class="input-group mb-2 mr-sm-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="fas fa-dollar-sign"></i></div>
                            </div>
                            <input type="text" class="form-control" id="price" name="price" value="<?= set_value('price'); ?>" required>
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
    <form action="<?= base_url('admin/edit_catalog'); ?>" method="post">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Edit Catalog</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

                    <div class="form-group">
                        <label for="edit_bean_name" class="col-form-label">Bean Name</label>
                        <div class="input-group mb-2 mr-sm-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="fas fa-coffee"></i></div>
                            </div>
                            <input type="hidden" class="form-control" id="bean_id" name="bean_id" value="<?= set_value('bean_id'); ?>">
                            <input type="text" class="form-control" id="edit_bean_name" name="edit_bean_name" value="<?= set_value('edit_bean_name'); ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="edit_description" class="col-form-label">Description</label>
                        <div class="input-group mb-2 mr-sm-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="fas fa-file-alt"></i></div>
                            </div>
                            <textarea class="form-control" id="edit_description" name="edit_description" rows="3" required><?= set_value('edit_description'); ?></textarea>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="edit_price" class="col-form-label">Price</label>
                        <div class="input-group mb-2 mr-sm-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="fas fa-dollar-sign"></i></div>
                            </div>
                            <input type="text" class="form-control" id="edit_price" name="edit_price" value="<?= set_value('edit_price'); ?>" required>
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