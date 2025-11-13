<?php
session_start();
    @include("./components/header1.php");
?>

<style>
        /* body {
            background: url(./images/background-image.png);
        } */

        .links .rounded:hover{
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

.mt-100{
    margin-top:100px;
}


    </style>

<div class="container py-5">
        <div class="row links">
            <div class="col-md-3">
                <div class="d-flex flex-column gap-3">
                
                <a href="seller.php" style="text-decoration: none;">
    <div class="rounded text-center px-5 py-3" style="background-color: #DAD6D5; color: black;">
        <span class="fw-bold">Sell Products</span>
    </div>
</a>
    
                    <a href="view-product.php" style="text-decoration: none;">
    <div class="rounded text-center px-5 py-3" style="background-color: #DAD6D5; color: black;">
        <span class="fw-bold">View Products</span>
    </div>
</a>
<a href="order.php" style="text-decoration: none;">
    <div class="rounded text-center px-5 py-3" style="background-color: #DAD6D5; color: black;">
        <span class="fw-bold">View Orders</span>
    </div>
</a>
                 
                </div>
            </div>
            <div class="col-md-9">
                <div class="row justify-content-around">
                       <div class="col-md-4" onclick="window.location.href='seller.php';">
                        <div class="align-items-center justify-content-center  h-100   p-4 d-flex flex-column" style="background-color: #FDE3A8; border-radius: 15px;">
                            <span class="fw-bold fs-2">Sell Pets</span>
                        </div>
                    </div>
                
                    <div class="col-md-4" onclick="window.location.href='food-panel.php';">
                        <div class="align-items-center justify-content-center  h-100   p-4 d-flex flex-column" style="background-color: #FEC86C; border-radius: 15px;">
                            <span class="fw-bold fs-2">Sell Food</span>
                        </div>
                    </div>
                    <div class="col-md-4" onclick="window.location.href='accessories-panel.php';">
                        <div class="align-items-center justify-content-center  h-100   p-4 d-flex flex-column" style="background-color: #C6F5E4; border-radius: 15px;">
                            <span class="fw-bold fs-2 text-center">Sell Accessories</span>
                        </div>
                    </div>
                </div>

                <div class="row p-4 mt-5 " style="background-color: #FDE3A8; border-radius: 10px;">
                   <div class="row gy-3">
                        <div class="col-md-4">
                            <label for="" class="fw-bold"> Name</label>
                            <br>
                            <input type="text" class="form-control" name="" id="ac-name">
                        </div>
                        
                        <div class="col-md-4">
                            <label for="" class="fw-bold">Type</label>
                            <br>
                            <select name="" class="form-control" id="ac-type">
                                <option value="1">Belt</option>
                                <option value="2">Food Bowl</option>
                                <option value="3">Dogs bed</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="" class="fw-bold" >Price</label>
                            <br>
                            <input id="ac-price" type="text" class="form-control " name="" id="">
                        </div>
                        <div class="col-md-4">
                            <!-- <label for="" class="fw-bold">Price</label> -->
                            <!-- <br> -->
                            <!-- <input type="text" class="form-control " name="" id=""> -->
                             <textarea class="form-control" id="ac-desc" rows="4" placeholder="Type here about you pet"></textarea>
                        </div>
                        <div class="col-md-4">
                            <!-- <label for="" class="fw-bold">Price</label> -->
                            <!-- <br> -->
                            <!-- <input type="text" class="form-control " name="" id=""> -->
                             <!-- <textarea class="form-control" rows="4" placeholder="Type here about you pet"></textarea> -->
                             <div class="file-drop-area h-100">
                                <!-- <span class="choose-file-button" style="background-color: #2f161025;">Choose files</span>
                                <span class="file-message">or drag and drop files here</span> -->
                                <input class="file" type="file" id="ac-image">
                              </div>
                        </div>
                      
                   </div>
                   <div class="d-flex mt-4 justify-content-center">
                    <button style="background-color: #F25025; color: #fff; border-radius: 10px; border-color: #F25025;" class="px-5 py-2 seller-submit-btn" >Sell Acessories</button>

                   </div>
                </div>
            </div>
        </div>
    </div>


   
   

<?php

@include("./components/footer.php");
?>


<script>
    $(document).ready(function(){
    $(".seller-submit-btn").click(function(e){
        e.preventDefault();

        // Create FormData for handling image uploads
        let formData = new FormData();
        formData.append("name", $("#ac-name").val());
        formData.append("category_id", $("#ac-type").val());
        formData.append("price", $("#ac-price").val());
        
       
        formData.append("description", $("#ac-desc").val());
        formData.append("image", $("#ac-image")[0].files[0]);  // Handling file input

        $.ajax({
            type: "POST",
            url: "postpages/addAccessories.php",
            data: formData,
            contentType: false,  // Needed for FormData
            processData: false,  // Needed for FormData
            beforeSend: function() {
                // Optionally show a loading indicator
            },
            success: function(response) {
                if (response.status == "success") {
                    alert("Accessories Added Successfully");
                } else {
                    alert(response.message);
                }
            },
            error: function(error) {
                alert("Something went wrong");
            }
        });
    });
});

    </script>