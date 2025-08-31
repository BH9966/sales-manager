<?php

include('conns.php');
if(isset($_POST['display'])){
    $input =$_POST['display'];
     
    $query ="SELECT * FROM addproduct";
   $results=mysqli_query($connect,$query);
  
    if( mysqli_num_rows($results) >0){
        
                 ?>
                 <div class="table-responsive">
                <table class="table  datanew">
                <thead>
                <tr>
                <th>Product Name</th>
                <th>Category </th>
                <th>Bar Code </th>
                <th>Quantity</th>
                <th>Buying Price</th>
                <th>Selling Price</th>
                <th>Created By</th>
                <th>Action</th>
                </tr>
                </thead>
                <tbody>
                       <?php
                          while($rowss =mysqli_fetch_assoc($results)){
                            $ProductName=$rowss['product_name'];
                            $category=$rowss['category'];
                            $barcode=$rowss['Barcode'];
                            $Qnty=$rowss['Quantity'];
                            $buyprice=$rowss['sold_price'];
                            $sellprice=$rowss['selling_price'];
                            ?>
                        <tr>
                    <td class='productimgname'> <?php echo $ProductName; ?></td>
                    <td><?php echo $category; ?> </td>
                    <td><?php echo $barcode; ?></td>
                    <td><?php echo $Qnty; ?></td>
                    <td><?php echo $buyprice; ?></td>
                    <td><?php echo $sellprice; ?></td>
                    <td>Admin</td>
                    <td>
                        <a class='me-3' href='editproduct.php?id=<?php echo $rowss['id']; ?>'>
                            <img src='assets/img/icons/edit.svg' alt='img'>
                        </a>
                        <a class='confirm-text' href='deleteproduct.php?id=<?php echo $rowss['id']; ?>' onclick="return confirm('Are you sure you want to delete this product?');">
                            <img src='assets/img/icons/delete.svg' alt='img'>
                        </a>
                    </td>
                    </tr>
                            <?php
                
                          }
                          ?>

                </tbody>
                </table>


                 <?php
    } else{
        echo "<div class='container ms   alert alert-warning mt-3' style='width: 230px;'>⚠️ No matching items found.</div>";
    }
} 
?>