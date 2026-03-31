<h2>My Grades</h2>

<?php
$grouped = [];

foreach($grades as $g){
    $key = $g->start_year.'-'.$g->end_year.' '.$g->semester;
    $grouped[$key][] = $g;
}
?>

<?php foreach($grouped as $sy => $subjects): ?>

<h3>School Year: <?php echo $sy; ?></h3>
<a href="<?php echo site_url('student/download_pdf'); ?>" class="btn btn-primary"> Download PDF </a>
<table border="1" width="100%">
<tr>
<th>Code</th>
<th>Description</th>
<th>Unit</th>
<th>Grade</th>
<th>Remarks</th>
</tr>

<?php foreach($subjects as $s): ?>

<tr>
<td><?php echo $s->course_code; ?></td>
<td><?php echo $s->description; ?></td>
<td><?php echo $s->unit; ?></td>

<td><?php echo $s->gwa ? $s->gwa : ''; ?></td>
<td><?php echo $s->remarks ? $s->remarks : ''; ?></td>
</tr>

<?php endforeach; ?>

</table>

<br><br>

<?php endforeach; ?>