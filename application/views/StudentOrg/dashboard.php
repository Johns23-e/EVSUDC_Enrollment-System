This is dashboard. <br>
Welcome 
<?php echo $this->session->userdata('username')?>!
<?php 
    if($this->session->flashdata('hasLogin')){
        echo "
            <script>
            alert('Time to update your profile!');
            window.location.href='settings';
            </script>";
    }
?>