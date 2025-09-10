<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<div class="container">
    <div class="row">
        <div class="col-8">
            <h2 class="my-3">Form Tambah Data Komik</h2>
           <?php if(session('validation')): ?>
    <div class="alert alert-danger">
        <?= session('validation')->listErrors(); ?>
    </div>
<?php endif; ?>

            <form action="/komik/save" method="post" enctype="multipart/form-data">
                <?= csrf_field(); ?>
                <div class="row mb-3">
                    <label for="judul" class="col-sm-2 col-form-label">Judul</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="judul" name="judul" autofocus>
                    </div>
                </div>

                 <div class="row mb-3">
                    <label for="penulis" class="col-sm-2 col-form-label">Penulis</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="penulis" name="penulis">
                    </div>
                </div>

                    <div class="row mb-3">
                    <label for="penerbit" class="col-sm-2 col-form-label">Penerbit</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="penerbit" name="penerbit">
                    </div>
                </div>
               <div class="row mb-3">
    <div class="row mb-3">
    <label for="sampul" class="col-sm-2 col-form-label">Sampul</label>
    <div class="col-sm-10">
        <input class="form-control" type="file" id="sampul" name="sampul" accept="image/*" onchange="previewImg()">
        <div class="mt-2">
            <img id="img-preview" src="" alt="Preview Sampul" class="img-thumbnail d-none" style="max-height: 200px;">
        </div>
    </div>
</div>

<script>
function previewImg() {
    const sampul = document.querySelector('#sampul');
    const imgPreview = document.querySelector('#img-preview');

    const fileSampul = sampul.files[0];
    if (fileSampul) {
        const reader = new FileReader();
        reader.onload = function(e) {
            imgPreview.classList.remove('d-none');
            imgPreview.src = e.target.result;
        }
        reader.readAsDataURL(fileSampul);
    } else {
        imgPreview.classList.add('d-none');
        imgPreview.src = "";
    }
}
</script>


                    </div>
                <!-- Tombol diatur dengan offset agar sejajar -->
                <div class="row mb-3">
                    <div class="col-sm-10 offset-sm-2">
                        <button type="submit" class="btn btn-primary">Tambah Data</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>

<?= $this->endSection(); ?>
