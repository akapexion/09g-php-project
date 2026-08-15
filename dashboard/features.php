<?php
include("./base/header.php");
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
                        <tr>
                            <th scope="row">1</th>
                            <td>John</td>
                            <td>Doe</td>
                            <td>jhon@email.com</td>
                            <td>
                                <a href="" class="btn btn-sm btn-info">Edit</a>
                                <a href="" class="btn btn-sm btn-primary">Delete</a>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>



<?php
include("./base/footer.php");
?>