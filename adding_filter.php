<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Breed</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background-color:rgb(216, 214, 210); /* Skin color background */
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .custom-btn {
            background-color: #FFA500; /* Light orange */
            color: #fff;              /* White text */
            border: none;
            padding: 10px 30px;
            font-size: 18px;
            border-radius: 8px;
            box-shadow: 2px 2px 8px rgba(0, 0, 0, 0.2);
        }

        .custom-btn:hover {
            background-color: #FF8C00; /* Darker orange on hover */
        }
    </style>
</head>
<body>

<button type="button" class="custom-btn" data-bs-toggle="modal" data-bs-target="#addBreedModal">
    Add New Breed
</button>


<!-- Modal -->
<div class="modal fade" id="addBreedModal" tabindex="-1" aria-labelledby="addBreedModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Breed</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="category" class="form-label">Select Category</label>
                        <select class="form-select" id="category" name="category_id" required>
                            <option value="1">Dog</option>
                            <option value="2">Cat</option>
                            <option value="3">Bird</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="breedName" class="form-label">Breed Name</label>
                        <input type="text" class="form-control" id="breedName" name="breed_name" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Add Breed</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = mysqli_connect("localhost", "root", "", "petpair",port:3306);

    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    $breedName = mysqli_real_escape_string($conn, $_POST['breed_name']);
    $categoryId = intval($_POST['category_id']);

    $sql = "INSERT INTO breeds (breed_name, category_id) VALUES ('$breedName', $categoryId)";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Breed added successfully!'); window.location.href = 'index.php';</script>";
    } else {
        echo "<script>alert('Error adding breed: " . mysqli_error($conn) . "');</script>";
    }

    mysqli_close($conn);
}
?>

</body>
</html>