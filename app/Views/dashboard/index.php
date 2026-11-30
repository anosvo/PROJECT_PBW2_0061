<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <?php foreach ($boxes as $box): ?>
        <div class="col-lg-3 col-6">
            <?= $this->include('components/small_box', $box) ?>
        </div>
    <?php endforeach; ?>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Selamat datang, <?= esc($user->nama) ?></h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse" aria-label="Lipat kartu">
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                Layout ini dirender dari lima partial di <code>app/Views/layout/</code>.
                Halaman ini hanya berisi konten di dalam <code>section('content')</code>.
            </div>
            <div class="card-footer">
                <a href="<?= base_url('profil') ?>" class="btn btn-primary btn-sm">Buka Profil Mahasiswa</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
