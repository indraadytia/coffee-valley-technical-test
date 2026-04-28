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
                                    <button type="button" class="btn btn-sm btn-light float-sm-right" data-toggle="modal" data-target="#modal_tambah">Add New</button>

                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Author</th>
                                        <th>Button</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1; ?>
                                    <?php foreach ($upload as $u) : ?>
                                        <tr>
                                            <td scope="row"><?= $i; ?></td>
                                            <td><?= $u['title'] ?></td>
                                            <td><?= $u['author'] ?></td>
                                            <td>
                                                <a href="<?= base_url('uploads/files/' . $u['file_name']); ?>" class="btn btn-primary btn-sm" target="_blank"> <i class="fas fa-download"></i> </a>
                                                <a href="<?= base_url('admin/delete_file/') . $u['upload_id']; ?>" class="btn btn-danger btn-sm" title="Delete" onClick="return confirm('Data will be deleted! ')"><i class="fas fa-trash"></i></a>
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
    <?= form_open_multipart('admin/uploads'); ?>

    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add New File</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <div class="form-group">
                    <label for="title" class="col-form-label">Title</label>
                    <div class="input-group mb-2 mr-sm-2">
                        <div class="input-group-prepend">
                            <div class="input-group-text"><i class="fas fa-file-alt"></i></div>
                        </div>
                        <input type="text" class="form-control" id="title" name="title" value="<?= set_value('title'); ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="author" class="col-form-label">Author</label>
                    <div class="input-group mb-2 mr-sm-2">
                        <div class="input-group-prepend">
                            <div class="input-group-text"><i class="fas fa-user"></i></div>
                        </div>
                        <input type="text" class="form-control" id="author" name="author" value="<?= set_value('author'); ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="file_upload">File Upload</label>
                    <div class="input-group">
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="file_upload" name="file_upload" aria-describedby="file_upload" required>
                            <label class="custom-file-label" for="file_upload">Choose file</label>
                        </div>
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