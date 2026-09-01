<?php
include("base/header.php");

if(!isset($_SESSION['email'])){
                    echo "
                        <script>
                            location.assign('signin.php');
                        </script>
                    ";
                }

if(isset($_GET['delete_category'])){
    $delete_query = "DELETE FROM categories WHERE category_id = $_GET[delete_category]";
    $execute = mysqli_query($connection, $delete_query);

    echo "<script>
        location.assign('view_categories.php');
    </script>";
}


?>


<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-6">
            <div class="bg-secondary rounded h-100 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h6 class="mb-4">Current Features</h6>
                    <a href="./add_category.
                    php" class="btn btn-sm btn-primary">ADD CATEGORY</a>
                </div>
                <table class="table table-bordered">
                    
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Category Title</th>
                            <th scope="col">Category Description</th>
                            <th scope="col">Action BTN</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                            $select_query = "SELECT * FROM categories";
                            $execute = mysqli_query($connection, $select_query);
                            while($display_category = mysqli_fetch_array($execute)){
                        ?>
                        <tr>
                            <th scope="row"><?php echo $display_category['category_id'] ?></th>
                            <td><?php echo $display_category['category_name'] ?></td>
                            <td><?php echo $display_category['category_description'] ?></td>
                            <td>
                                <a href="update_category.php?id=<?php echo $display_category['category_id']?>" class="btn btn-sm btn-info">Edit</a>
                                <a href="?delete_category=<?php echo $display_category['category_id']?>" class="btn btn-sm btn-primary">Delete</a>
                            </td>
                        </tr>
                        <?php
                        }
                        ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>




<?php
include("base/footer.php");
?>