<?php
include("base/header.php");
?>


<div class="container-fluid pt-4 px-4">
    <div class="row g-4">

        <div class="col-sm-12 col-xl-6">
            <div class="bg-secondary rounded h-100 p-4">
                <h6 class="mb-4">Add New Product</h6>

                <form method="POST">

                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">@</span>
                    <input type="file" class="form-control" placeholder="Product Image" aria-label="Username"
                        aria-describedby="basic-addon1" name="product_image">
                </div>

                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">@</span>
                    <input type="text" class="form-control" placeholder="Product Title" aria-label="Username"
                        aria-describedby="basic-addon1" name="product_title">
                </div>

                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">@</span>
                    <input type="text" class="form-control" placeholder="Product Price" aria-label="Username"
                        aria-describedby="basic-addon1" name="product_price">
                </div>

                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1">@</span>
                    <input type="text" class="form-control" placeholder="Product Stock Quantity" aria-label="Username"
                        aria-describedby="basic-addon1" name="product_stock_quantity">
                </div>

                <div class="input-group mb-3">
                    <span class="input-group-text">Description</span>
                    <textarea class="form-control" aria-label="With textarea" name="product_description"></textarea>
                </div>
                
                <div class="input-group mb-3">
                    <button class="btn btn-primary" name="add_product">ADD Product</button>
                </div>
                </form>
                
                
            </div>
        </div>

    </div>
</div>



<?php
include("base/footer.php");
?>