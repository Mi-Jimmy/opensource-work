<?php include('partials/menu.php');?>

<div class="main-content">
	<div class="wrapper">
		<h1>Update Category</h1>

		<br><br>

		<?php

				//check whether the id is set or not
				if(isset($_GET['id']))
				{
					//echo "Getting the Data";
					$id=$_GET['id'];
					$sql="SELECT * FROM tbl_category WHERE id=?";
					$res=db_query($conn,$sql,'i',array($id));
					//count the rows to check whether the id is vaild or not
					$count=mysqli_num_rows($res);

					if($count==1)
					{
						//Get all the Data
						$row=mysqli_fetch_assoc($res);
						$title=$row['title'];
						$current_image=$row['image_name'];
						$featured=$row['featured'];
						$active=$row['active'];

					}
					else 
					{
						$_SESSION['no-category-found'] ="<div class='error'>Category not Found </div>";
						header("location:".SITEURL.'admin/manage-category.php');
					}

				}
				else 
				{
					header("location:".SITEURL.'admin/manage-category.php');
				}


		?>

		<form action="" method="POST" enctype="multipart/form-data">

			<table class='tbl-30'>
				<tr>
					<td>Title</td>
					<td><input type="text" name="title" value="<?php echo e($title);?>"></td>
				</tr>

				<tr>
					<td>Current Image</td>
					<td>
					<?php
						if($current_image!="")
						{
							?>
							<img src="<?php echo SITEURL;?>images/category/<?php echo e($current_image);?>"width="150px">
							<?php
						}
						else 
						{
							echo"<div class='error'>Image not added</div>";
						}
					?>

					</td>
				</tr>

				<tr>
					<td>New Image</td>
					<td>
						<input type="file" name="image" >
					</td>
				</tr>

				<tr>
					<td>Featured</td>
					<td>
						<input <?php if($featured=="Yes"){echo "checked";} ?> type="radio" name="featured" value="Yes">Yes
						<input <?php if($featured=="No"){echo "checked";} ?> type="radio" name="featured" value="No">No
					</td>
				</tr>

				<tr>
					<td>Active</td>
					<td>
						<input <?php if($active=="Yes"){echo "checked";}?> type="radio" name="active" value="Yes">Yes
						<input <?php if($active=="No"){echo "checked";}?> type="radio" name="active" value="No">No
					</td>
				</tr>

				<tr>
					<td>
							<input type="hidden" name="current_image" value="<?php echo e($current_image);?>" >
							<input type="hidden" name="id" value="<?php echo e($id);?>">
							<input type="submit" name="submit" value="Update Category" class="btn-secondary">
					</td>		
				</tr>
			</table>
		</form>
		<?php
			
			if(isset($_POST['submit']))
			{
				
				//Get all the values from our  form
				$id=$_POST['id'];
				$title=$_POST['title'];
				$current_image=$_POST['current_image'];
				$featured=$_POST['featured'];
				$active=$_POST['active'];
				//update new image
				//check whether the image is selected or not
				if(isset($_FILES['image']['name']))
				{
					//Got The image detail
					$image_name=$_FILES['image']['name'];

					if($image_name != "")
					{
						//image available
						//A.upload your image
						
						//Auto Rename our Image
						//Get the Extension of our Image
						$ext=strtolower(pathinfo($image_name,PATHINFO_EXTENSION));
						//only allow picture files, so a .php file can not be uploaded and run
						if(!in_array($ext,array('jpg','jpeg','png','gif')) || getimagesize($_FILES['image']['tmp_name'])===false)
						{
							$_SESSION['upload']="<div class='error'>Only jpg, jpeg, png or gif images can be uploaded</div>";
							header("location:".SITEURL.'admin/manage-category.php');
							die();
						}

						//Rename the Image 
						$image_name="Food_Category_".rand(000,999).'.'.$ext;//e.g. food_category_834.jpg


						$source_path=$_FILES['image']['tmp_name'];
						$destination_path="../images/category/".$image_name;

						//finally upload image
						$upload =move_uploaded_file($source_path,$destination_path);

						//check whether the image is uploaded or not
						//adn if the image is not uploaded then we will stop the process and redirect with error message
						if($upload==false)
						{
							$_SESSION['upload']="<div class='error'>failed to upload image</div>";
							//Redirect
							header("location:".SITEURL.'admin/manage-category.php');
							//stop the process
							die();
						}
						//B.remove the current image
						if($current_image!="")
						{
							$remove_path="../images/category/".basename($current_image);
							$remove= unlink($remove_path);

							//check whether the image is removed or not
							//if failed to remove them display message and stop the process
							if($remove==false)
							{
								$_SESSION['failed-remove']="<div class='error'>Failed to remove image</div>";
								header("location:".SITEURL.'admin/manage-category.php');
								die();
							}
						}
						

					}
					else
					{
						$image_name=$current_image;
					}

				}
				else
				{
					$image_name=$current_image;
				}
				//update to database
				$sql2=" UPDATE tbl_category SET
					title=?,
					image_name=?,
					featured=?,
					active=?
					WHERE id=?
				";
				$res2=db_query($conn,$sql2,'ssssi',array($title,$image_name,$featured,$active,$id));

				//redirect
				if($res2==true)
				{
					$_SESSION['update']="<div class='success'>Update Successfully </div>";
					header("location:".SITEURL.'admin/manage-category.php');
				}
				else
				{
					$_SESSION['update']="<div class='error'>Failed to Update Category </div>";
					header("location:".SITEURL.'admin/manage-category.php');
				}

			}

		?>
		
	</div>
</div>

<?php include('partials/footer.php');?>

