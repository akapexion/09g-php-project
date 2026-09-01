<?php
include("./base/header.php");

if(!isset($_SESSION['email'])){
                    echo "
                        <script>
                            location.assign('signin.php');
                        </script>
                    ";
                }


if(isset($_POST['add_feature'])){
    $title = $_POST['feature_title'];
    $description = $_POST['feature_description'];
    $tag = $_POST['feature_tag'];

    $insert_query = "INSERT INTO features(feature_title, feature_description, feature_tag) VALUES('$title', '$description', '$tag')";
    $execute = mysqli_query($connection, $insert_query);

    echo "<script>
        location.assign('features.php');
    </script>";
}



?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4">

        <div class="col-sm-12 col-xl-6">
            <div class="bg-secondary rounded h-100 p-4">
                <h6 class="mb-4">Add New Feature</h6>

                <form method="POST">
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">@</span>
                    <input type="text" class="form-control" placeholder="Feature Title" aria-label="Username"
                        aria-describedby="basic-addon1" name="feature_title">
                </div>

                <div class="input-group mb-3">
                    <span class="input-group-text">Description</span>
                    <textarea class="form-control" aria-label="With textarea" name="feature_description"></textarea>
                </div>
                
                <div class="input-group mb-3">
                    <span class="input-group-text">$</span>
                    <input type="text" class="form-control" name="feature_tag">
                </div>

                <div class="input-group mb-3">
                    <button class="btn btn-primary" name="add_feature">ADD Feature</button>
                </div>
                </form>
                
                
            </div>
        </div>

    </div>
</div>


<?php
include("base/footer.php");
?>