<h2>Admissions</h2>

<table border="1" width="100%">
<tr>
    <th>ID</th>
    <th>Fullname</th>
    <th>Birthdate</th>
    <th>Contact</th>
    <th>Gender</th>
    <th>Email</th>
    <th>Address</th>
    <th>LRN</th>
    <th>School</th>
    <th>Year Grad</th>
    <th>GWA</th>
    <th>Good Moral</th>
    <th>Valid ID</th>
    <th>Approved</th>
    <th>Remarks</th>
</tr>

<?php foreach($admissions as $a): ?>
<tr>
    <td><?= $a->id ?></td>
    <td><?= $a->fullname ?></td>
    <td><?= $a->birthdate ?></td>
    <td><?= $a->contact_number ?></td>
    <td><?= $a->gender ?></td>
    <td><?= $a->email ?></td>
    <td><?= $a->address ?></td>
    <td><?= $a->lrn ?></td>
    <td><?= $a->school_graduated ?></td>
    <td><?= $a->year_graduated ?></td>
    <td><?= $a->sh_gwa ?></td>

    <!-- IMAGE: Good Moral -->
    <td>
        <?php if($a->good_moral): ?>
            <img src="<?= base_url('uploads/good-moral/'.$a->good_moral) ?>" width="80">
        <?php endif; ?>
    </td>

    <!-- IMAGE: Valid ID -->
    <td>
        <?php if($a->valid_id): ?>
            <img src="<?= base_url('uploads/valid-id/'.$a->valid_id) ?>" width="80">
        <?php endif; ?>
    </td>

    <td><?= $a->is_approved ? 'YES' : 'NO' ?></td>
    <td><?= $a->remarks ?></td>
</tr>
<?php endforeach; ?>

</table>