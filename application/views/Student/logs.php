<table border="1" width="100%">
    <tr>
        <th>ID</th>
        <th>User ID</th>
        <th>Action</th>
        <th>Module</th>
        <th>Description</th>
        <th>IP</th>
        <th>Status</th>
        <th>Date</th>
    </tr>

    <?php foreach($logs as $log): ?>
    <tr>
        <td><?= $log->id ?></td>
        <td><?= $log->user_id ?></td>
        <td><?= $log->action ?></td>
        <td><?= $log->module ?></td>
        <td><?= $log->description ?></td>
        <td><?= $log->ip_address ?></td>
        <td><?= $log->status ?></td>
        <td><?= $log->created_at ?></td>
    </tr>
    <?php endforeach; ?>
</table>