<?php
include("base/header.php");

if(!isset($_SESSION['email'])){
                    echo "
                        <script>
                            location.assign('signin.php');
                        </script>
                    ";
                }

if(isset($_POST['update_category'])){
    $title = $_POST['category_name'];
    $description = $_POST['category_description'];

    $update_query = "UPDATE categories SET category_name = '$title', category_description = '$description' WHERE category_id = $_GET[id]";
    $execute = mysqli_query($connection, $update_query);

    echo "<script>
        location.assign('view_categories.php');
    </script>";
}




?>


<div class="container-fluid pt-4 px-4">
    <div class="row g-4">

        <div class="col-sm-12 col-xl-6">
            <div class="bg-secondary rounded h-100 p-4">
                <h6 class="mb-4">Modify Category</h6>


                <?php
                    $select_query = "SELECT * FROM categories WHERE category_id = $_GET[id]";
                    $execute = mysqli_query($connection, $select_query);

                    $display = mysqli_fetch_array($execute);
                ?>
                <form method="POST">
                    <div class="input-group mb-3">
                        <span class="input-group-text" id="basic-addon1">@</span>
                        <input type="text" class="form-control" placeholder="Feature Title" aria-label="Username"
                            aria-describedby="basic-addon1" name="category_name" value="<?php echo $display['category_name']?>">
                    </div>

                    <div class="input-group mb-3">
                        <span class="input-group-text">Description</span>
                        <textarea class="form-control" aria-label="With textarea" name="category_description">

                        <?php echo $display['category_description']?>
                        </textarea>
                    </div>

                    <div class="input-group mb-3">
                        <button class="btn btn-primary" name="update_category">SAVE</button>
                    </div>
                </form>


            </div>
        </div>

    </div>
</div>

<?php
include("base/footer.php");
?>