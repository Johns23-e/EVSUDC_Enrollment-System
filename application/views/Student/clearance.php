<h2>My Clearance</h2>

<?php

$grouped = [];

foreach($clearance as $c)
{
    $key = $c->start_year.'-'.$c->end_year.' '.$c->semester;

    $grouped[$key][] = $c;
}

?>

<?php foreach($grouped as $sy => $rows): ?>

<h3>School Year: <?php echo $sy; ?></h3>
<h4>Institutional Clearance</h4>
<table border="1" width="100%">
<tr>
<th>Office</th>
<th>Signed By</th>
<th>Status</th>
</tr>

<?php

$offices = [
'LIBRARIAN',
'FACULTY',
'REGISTRAR',
'SSG',
'STUDENTORG',
'CASHIER'
];

foreach($offices as $o):

$signed = false;
$signed_by = '';

foreach($rows as $r)
{
    if($r->type == $o)
    {
        $signed = $r->has_signed;
        $signed_by = $r->signed_by;
    }
}

?>

<tr>

<td><?php echo $o; ?></td>

<td><?php echo $signed_by ? $signed_by : '-'; ?></td>

<td>
<?php
if($signed)
{
    echo "Signed";
}
else
{
    echo "Pending";
}
?>
</td>

</tr>

<?php endforeach; ?>

</table>

<br><br>

<?php endforeach; ?>