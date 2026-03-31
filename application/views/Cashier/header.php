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
<a href="<?php echo base_url('cashier/dashboard'); ?>"> Home </a>
<a href="<?php echo base_url('cashier/payments'); ?>"> Process FHE </a>
<a href="<?php echo base_url('cashier/ledger'); ?>"> Ledger </a>
<a href="<?php echo base_url('cashier/clearance'); ?>"> Sign Clearance </a>
<a href="<?php echo base_url('cashier/notification'); ?>"> Notification </a>
<a href="<?php echo base_url('cashier/settings'); ?>"> Settings </a>
<a href="<?php echo base_url('cashier/logout'); ?>"> Logout     </a>
</div>