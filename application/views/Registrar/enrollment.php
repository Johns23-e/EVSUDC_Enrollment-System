<h3>Student Enrollments</h3>
<?php if(!empty($assignment_notice)): ?>
    <p style="color:#b42318; font-weight:700;"><?php echo $assignment_notice; ?></p>
<?php endif; ?>
<table border="1" width="100%">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>View Subjects</th>
</tr>
<?php if(!empty($enrollments)): ?>
    <?php foreach($enrollments as $student): ?>
    <tr>
        <td><?php echo $student->fullname; ?></td>
        <td><?php echo $student->email; ?></td>
        <td>
            <button class="btn-view-subjects btn btn-primary" data-id="<?php echo $student->id; ?>" data-bs-toggle="modal" data-bs-target="#subjectsModal">
                View Subjects
            </button>
        </td>
    </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr><td colspan="3">No students found.</td></tr>
<?php endif; ?>
</table>

<!-- Modal -->
<div class="modal fade" id="subjectsModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Enrolled Subjects</h5>
      </div>
      <div class="modal-body">
        <table class="table table-bordered" id="subjectsTable">
          <thead>
            <tr>
              <th>Code</th>
              <th>Description</th>
              <th>Unit</th>
              <th>Drop</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
        <div class="mt-2">
            <select id="addCourseSelect" class="form-select"></select>
            <button id="addSubjectBtn" class="btn btn-success mt-2">Add Subject</button>
        </div>

        <div class="mt-3">
            <h6>Shift Subject</h6>
            <select id="shiftFromSelect" class="form-select mt-1"></select>
            <select id="shiftToSelect" class="form-select mt-2"></select>
            <button id="shiftSubjectBtn" class="btn btn-warning mt-2">Shift Subject</button>
        </div>

            <!-- Accept Student -->
            <div class="mt-3">
            <button id="acceptStudentBtn" class="btn btn-primary">Submit Enrollment</button>
            </div>
      </div>
    </div>
  </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
var currentStudentId = null;

$(document).ready(function(){

    function loadSubjects(studentId){
        currentStudentId = studentId;
        $('#subjectsTable tbody').html('');
        $('#addCourseSelect').html('<option>Loading...</option>');
        $('#shiftFromSelect').html('<option>Loading current subjects...</option>');
        $('#shiftToSelect').html('<option>Loading target subjects...</option>');

        // Fetch enrolled subjects
        $.getJSON('<?php echo base_url("registrar/enrollment_details"); ?>/' + studentId, function(data){
            $('#subjectsTable tbody').html('');
            $('#shiftFromSelect').html('');
            if(data.length > 0){
                $.each(data, function(i, sub){
                    $('#subjectsTable tbody').append(
                        '<tr>'+
                        '<td>'+sub.code+'</td>'+
                        '<td>'+sub.description+'</td>'+
                        '<td>'+sub.unit+'</td>'+
                        '<td><button class="btn btn-danger btn-sm remove-subject" data-id="'+sub.enrollment_id+'">Remove</button></td>'+
                        '</tr>'
                    );
                    $('#shiftFromSelect').append('<option value="'+sub.enrollment_id+'">'+sub.code+' - '+sub.description+'</option>');
                });
            } else {
                $('#subjectsTable tbody').html('<tr><td colspan="4">No subjects enrolled.</td></tr>');
                $('#shiftFromSelect').append('<option disabled>No current subjects</option>');
            }
        });

        // Fetch available courses
        $.getJSON('<?php echo base_url("registrar/available_courses"); ?>/' + studentId, function(courses){
            $('#addCourseSelect').html('');
            $('#shiftToSelect').html('');
            if(courses.length > 0){
                $.each(courses, function(i, course){
                    $('#addCourseSelect').append('<option value="'+course.code+'">'+course.code+' - '+course.description+'</option>');
                    $('#shiftToSelect').append('<option value="'+course.code+'">'+course.code+' - '+course.description+'</option>');
                });
            } else {
                $('#addCourseSelect').append('<option disabled>No courses available</option>');
                $('#shiftToSelect').append('<option disabled>No target subject available</option>');
            }
        });
    }

    // Open modal
    $('.btn-view-subjects').click(function(){
        var studentId = $(this).data('id');
        loadSubjects(studentId);
    });

    // Remove subject
    $(document).on('click', '.remove-subject', function(){
        var enrollId = $(this).data('id');
        if(confirm('Remove this subject?')){
            $.post('<?php echo base_url("registrar/remove_subject"); ?>/'+enrollId, function(){
                loadSubjects(currentStudentId);
            });
        }
    });
    $('#acceptStudentBtn').click(function(){

        // count rows in subjects table
        let subjectCount = $('#subjectsTable tbody tr').length;

        // check if table only contains the "No subjects" row
        if(subjectCount === 0 || $('#subjectsTable tbody tr td').first().text() === 'No subjects enrolled.'){
            alert('No course selected.');
            return;
        }

        if(confirm('Submit enrollment and accept this student?')){
            $.post('<?php echo base_url("registrar/accept_student"); ?>/' + currentStudentId, function(resp){
                resp = JSON.parse(resp);

                if(resp.success){
                    alert('Student accepted successfully!');
                    $('#subjectsModal').modal('hide');
                }else{
                    alert(resp.message);
                }
            });
        }

    });
    // Add subject
    $('#addSubjectBtn').click(function(){
        var courseCode = $('#addCourseSelect').val();
        if(courseCode){
            $.post('<?php echo base_url("registrar/add_subject"); ?>', {student_id: currentStudentId, course_code: courseCode}, function(resp){
                resp = JSON.parse(resp);
                if(resp.success){
                    loadSubjects(currentStudentId);
                } else {
                    alert(resp.message);
                }
            });
        }
    });

    // Shift subject (drop + add in one action)
    $('#shiftSubjectBtn').click(function(){
        var fromEnrollmentId = $('#shiftFromSelect').val();
        var toCourseCode = $('#shiftToSelect').val();
        if(!fromEnrollmentId || !toCourseCode){
            alert('Please choose source and target subjects for shifting.');
            return;
        }
        if(confirm('Shift selected subject to the new one?')){
            $.post('<?php echo base_url("registrar/shift_subject"); ?>', {
                student_id: currentStudentId,
                from_enrollment_id: fromEnrollmentId,
                to_course_code: toCourseCode
            }, function(resp){
                resp = JSON.parse(resp);
                if(resp.success){
                    loadSubjects(currentStudentId);
                } else {
                    alert(resp.message);
                }
            });
        }
    });

});
</script>