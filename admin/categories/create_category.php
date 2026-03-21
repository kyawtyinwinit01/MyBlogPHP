<?php
    include "../layouts/navbar_side.php";
    include "../../dbconnect.php";

?>

<div class = "container">
    <div class = "mb-4">
        <h3 class="d-inline">Posts</h3>
        <a href="posts.php" class = "btn btn-danger float-end">Cancel</a>
    </div>
    <div class="card">
        <div class="card-header">Create Posts</div>
            <form action="<?php htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="POST" enctype="multipart/form-data">
                <div class = "ms-3 me-3 mt-3">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" >
                    </div>
                    <div class = "mb-3">
                        <label for="category_id" class="form-label">Categories</label>
                        <select class="form-select" id="category_id" name="category_id">
                            <option selected>Choose.....</option>
                            <option value="1">One</option>
                            <option value="2">Two</option>
                            <option value="3">Three</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file"  class="form-control" id="image" name="image">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" rows="3" name="description"></textarea>
                    </div>
                    <div class = "d-grid mb-4">
                        <button type="submit" class="btn btn-primary">Create</button>
                    </div>
                </div>
            </form>
    </div>
</div>

<?php
include "../layouts/footer.php";
?>