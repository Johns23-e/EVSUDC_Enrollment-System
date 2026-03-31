<style>
.navbar{
    text-align: center;
}
.navbar a {
    margin-right: 50px;
    text-decoration: none;
    color: Red;
}
</style>
<div class='navbar'>
<a href="<?php echo base_url('admin/dashboard'); ?>"> Home </a>
<a href="<?php echo base_url('admin/users'); ?>"> Users </a>
<a href="<?php echo base_url('admin/admission_view'); ?>"> Admissions </a>
<a href="<?php echo base_url('admin/enrollments_management'); ?>"> enrollments </a>
<a href="<?php echo base_url('admin/course_management'); ?>"> Courses </a>
<a href="<?php echo base_url('admin/ledger'); ?>"> Ledger </a>
<a href="<?php echo base_url('admin/instructor_assignment_view'); ?>"> Instructor Assignment </a>
<a href="<?php echo base_url('admin/notifications'); ?>"> Notifications     </a>
<a href="<?php echo base_url('admin/fhe_view'); ?>"> FHE     </a>
<a href="<?php echo base_url('admin/logout'); ?>"> Logout     </a>
</div>