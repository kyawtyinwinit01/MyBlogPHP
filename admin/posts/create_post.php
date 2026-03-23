<?php
session_start();
if($_SESSION['user_id']){

    include "../layouts/navbar_side.php";
    include "../../dbconnect.php";

    $sql = "SELECT * FROM categories";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $categories = $stmt->fetchAll();

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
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
        }


        
        $sql = "INSERT INTO posts (title,image,description,category_id,user_id) VALUES(:title,:image,:description,:category_id,:user_id)";
        $stmt = $conn->prepare($sql);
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
        <h3 class="d-inline">Posts</h3>
        <a href="posts.php" class = "btn btn-danger float-end">Cancel</a>
    </div>
    <div class="card">
        <div class="card-header">Create Posts</div>
            <form action="<?php htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="POST" enctype="multipart/form-data">
                <div class = "ms-3 me-3 mt-3">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title">
                    </div>
                    <div class = "mb-3">
                        <label for="category_id" class="form-label">Categories</label>
                        <select class="form-select" id = "category_id" name="category_id">
                            <option selected>Choose.....</option>
                            <?php 
                                foreach($categories as $category){
                            ?>
                            <option value="<?= $category['id'] ?>"><?=  $category['name'] ?></option>
                            <?php } ?>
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
                        <button class="btn btn-primary" type="submit">Create</button>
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