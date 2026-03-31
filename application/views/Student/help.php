<style>
    .choice {
        display: none;
    }
</style>

Need Help?
<div id="enrollment" style="cursor: pointer">Enrollment Process</div>
<a id="firstEnroll" class="choice" href='<?php echo base_url("student/courses");?>'>How to add subjects?</div>
<a id="firstEnroll" class="choice" href='<?php echo base_url("student/courses");?>'>How to add subjects?</div>
<a id="firstEnroll" class="choice" href='<?php echo base_url("student/courses");?>'>How to add subjects?</div>

<script>
    const enrollment = document.getElementById('enrollment');
    const choices = document.querySelectorAll('.choice');

    enrollment.onclick = function() {
        choices.forEach(choice => {
            choice.style.display = (choice.style.display === 'block') ? 'none' : 'block';
        });
    }
</script>