<!DOCTYPE html>
<html>
<head>
    <title>Fees List</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f5f5f5; }
    </style>
</head>
<body>

<h2>Fees List</h2>

<table>
    <thead>
        <tr>
            <th>Fee Name</th>
            <th>Description</th>
            <th>Amount (PHP)</th>
            <th>Type</th>
            <th>FHE Covered</th>
        </tr>
    </thead>
    <tbody>
        <?php if(!empty($fees)): ?>
            <?php foreach($fees as $fee): ?>
                <tr>
                    <td><?= $fee->fee_name ?></td>
                    <td><?= $fee->description ?></td>
                    <td><?= number_format($fee->amount, 2) ?></td>
                    <td><?= $fee->fee_type ?></td>
                    <td><?= $fee->is_fhe_covered ? 'Yes' : 'No' ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="8">No fees found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>