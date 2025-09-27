<h2>Dashboard Admin</h2>
<a href="<?= base_url('admin/create') ?>" class="btn btn-success mb-2">Tambah User</a>
<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Username</th>
        <th>Email</th>
        <th>Role</th>
        <th>Aksi</th>
    </tr>
    <?php foreach($users as $user): ?>
    <tr>
        <td><?= $user['id'] ?></td>
        <td><?= $user['name'] ?></td>
        <td><?= $user['username'] ?></td>
        <td><?= $user['email'] ?></td>
        <td><?= $user['role_name'] ?></td>
        <td>
            <a href="<?= base_url('admin/edit/' . $user['id']) ?>" class="btn btn-primary btn-sm">Edit</a>
            <a href="<?= base_url('admin/delete/' . $user['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
