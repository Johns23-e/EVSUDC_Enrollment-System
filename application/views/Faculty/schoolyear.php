<!DOCTYPE html>
<html>
<head>

<title>School Year Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="container mt-4">
<?php echo $this->session->flashdata('error'); ?>
<h3>Create School Year</h3>

<form method="post" action="<?php echo base_url('faculty/create'); ?>" class="mb-4">

<div class="row">

<div class="col-md-3">
<label>Start Year</label>
<input type="number" name="start_year" class="form-control" required>
</div>

<div class="col-md-3">
<label>End Year</label>
<input type="number" name="end_year" class="form-control" required>
</div>

<div class="col-md-3">
<label>Semester</label>
<select name="semester" class="form-control" required>
<option value="1st">1st</option>
<option value="2nd">2nd</option>
<option value="Summer">Summer</option>
</select>
</div>

<div class="col-md-3 d-flex align-items-end">
<button type="submit" class="btn btn-primary w-100">Create</button>
</div>

</div>

</form>


<h3>School Year List</h3>

<table class="table table-bordered">

<thead>

<tr>
<th>ID</th>
<th>School Year</th>
<th>Semester</th>
<th>Status</th>
<th width="200">Action</th>
</tr>

</thead>

<tbody>
    <?php foreach($school_years as $sy): ?>
        <tr>
        <td><?php echo $sy->id; ?></td>
        <td> <?php echo $sy->start_year . '-' . $sy->end_year; ?> </td>
        <td><?php echo $sy->semester; ?></td>
        <td> <?php if($sy->is_started==1 && $sy->is_ended==0): ?>
        <span class="badge bg-success">Active</span>
        <?php else: ?>
        <span class="badge bg-secondary">Ended</span>
        <?php endif; ?>
        </td>
        <td>
        <button class="btn btn-warning btn-sm"
        data-bs-toggle="modal"
        data-bs-target="#edit<?php echo $sy->id; ?>">
        Edit
        </button>

        <?php if($sy->is_started==1 && $sy->is_ended==0): ?>

        <a class="btn btn-danger btn-sm"
        href="<?php echo base_url('faculty/end/'.$sy->id); ?>"
        onclick="return confirm('End this semester?')">
        End
        </a>

        <?php endif; ?>

    </td>

    </tr>


<!-- EDIT MODAL -->
<div class="modal fade" id="edit<?php echo $sy->id; ?>" tabindex="-1">

<div class="modal-dialog">

<div class="modal-content">

<div class="modal-header">
<h5 class="modal-title">Edit School Year</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<form method="post" action="<?php echo base_url('faculty/update_schoolyear/'.$sy->id); ?>">

<div class="modal-body">

<label>Start Year</label>
<input type="number"
name="start_year"
class="form-control mb-2"
value="<?php echo $sy->start_year; ?>"
required>

<label>End Year</label>
<input type="number"
name="end_year"
class="form-control mb-2"
value="<?php echo $sy->end_year; ?>"
required>

<label>Semester</label>

<select name="semester" class="form-control">

<option value="1st" <?php if($sy->semester=='1st') echo 'selected'; ?>>1st</option>

<option value="2nd" <?php if($sy->semester=='2nd') echo 'selected'; ?>>2nd</option>

<option value="Summer" <?php if($sy->semester=='Summer') echo 'selected'; ?>>Summer</option>

</select>

</div>

<div class="modal-footer">

<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

<button type="submit" class="btn btn-primary">Update</button>

</div>

</form>

</div>

</div>

</div>

<?php endforeach; ?>

</tbody>

</table>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>