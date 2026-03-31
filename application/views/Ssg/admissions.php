<h3>Admissions per School Year</h3>

<table class="table table-bordered">
<thead>
<tr>
<th>School Year</th>
<th>Semester</th>
<th>Total Admissions</th>
</tr>
</thead>

<tbody>
<?php foreach($admissions as $a): ?>
<tr>
<td><?php echo $a->start_year . ' - ' . $a->end_year; ?></td>
<td><?php echo $a->semester; ?></td>
<td><?php echo $a->total_admissions; ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>