<?php include('partials/menu.php');?>

<div class="main-cotent">
	<div class=wrapper>
		<h1>Update Order</h1>
		<br><br>

		<?php
			//check whether id is  set or  not 
			if(isset($_GET['id']))
			{
				$id=$_GET['id'];

				//Get all other detail based on this id
				//SQL Query
				$sql="SELECT * FROM tbl_order WHERE id=?";
				$res=db_query($conn,$sql,'i',array($id));
				//count the rows=
				$count=mysqli_num_rows($res);

				if($count==1)
				{
					//Detail avaiable
					$row=mysqli_fetch_assoc($res);
					$food=$row['food'];
					$price=$row['price'];
					$qty=$row['qty'];
					$status=$row['status'];
					$customer_name=$row['customer_name'];
					$customer_contact=$row['customer_contact'];
					$customer_email=$row['customer_email'];
					$customer_address=$row['customer_address'];
				}
				else
				{
					//Detail not available
					//Redirect to Managge Order
					header("location:".SITEURL.'admin/manage-order.php');
				}


			}
			else
			{
				header("location:".SITEURL.'admin/manage-order.php');
			}

		?>
		<form action="" method="POST">
			<table class="tbl-30">
				<tr>
					<td>Food Name</td>
					<td><b><?php echo e($food);?></b></td>
				</tr>

				<tr>
					<td>Price</td>
					<td><b><?php echo e($price);?>NTD</b></td>
				</tr>


				<tr>
					<td>Qty</td>
					<td>
						<input type="number" name="qty" value="<?php echo e($qty);?>">
					</td>
				</tr>

				<tr>
					<td>Status</td>
					<td>
						<select name="status">
							<option <?php if($status=="Ordered"){echo "selected";}?>value="Ordered">Ordered</option>
							<option <?php if($status=="On Delivery"){echo "selected";}?>value="On Delivery">On Delivery</option>
							<option <?php if($status=="Delivered"){echo "selected";}?>value="Delivered">Delivered</option>
							<option <?php if($status=="Cancelled"){echo "selected";}?>value="Cancelled">Canceled</option>
						</select>
					</td>
				</tr>

				<tr>
					
					<td>Customer Name</td>
					<td>
						<input type="text" name="customer_name" value="<?php echo e($customer_name);?>">
					</td>
				</tr>

				<tr>
					
					<td>Customer Contact</td>
					<td>
						<input type="text" name="customer_contact" value="<?php echo e($customer_contact);?>">
					</td>
				</tr>

				<tr>
					
					<td>Customer Email</td>
					<td>
						<input type="text" name="customer_email" value="<?php echo e($customer_email);?>">
					</td>
				</tr>

				<tr>
					
					<td>Customer Address</td>
					<td>
						<textarea name="customer_address" cols="30" rows="5" ><?php echo e($customer_address);?></textarea>
					</td>
				</tr>

				<tr>
				
					
					<td clospan="2">
						<input type="hidden" name="id" value="<?php echo e($id);?>">
						<input type="hidden" name="price" value="<?php echo e($price);?>">
						<input type="submit" name="submit" value="Update Order" class="btn-secondary">
					</td>
				</tr>
			</table>
		</form>

		<?php
			//check whether Update Button is clicked or not
			if(isset($_POST['submit']))
			{
				//echo "clicked";
				$id=$_POST['id'];
				$price=$_POST['price'];
				$qty=$_POST['qty'];
				$total=$price * $qty;
				$status=$_POST['status'];
				$customer_name=$_POST['customer_name'];
				$customer_email=$_POST['customer_email'];
				$customer_address=$_POST['customer_address'];
				$customer_contact=$_POST['customer_contact'];

				$sql2="UPDATE tbl_order SET
						qty=?,
						total=?,
						status=?,
						customer_name=?,
						customer_contact=?,
						customer_address=?,
						customer_email=?
						WHERE id=?
				";

				$res2=db_query($conn,$sql2,'idsssssi',array($qty,$total,$status,$customer_name,$customer_contact,$customer_address,$customer_email,$id));
				

				if($res2==true)
				{
					$_SESSION['update']="<div class='success'>Order Updated  Successfully</div>";
					header("location:".SITEURL.'admin/manage-order.php');
				}
				else
				{
					$_SESSION['update']="<div class='error'>Failed to Order Updated ";
					header("location:".SITEURL.'admin/manage-order.php');
				}
			}
			
			


		?>
	</div>
</div>


<?php include('partials/footer.php');?>
