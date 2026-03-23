<?php
session_start();
if($_SESSION['user_id']){

    include "../layouts/navbar_side.php";
    include "../../dbconnect.php";

    $sql = "SELECT * FROM categories";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $categories = $stmt->fetchAll();

    $id = $_GET['id'];
    $sql = "SELECT * FROM posts WHERE id=:id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $post=$stmt->fetch();
    //var_dump($post);


    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $post_id = $_POST['post_id'];

        $title = $_POST['title'];
        $category_id = $_POST['category_id'];
        $description = $_POST['description'];
        //echo "$title <br> $category_id <br> $description";
        $user_id = $_SESSION['user_id'];

        $image_array = $_FILES['image'];
        //var_dump($image_array);
        if(isset($image_array) && $image_array['size'] > 0){
            $dir = '../images/';   //keep of folder
            $image_dir = $dir.$image_array['name']; //images/eg.jpg real save file
            $image = 'images/'.$image_array['name']; //save in database path
            $tmp_name = $image_array['tmp_name'];
            move_uploaded_file($tmp_name,$image_dir);
        }else{
            $image = $_POST['old_image'];
        }


        
        $sql = "UPDATE posts SET title=:title,image=:image,description=:description,category_id=:category_id,user_id=:user_id WHERE id=:id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id',$post_id);
        $stmt->bindParam(':title',$title);
        $stmt->bindParam(':image',$image);
        $stmt->bindParam(':description',$description);
        $stmt->bindParam(':category_id',$category_id);
        $stmt->bindParam(':user_id',$user_id);
        $stmt->execute();

        header("location: posts.php");

    }

?>

<div class = "container my-5">
    <div class = "mb-4">
        <h3 class="d-inline">Edit Post</h3>
        <a href="posts.php" class = "btn btn-danger float-end">Cancel</a>
    </div>
    <div class="card">
        <div class="card-header">Edit Post</div>
            <form action="<?php htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                <div class = "ms-3 me-3 mt-3">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="<?= $post['title'] ?>">
                    </div>
                    <!-- if($post['category_id'] == $category['id']){ echo "selected"; } -->
                    <div class = "mb-3">
                        <label for="category_id" class="form-label">Categories</label>
                        <select class="form-select" id = "category_id" name="category_id">
                            <option selected>Choose.....</option>
                            <?php 
                                foreach($categories as $category){
                            ?>
                            <option value="<?= $category['id'] ?>" <?= ($post['category_id'] == $category['id']) ? 'selected' : '' ?>> 
                                <?=  $category['name'] ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="image-tab" data-bs-toggle="tab" data-bs-target="#image-tab-pane" type="button" role="tab" aria-controls="image-tab-pane" aria-selected="true">Image</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="new_image-tab" data-bs-toggle="tab" data-bs-target="#new_image-tab-pane" type="button" role="tab" aria-controls="new_image-tab-pane" aria-selected="false">New Image</button>
                            </li>
                        </ul>
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="image-tab-pane" role="tabpanel" aria-labelledby="image-tab" tabindex="0">
                                <img src="../<?= $post['image'] ?>" alt="" class="w-50 h-50 py-5">
                                <input type="hidden" name="old_image" value="<?= $post['image'] ?>">
                            </div>
                            <div class="tab-pane fade" id="new_image-tab-pane" role="tabpanel" aria-labelledby="new_image-tab" tabindex="0">
                                <input type="file"  class="form-control my-5" id="image" name="image">
                            </div>
                        </div>
                       
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" rows="3" name="description"><?= $post['description'] ?></textarea>
                    </div>
                    <div class = "d-grid mb-4">
                        <button class="btn btn-primary" type="submit">Update</button>
                    </div>
                </div>
            </form>
    </div>
</div>

<?php
    include "../layouts/footer.php";

}else{
    header("location:../login.php");
}
?>