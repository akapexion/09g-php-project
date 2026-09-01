<?php
include("./base/header.php");

if(!isset($_SESSION['email'])){
                    echo "
                        <script>
                            location.assign('signin.php');
                        </script>
                    ";
                }

if(isset($_GET['delete_feature'])){
    $delete_query = "DELETE FROM features WHERE feature_id = $_GET[delete_feature]";
    $execute = mysqli_query($connection, $delete_query);

    echo "<script>
        location.assign('features.php');
    </script>";
}



?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-6">
            <div class="bg-secondary rounded h-100 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h6 class="mb-4">Current Features</h6>
                    <a href="./add_feature.php" class="btn btn-sm btn-primary">ADD FEATURE</a>
                </div>
                <table class="table table-bordered">
                    
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Feature Title</th>
                            <th scope="col">Feature Description</th>
                            <th scope="col">Feature Tag</th>
                            <th scope="col">Action BTN</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                            $select_query = "SELECT * FROM features";
                            $execute = mysqli_query($connection, $select_query);
                            while($display_feature = mysqli_fetch_array($execute)){
                        ?>
                        <tr>
                            <th scope="row"><?php echo $display_feature['feature_id'] ?></th>
                            <td><?php echo $display_feature['feature_title'] ?></td>
                            <td><?php echo $display_feature['feature_description'] ?></td>
                            <td><?php echo $display_feature['feature_tag'] ?></td>
                            <td>
                                <a href="./update_feature.php?id=<?php echo $display_feature['feature_id']?>" class="btn btn-sm btn-info">Edit</a>
                                <a href="?delete_feature=<?php echo $display_feature['feature_id']?>" class="btn btn-sm btn-primary">Delete</a>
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
include("./base/footer.php");
?>