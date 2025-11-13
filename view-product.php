<?php
session_start();
require __DIR__ ."/config/database.php";
include("./components/header1.php");
?>

<style>
    .form-check-input:checked {
        background-color: #FF8400;
        border-color: #FF8400;
        box-shadow: none;
    }

    .links .rounded:hover {
        background-color: #F25025  !important ;
        color: #fff !important;
    }

    .file-drop-area {
        position: relative;
        background-color: #fff;
        display: flex;
        align-items: center;
        width: 450px;
        max-width: 100%;
        padding: 25px;
        border: 1px dashed rgba(255, 255, 255, 0.4);
        border-radius: 3px;
        transition: 0.2s;
    }

    .choose-file-button {
        flex-shrink: 0;
        background-color: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 3px;
        padding: 8px 15px;
        margin-right: 10px;
        font-size: 12px;
        text-transform: uppercase;
    }

    .file-message {
        font-size: small;
        font-weight: 300;
        line-height: 1.4;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .file-input {
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 100%;
        cursor: pointer;
        opacity: 0;
    }

    .mt-100 {
        margin-top: 200px;
    }
    .card-container {
    display: flex;
    justify-content: center; /* Center horizontally */
    align-items: flex-start; /* Align slightly higher */
    gap: 40px; /* Maintain spacing */
    flex-wrap: wrap; /* Ensure responsiveness */
    min-height: 80vh; /* Slightly reduce height for upward shift */
    margin-top: 80px; /* Adjust this value for your preferred position */
}

.card-item {
    flex: 1;
    min-width: 250px; /* Prevents cards from becoming too small */
    max-width: 320px; /* Limit the maximum width of each card */
    cursor: pointer;
}

.card-item > div {
    border-radius: 15px;
    padding: 20px;
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
}

.card-item .sell-pets {
    background-color: #FDE3A8;
}

.card-item .sell-food {
    background-color: #FEC86C;
}

.card-item .sell-accessories {
    background-color: #C6F5E4;
}
</style>

<div class="col-md-9">
    <div class="card-container">
        <div class="card-item" onclick="window.location.href='viewpet.php';">
            <div class="sell-pets">
                <span class="fw-bold fs-2">view Pets</span>
            </div>
        </div>

        <div class="card-item" onclick="window.location.href='viewpetfood.php';">
            <div class="sell-food">
                <span class="fw-bold fs-2">view Food</span>
            </div>
        </div>

        <div class="card-item" onclick="window.location.href='viewpetacc.php';">
            <div class="sell-accessories">
                <span class="fw-bold fs-2">view Accessories</span>
            </div>
        </div>
    </div>

   
        
            </div>
</div>