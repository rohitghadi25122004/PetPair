<?php
session_start();
require __DIR__ ."/config/database.php";
include("./components/header.php")

?>


<style>
        .form-check-input:checked {
            background-color: #FF8400;
            border-color: #FF8400;
            box-shadow: none;
        }
    </style>    
    
           



<?php
    @include("./components/footer.php")
?>