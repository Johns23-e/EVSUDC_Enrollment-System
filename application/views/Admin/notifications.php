<h2>Notifications</h2>

<!-- SEND FORM -->
<form method="post">

    <p>Role:</p>
    <select name="role" id="role" required>
        <?php foreach($roles as $r): ?>
            <option value="<?= $r ?>"><?= ucfirst($r) ?></option>
        <?php endforeach; ?>
    </select>

    <p>User:</p>
    <select name="user_id" id="user_id" required>
        <option value="all">-- All Users in Role --</option>
        <?php foreach($users as $u): ?>
            <option value="<?= $u->id ?>" data-role="<?= $u->role ?>">
                <?= $u->fullname ?> (<?= $u->role ?>)
            </option>
        <?php endforeach; ?>
    </select>

    <p>Title:</p>
    <input type="text" name="title" required>

    <p>Message:</p>
    <textarea name="message" required></textarea>

    <p>Type:</p>
    <select name="type">
        <option value="system">system</option>
        <option value="announcement">announcement</option>
        <option value="warning">warning</option>
    </select>

    <p>URL (optional):</p>
    <input type="text" name="url">

    <br><br>
    <button type="submit">Send</button>

</form>

<hr>

<!-- LIST -->
<table border="1" width="100%">
<tr>
    <th>ID</th>
    <th>Recipient</th>
    <th>Title</th>
    <th>Message</th>
    <th>Type</th>
    <th>Status</th>
    <th>Date</th>
    <th>Action</th>
</tr>

<?php foreach($notifications as $n): ?>
<tr>
    <td><?= $n->id ?></td>
    <td><?= $n->fullname ?></td>
    <td><?= $n->title ?></td>
    <td><?= $n->message ?></td>
    <td><?= $n->type ?></td>
    <td><?= $n->is_read ? 'Read' : 'Unread' ?></td>
    <td><?= $n->sent_date ?></td>
    <td>
        <?php if(!$n->is_read): ?>
            <a href="?read=<?= $n->id ?>">Mark Read</a> |
        <?php endif; ?>
        <a href="?delete=<?= $n->id ?>" onclick="return confirm('Delete?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>

</table>