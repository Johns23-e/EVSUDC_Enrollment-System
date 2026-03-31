<h2>Admission List</h2>
<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Status</th>
            <th>Remarks</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($admissions as $admission): ?>
        <tr>
            <td><?php echo $admission['id']; ?></td>
            <td><?php echo $admission['fullname']; ?></td>
            <td><?php echo $admission['email']; ?></td>
            <td>
                <?php 
                    if($admission['is_approved'] == 1) echo 'Accepted ✅';
                    elseif($admission['is_approved'] == 2) echo 'Disapproved ❌';
                    elseif($admission['is_approved'] == 3) echo 'No assessment';
                    elseif($admission['is_approved'] == 4) echo 'Queue';
                    else echo 'Pending ⏳';
                ?>
            </td>
            <?php if($admission['is_approved'] == 2): ?>
                <td><?php echo $admission['remarks']; ?></td>
            <?php elseif($admission['is_approved'] == 1): ?>
                <td style='text-align: center'>---</td>
            <?php elseif($admission['is_approved'] == 3): ?>
                <td style='text-align: center'>No assessment</td>  
            <?php elseif($admission['is_approved'] == 4): ?>
                <td style='text-align: center'>In Queue</td>                
            <?php elseif($admission['is_approved'] == 0): ?>
                <td style='text-align: center'>In the process</td>                
            <?php endif; ?>
            <td>
                <a href="<?php echo base_url('registrar/check_admission/'.$admission['id']); ?>">See More</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>