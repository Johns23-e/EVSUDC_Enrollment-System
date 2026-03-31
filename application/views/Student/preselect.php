<!DOCTYPE html>
<html>
<head>
    <title>Preselect Courses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .table-actions { cursor: pointer; color: blue; }
        .table-actions:hover { text-decoration: underline; }
    </style>
</head>
<body class="container mt-4">

<h2>Preselect Courses for School Year: <?php echo $school_year->name ?? ''; ?></h2>
<h4>Available Courses</h4>
<?php if (!empty($available_courses)): ?>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Code</th>
            <th>Description</th>
            <th>Unit</th>
            <th>Type</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($available_courses as $course): ?>
        <tr>
            <td><?php echo $course->code; ?></td>
            <td><?php echo $course->description; ?></td>
            <td><?php echo $course->unit; ?></td>
            <td>
                <?php 
                    echo "<div style='display:flex;'>",$course->subject_type;
                    if ($course->subject_type == 'MAJOR'){
                        echo "<div style='color: red'>*</div></div>";
                    } else {
                        echo "</div>";
                    }
                ?>
            </td>
            <td>
                <button class="btn btn-sm btn-primary add-temp" data-code="<?php echo $course->code; ?>"
                        data-desc="<?php echo $course->description; ?>" data-unit="<?php echo $course->unit; ?>">
                    Add
                </button>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p>No courses available to preselect for your year.</p>
<?php endif; ?>
<h4>Temporary Preselected Subjects</h4>
<form method="post" action="<?php echo base_url('student/submit_preselected'); ?>">
    <table class="table table-bordered" id="temp-table">
        <thead>
            <tr>
                <th>Code</th>
                <th>Description</th>
                <th>Unit</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($temp_preselect)): ?>
            <?php foreach ($temp_preselect as $temp): ?>
                <tr>
                    <td><input type="hidden" name="course_codes[]" value="<?php echo $temp['code']; ?>">
                        <?php echo $temp['code']; ?>
                    </td>
                    <td><?php echo $temp['description']; ?></td>
                    <td><?php echo $temp['unit']; ?></td>
                    <td><span class="table-actions remove-temp">Remove</span></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>

    <!-- Always show submit button -->
    <button type="submit" class="btn btn-success">Submit Preselected Subjects</button>
</form>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){

    // Add to temp table
    $('.add-temp').click(function(){
        let code = $(this).data('code');
        let desc = $(this).data('desc');
        let unit = $(this).data('unit');

        // Check if already added
        if ($('#temp-table input[value="'+code+'"]').length) {
            alert('Already added to temporary subjects.');
            return;
        }

        let row = `<tr>
            <td><input type="hidden" name="course_codes[]" value="${code}">${code}</td>
            <td>${desc}</td>
            <td>${unit}</td>
            <td><span class="table-actions remove-temp">Remove</span></td>
        </tr>`;
        $('#temp-table tbody').append(row);
    });

    // Remove from temp table
    $(document).on('click', '.remove-temp', function(){
        $(this).closest('tr').remove();
    });

});
</script>
</body>
</html>