<h2>Process Payment</h2>
<?php echo $this->session->flashdata('error'); ?>
<form method="post" action="<?php echo base_url('cashier/process_payment'); ?>" onsubmit="return validatePayment();">

<label>Student</label>
<select name="user_id" id="student_id" required>
    <?php foreach($students as $s): ?>
    <option value="<?php echo $s->id; ?>"><?php echo $s->fullname; ?></option>
    <?php endforeach; ?>
</select>
<div id="subject_table"></div>
<br><br>

<label>Payment Category</label>
<select name="payment_category" id="payment_category" required>
    <option value="" disabled>Select</option>
    <option value="OTHER">FHE: Other Fees</option>
    <option value="TUITION">FHE: Tuition</option>
    <option value="COMPUTER">FHE: COM & LAB Fee</option>
    <option value="ALL_FEES">All Fees</option>
</select>

<div id="fee_checkboxes"></div>
<br><br>

<label>Amount</label>
<input type="text" id="amount_display" readonly>
<input type="hidden" name="amount" id="amount_hidden">


<br><br>

<label>Payment Method</label>
<select name="payment_method" id="payment_method">
    <option value="CASH">Cash</option>
    <option value="BANK">Bank</option>
    <option value="FHE">FHE</option>
</select>

<div id="reference_area">
    <label>Reference Number</label>
    <input type="text" name="reference_no">
</div>

<br><br>
<button type="submit">Pay</button>
</form>

<script>
function updateAmount() {
    let type = document.getElementById("payment_category").value;
    let student_id = document.getElementById("student_id").value;
    if(type === "") return;
    fetch("<?php echo base_url('cashier/compute_payment'); ?>",{
        method:"POST",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:"type="+type+"&student_id="+student_id
    })
    .then(res=>res.json())
    .then(data=>{
        document.getElementById("amount_display").value = "₱"+(data.amount ?? 0);
        document.getElementById("amount_hidden").value = data.amount ?? 0;
    });
}
function validatePayment(){
    let amount = document.getElementById("amount_hidden").value;

    if(!amount || amount == 0){
        alert("Amount is empty. Cannot process payment.");
        return false;
    }

    return true;
}
updateAmount();
document.getElementById("payment_category").addEventListener("change", function(){
    updateAmount();

    let type = this.value;
    fetch("<?php echo base_url('cashier/get_fees_by_type'); ?>",{
        method:"POST",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:"type="+type
    })
    .then(res=>res.json())
    .then(data=>{
        let html = '';
        if(data.fees){
            data.fees.forEach(f=>{
                html += `<div>
                    <input type="checkbox" name="fee_ids[]" value="${f.fee_id}" checked>
                    ${f.fee_name} - ₱${f.amount}
                </div>`;
            });
        }
        document.getElementById("fee_checkboxes").innerHTML = html;
    });
});
function updateSubjects() {
    let student_id = document.getElementById("student_id").value;
    
    fetch("<?php echo base_url('cashier/get_student_subjects'); ?>", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "student_id=" + student_id
    })
    .then(res => res.json())
    .then(data => {
        let html = '<table border="1" width="100%"><tr><th>Code</th><th>Name</th><th>Units</th><th>Subject Type</th></tr>';
        if(data.subjects){
            data.subjects.forEach(s => {
                html += `<tr>
                    <td>${s.subject_code}</td>
                    <td>${s.subject_name}</td>
                    <td>${s.units}</td>
                    <td>${s.subject_type}</td>
                </tr>`;
            });
        }
        html += '</table>';
        document.getElementById("subject_table").innerHTML = html;
    });
}

// Update subjects on page load
updateSubjects();

// Also update when student changes
document.getElementById("student_id").addEventListener("change", function(){
    updateAmount(); // existing
    updateSubjects(); // new
});
</script>