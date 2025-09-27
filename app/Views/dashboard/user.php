<h2>Dashboard User</h2>
<p>Selamat datang, <?= session()->get('username') ?>!</p>
<a href="<?= base_url('user/edit') ?>" class="btn btn-success">Edit Profile</a>
