<!DOCTYPE html>
<html>
<head>
<title>FHE Submission</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
canvas{border:1px solid #000; cursor:crosshair;}
</style>
</head>
<body>
<div class="container mt-5">

<h3>FHE Submission - School Year: <?php echo isset($school_year) ? $school_year->start_year.'-'.$school_year->end_year : ''; ?></h3>

<?php if(isset($submission) && $submission): ?>

<?php if(!$submission->signature_path || !$submission->guardian_signature): ?>
<div class="alert alert-warning">
FHE uploaded but signatures missing. Please sign below.
</div>

<input type="hidden" id="submission_id" value="<?php echo $submission->id; ?>">

<button class="btn btn-warning" id="startSign">Add Signatures</button>

<?php else: ?>
<div class="alert alert-success">FHE Completed</div>
<?php if($submission && $submission->signature_path && $submission->guardian_signature): ?>
    <a class="btn btn-success" href="<?php echo site_url('student/download_fhe_pdf/'.$submission->id); ?>">Download FHE</a>
<?php endif; ?>
<?php endif; ?>

<?php else: ?>
<form id="fheForm" action="<?php echo site_url('student/upload'); ?>" method="post" enctype="multipart/form-data">
<label>Upload FHE PDF</label>
<input type="file" name="fhe_file" class="form-control" accept=".pdf" required>
<input type="hidden" name="student_signature" id="student_signature">
<input type="hidden" name="guardian_signature" id="guardian_signature">
<br>
<button type="button" id="startSign" class="btn btn-warning">Draw Signatures</button>
<button type="submit" id="submitBtn" class="btn btn-primary" disabled>Submit</button>
</form>
<?php endif; ?>

</div>

<!-- MODALS -->
<div class="modal fade" id="studentModal">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header"><h5>Student Signature</h5></div>
<div class="modal-body">
<canvas id="studentCanvas" width="450" height="200"></canvas>
<br><br>
<button class="btn btn-danger" id="clearStudent">Clear</button>
<button class="btn btn-success" id="saveStudent">Save</button>
</div>
</div>
</div>
</div>

<div class="modal fade" id="guardianModal">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header"><h5>Guardian Signature</h5></div>
<div class="modal-body">
<canvas id="guardianCanvas" width="450" height="200"></canvas>
<br><br>
<button class="btn btn-danger" id="clearGuardian">Clear</button>
<button class="btn btn-success" id="saveGuardian">Save</button>
</div>
</div>
</div>
</div>

<!-- REVIEW SECTION -->
<hr>
<div id="reviewSection" style="display:none">
<h4>Review / Edit FHE Information</h4>
<form method="post" action="<?php echo site_url('student/update_fhe'); ?>">
<input type="hidden" name="id" value="<?php echo $submission ? $submission->id : ''; ?>">
<div class="mb-3">
<label>Guardian Name</label>
<input type="text" name="guardian_name" class="form-control" value="<?php echo $submission->guardian_name ?? ''; ?>">
</div>
<div class="mb-3">
<label>Relationship</label>
<input type="text" name="relationship" class="form-control" value="<?php echo $submission->relationship ?? ''; ?>">
</div>
<div class="mb-3">
<label>Contribution Type</label>
<select name="type" class="form-control">
<option value="INVOLUNTARY" <?php if(isset($submission->type) && $submission->type=='INVOLUNTARY') echo 'selected'; ?>>INVOLUNTARY</option>
<option value="VOLUNTARY" <?php if(isset($submission->type) && $submission->type=='VOLUNTARY') echo 'selected'; ?>>VOLUNTARY</option>
</select>
</div>
<div class="mb-3">
<label>Amount</label>
<input type="number" name="amount" class="form-control" value="<?php echo $submission->amount ?? ''; ?>">
</div>

<hr>
<h5>Student Signature</h5>
<img id="studentPreview" src="<?php echo isset($submission->signature_path)?base_url($submission->signature_path):''; ?>" style="border:1px solid #000;height:120px">
<br><br>
<button type="button" class="btn btn-warning" onclick="retakeStudent()">Retake Student Signature</button>
<input type="hidden" name="student_signature" id="student_signature_edit">

<hr>
<h5>Guardian Signature</h5>
<img id="guardianPreview" src="<?php echo isset($submission->guardian_signature)?base_url($submission->guardian_signature):''; ?>" style="border:1px solid #000;height:120px">
<br><br>
<button type="button" class="btn btn-warning" onclick="retakeGuardian()">Retake Guardian Signature</button>
<input type="hidden" name="guardian_signature" id="guardian_signature_edit">

<br><br>
<button class="btn btn-success">Confirm and Update FHE</button>
</form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function drawCanvas(canvas){
    let ctx=canvas.getContext("2d");
    let drawing=false;
    canvas.onmousedown=e=>{drawing=true; ctx.beginPath(); ctx.moveTo(e.offsetX,e.offsetY);}
    canvas.onmousemove=e=>{if(!drawing)return; ctx.lineTo(e.offsetX,e.offsetY); ctx.stroke();}
    canvas.onmouseup=()=>drawing=false;
}

const studentCanvas=document.getElementById("studentCanvas");
const guardianCanvas=document.getElementById("guardianCanvas");
drawCanvas(studentCanvas);
drawCanvas(guardianCanvas);

const studentModal=new bootstrap.Modal(document.getElementById("studentModal"));
const guardianModal=new bootstrap.Modal(document.getElementById("guardianModal"));

document.getElementById("startSign").onclick=()=>{studentModal.show();}
document.getElementById("clearStudent").onclick=()=>{studentCanvas.getContext("2d").clearRect(0,0,450,200);}
document.getElementById("clearGuardian").onclick=()=>{guardianCanvas.getContext("2d").clearRect(0,0,450,200);}

let studentSignature, guardianSignature;

document.getElementById("saveStudent").onclick=()=>{
    let data=studentCanvas.toDataURL();
    if(data.length<500){alert("Draw signature first"); return;}
    studentSignature = data;
    studentModal.hide();
    guardianModal.show();
};

document.getElementById("saveGuardian").onclick=()=>{
    let data=guardianCanvas.toDataURL();
    if(data.length<500){alert("Guardian signature required"); return;}
    guardianSignature = data;
    guardianModal.hide();
    showReview();
    document.getElementById("submitBtn").disabled = false;
};

function showReview(){
    document.getElementById("reviewSection").style.display="block";
    if(studentSignature){
        document.getElementById("studentPreview").src=studentSignature;
        document.getElementById("student_signature_edit").value=studentSignature;
    }
    if(guardianSignature){
        document.getElementById("guardianPreview").src=guardianSignature;
        document.getElementById("guardian_signature_edit").value=guardianSignature;
    }
}

function retakeStudent(){ studentModal.show(); }
function retakeGuardian(){ guardianModal.show(); }
</script>
</body>
</html>