<h2>Edit Profile</h2>

<form method="post" action="<?= base_url('user/update') ?>" enctype="multipart/form-data">
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="name" class="form-control" value="<?= $user['name'] ?>" required>
    </div>
    <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username" class="form-control" value="<?= $user['username'] ?>" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="<?= $user['email'] ?>" required>
    </div>
    <div class="mb-3">
        <label>Password (isi jika ingin ganti)</label>
        <input type="password" name="password" class="form-control">
    </div>
    <div class="mb-3">
        <label>Profile Picture</label><br>
        <img src="<?= base_url('uploads/' . $user['profile_picture']) ?>" width="80" class="mb-2 rounded-circle"><br>
        <input type="file" name="profile_picture" class="form-control">
        <small>Biarkan kosong jika tidak ingin ganti</small>
    </div>
    <button type="submit" class="btn btn-primary">Update Profile</button>
</form>
