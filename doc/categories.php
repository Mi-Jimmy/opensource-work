
<?php include('partials-front/menu.php');?>



    <!-- CAtegories Section Starts Here -->
    <section class="categories">
        <div class="container">
            <h2 class="text-center">Explore Foods</h2>
           
            <?php
                //create SQL Query to Dis[;ay Categories from Database
                $sql="SELECT * FROM tbl_category WHERE active='Yes' ";
                //Excute the Query 
                $res =mysqli_query($conn,$sql);

                $count=mysqli_num_rows($res);

                if($count>0)
                {
                    //categories available
                    while($row=mysqli_fetch_assoc($res))
                    {
                        //Get the values like title,image_nmae
                        $id=$row['id'];
                        $title=$row['title'];
                        $image_name=$row['image_name'];
                        ?>
                        <a href="<?php echo SITEURL;?>category-foods.php?category_id=<?php echo e($id);?>">
                            <div class="box-3 float-container">
                                <?php
                                    if($image_name=="")
                                    {
                                        echo "<div class='error'>Image not available</div>";
                                    }
                                    else
                                    {
                                        ?>
                                         <img src="<?php echo SITEURL;?>images/category/<?php echo e($image_name);?>" alt="Pizza" class="img-responsive img-curve">
                                        <?php
                                    }
                                ?>
                               

                                <h3 class="float-text text-white"><?php echo e($title);?></h3>
                            </div>
                        </a>
                        <?php
                    }
                }
                else
                {
                    //Categories not  available
                    echo"<div class='error'>Categories not added</div>";
                }
            ?>

          
            

            <div class="clearfix"></div>
        </div>
    </section>
    <!-- Categories Section Ends Here -->


  <?php include('partials-front/footer.php');?>