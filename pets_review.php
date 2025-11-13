<?php
session_start();
    @include("./components/header2.php");
    include "config/database.php";
    if(isset($_POST['reject'])){
        $id=$_POST['id'];
        mysqli_query($conn,"update pets set img_status=3 where id=$id;");
    }
    if(isset($_POST['accept'])){
        $id=$_POST['id'];
        mysqli_query($conn,"update pets set img_status=2 where id=$id;");
    }
?>
<?php
                    $qry=mysqli_query($conn,"SELECT * FROM `pets` where img_status=1;");
$stat=0;
if(isset($_GET['all'])){
    $qry=mysqli_query($conn,"SELECT * FROM `pets` where img_status=1;");
}
        elseif(isset($_GET['rejected'])){
            $qry=mysqli_query($conn,"SELECT * FROM `pets` where img_status=3;");
            $stat=1;
        }
        elseif(isset($_GET['accepted'])){
        $stat=1;
        $qry=mysqli_query($conn,"SELECT * FROM `pets` where img_status=2;");
    }?>
<head>

</head>
<body>
    <div class="container rounded p-3">
        <div class="container p-3 rounded  mt-3">
            <p class="text-center w-100 h1 pb-3 text-warning">
            Review pets
            </p>
            <div class="text-end w-100 h3 pb-3 text-primary">
            <form action="" method="get">
            <button class="btn btn-warning px-3" name="all" type="submit">Show New</button>
            <button class="btn btn-danger px-3" name="rejected" type="submit">Show Rejected</button>
            <button class="btn btn-success px-3" name="accepted" type="submit">Show Accepted</button>
            </form>
            </div>

        <div class="row">
                <?php 
                    while($row=mysqli_fetch_assoc($qry)){
                ?>
        <div class="col-md-4">
                <div class="card m-1 shadow rounded rounded-5">
                    <img src="<?php echo $row['image'];?>" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $row['name']," ",$row['breed'];;?></h5>
                        <p class="card-text"><?php echo $row['description'];?></p>
                        <form action="" method="post">
                        <input type="hidden" name="id" value="<?php echo $row['id'];?>">
                        <?php if($stat==0){?><button type="submit" name="reject" class="btn btn-danger px-2">Reject</button>
                            <button type="submit" name="accept" class="btn btn-success ms-1 px-2">Accept</button><?php } ?>
                        </form>
                    </div>
                </div>
            </div>
            <?php }?>
        </div>
        </div>
        </div>
</body>