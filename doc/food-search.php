<?php include('partials-front/menu.php');?>


    <!-- fOOD sEARCH Section Starts Here -->
    <section class="food-search text-center">
        <div class="container">
            <?php
            
                //Get the Search Keyword
                    $search=$_POST['search'];
            
            ?>
            <h2>Foods on Your Search <a href="#" class="text-white">"<?php echo e($search);?>"</a></h2>

        </div>
    </section>
    <!-- fOOD sEARCH Section Ends Here -->



    <!-- fOOD MEnu Section Starts Here -->
    <section class="food-menu">
        <div class="container">
            <h2 class="text-center">Food Menu</h2>

            <?php

                    

                    //SQL Query to Get food based on search Keyword
                    $sql="SELECT * FROM tbl_food WHERE title LIKE ? OR description LIKE ? ";
                    $like='%'.$search.'%';

                    //Execute the Query
                    $res=db_query($conn,$sql,'ss',array($like,$like));

                    //count rows
                    $count=mysqli_num_rows($res);

                    if($count>0)
                    {
                        //food available
                        while($row=mysqli_fetch_assoc($res))
                        {
                            $id=$row['id'];
                            $title=$row['title'];
                            $price=$row['price'];
                            $description=$row['description'];
                            $image_name=$row['image_name'];
                            ?>
                                
                                    <div class="food-menu-img">
                                        <?php
                                             //check whether image available or not
                                             if($image_name=="")
                                             {
                                                 echo"<div class='error'>Image not available</div>";
                                             }
                                             else 
                                             {
                                                 ?>
                                                  <img src="<?php echo SITEURL?>images/food/<?php echo e($image_name);?>" alt="Chicke Hawain Pizza" class="img-responsive img-curve">
                                                 <?php
                                             }

                                        ?>
                               
                                    </div>

                                    <div class="food-menu-desc">
                                        <h4><?php echo e($title);?></h4>
                                        <p class="food-price"><?php echo e($price);?>NTD</p>
                                        <p class="food-detail">
                                            <?php echo e($description);?>
                                        </p>
                                        <br>

                                        <a href="order.html" class="btn btn-primary">Order Now</a>
                                    </div>
                       
                            <?php
                        }
                    }
                    else
                    {
                        //food not available
                        echo"<div clas='error'>Food not found</div>";
                    }


            ?>

            


            <div class="clearfix"></div>

            

        </div>

    </section>
    <!-- fOOD Menu Section Ends Here -->

 <?php include('partials-front/footer.php');?>
