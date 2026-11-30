<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <img src="<?= base_url($mhs->foto) ?>" class="rounded-circle shadow mb-3" width="128" height="128"
                     alt="<?= esc($mhs->nama, 'attr') ?>">
                <h4 class="mb-1"><?= esc($mhs->nama) ?></h4>
                <p class="text-secondary mb-0"><?= esc($mhs->prodi) ?></p>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Data Akademik</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <tbody>
                        <tr><th style="width:30%">Nama</th><td><?= esc($mhs->nama) ?></td></tr>
                        <tr><th>NIM</th><td><?= esc($mhs->nim) ?></td></tr>
                        <tr><th>Program Studi</th><td><?= esc($mhs->prodi) ?></td></tr>
                        <tr><th>Kelas</th><td><?= esc($mhs->kelas) ?></td></tr>
                        <tr><th>Semester</th><td><?= esc($mhs->semester) ?></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
