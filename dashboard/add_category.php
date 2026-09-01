<?php
include("base/header.php");

if(!isset($_SESSION['email'])){
                    echo "
                        <script>
                            location.assign('signin.php');
                        </script>
                    ";
                }


if(isset($_POST['add_category'])){
    $title = $_POST['category_title'];
    $description = $_POST['category_description'];

    $insert_query = "INSERT INTO categories(category_name, category_description) VALUES('$title', '$description')";
    $execute = mysqli_query($connection, $insert_query);

    echo "<script>
        location.assign('view_categories.php');
    </script>";
}




?>


<div class="container-fluid pt-4 px-4">
    <div class="row g-4">

        <div class="col-sm-12 col-xl-6">
            <div class="bg-secondary rounded h-100 p-4">
                <h6 class="mb-4">Add New Category</h6>

                <form method="POST">
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">@</span>
                    <input type="text" class="form-control" placeholder="Feature Title" aria-label="Username"
                        aria-describedby="basic-addon1" name="category_title">
                </div>

                <div class="input-group mb-3">
                    <span class="input-group-text">Description</span>
                    <textarea class="form-control" aria-label="With textarea" name="category_description"></textarea>
                </div>
                
                <div class="input-group mb-3">
                    <button class="btn btn-primary" name="add_category">ADD Category</button>
                </div>
                </form>
                
                
            </div>
        </div>

    </div>
</div>




<?php
include("base/footer.php");
?>