<h2>Users</h2>

<a href="<?php echo site_url('admin/create_user'); ?>">+ Add User</a>

<table border="1" width="100%">
    <tr>
        <th>ID</th>
        <th>Fullname</th>
        <th>Email</th>
        <th>Role</th>
        <th>Year</th>
        <th>Action</th>
    </tr>

    <?php foreach($users as $u): ?>
    <tr>
        <td><?php echo $u->id; ?></td>
        <td><?php echo $u->fullname; ?></td>
        <td><?php echo $u->email; ?></td>
        <td><?php echo $u->role; ?></td>
        <td><?php echo $u->year; ?></td>
        <td>
            <a href="<?php echo site_url('admin/delete/'.$u->id); ?>" 
               onclick="return confirm('Delete this user?')">
               Delete
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>