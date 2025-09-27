<h2>Edit Profile</h2>

<?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<form method="post" action="<?= base_url('user/update') ?>" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="name" class="form-label">Nama</label>
        <input type="text" name="name" id="name" class="form-control" value="<?= esc($user['name']) ?>" required>
    </div>

    <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" name="username" id="username" class="form-control" value="<?= esc($user['username']) ?>" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" id="email" class="form-control" value="<?= esc($user['email']) ?>" required>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password (isi jika ingin ganti)</label>
        <input type="password" name="password" id="password" class="form-control">
    </div>

    <div class="mb-3">
        <label for="profile_picture" class="form-label">Profile Picture</label><br>
        <img src="<?= base_url('uploads/' . $user['profile_picture']) ?>" width="80" class="mb-2 rounded-circle"><br>
        <input type="file" name="profile_picture" id="profile_picture" class="form-control">
        <small class="text-muted">Biarkan kosong jika tidak ingin ganti</small>
    </div>

    <button type="submit" class="btn btn-primary">Update Profile</button>
    <a href="<?= base_url('user') ?>" class="btn btn-secondary ms-2">Kembali</a>
</form>
