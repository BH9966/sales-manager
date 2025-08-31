<?php
 include('mycode/conns.php');

 if(isset($_POST['add_prdt'])){
    $name=$_POST['pname'];
    $category =$_POST['category'];
    $code =$_POST['barcode'];
    $Qnty =$_POST['Qty'];
    $sold =$_POST['sold'];
    $sell =$_POST['sell'];
    $descpt=$_POST['descrpt'];
    
    // First check if category exists
    $check_category = "SELECT id FROM category WHERE id = '$category'";
    $category_result = mysqli_query($connect, $check_category);
    
    if(mysqli_num_rows($category_result) > 0) {
        $query="INSERT INTO addproduct (product_name,category,Quantity,Barcode,Sold_price,Selling_price,description) VALUES('$name','$category','$Qnty','$code','$sold','$sell','$descpt')";
        $insert=mysqli_query($connect,$query);
        if($insert){
            $message="<script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: 'Product added successfully.',
                confirmButtonColor: '#3085d6'
            });
            </script>";
        } else{
            $message="<script>
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Error in adding a product. Please try again.',
                confirmButtonColor: '#3085d6'
            });
            </script>";
        }
    } else {
        $message="<script>
        Swal.fire({
            icon: 'error',
            title: 'Invalid Category!',
            text: 'Please select a valid category from the list.',
            confirmButtonColor: '#3085d6'
        });
        </script>";
    }
 }

?>

<!DOCTYPE html>
    <html lang="en">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="description" content="POS - Bootstrap Admin Template">
    <meta name="keywords" content="admin, estimates, bootstrap, business, corporate, creative, invoice, html5, responsive, Projects">
    <meta name="author" content="Dreamguys - Bootstrap Admin Template">
    <meta name="robots" content="noindex, nofollow">
    <title>Sales Manager</title>

    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.jpg">

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <link rel="stylesheet" href="assets/css/animate.css">

    <link rel="stylesheet" href="assets/plugins/select2/css/select2.min.css">

    <link rel="stylesheet" href="assets/css/dataTables.bootstrap4.min.css">

    <link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">

    <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body>
    <div id="global-loader">
    <div class="whirly-loader"> </div>
    </div>

    <div class="main-wrapper">

    <div class="header">

    <div class="header-left active">
    <a href="index.html" class="logo">
    <img src="assets/img/logo.png" alt="">
    </a>
    <a href="index.html" class="logo-small">
    <img src="assets/img/logo-small.png" alt="">
    </a>
    <a id="toggle_btn" href="javascript:void(0);">
    </a>
    </div>
    <ul class="nav user-menu">


    <li class="nav-item dropdown has-arrow main-drop">
    <a href="javascript:void(0);" class="dropdown-toggle nav-link userset" data-bs-toggle="dropdown">
    <span class="user-img"><img src="assets/img/profiles/avator1.jpg" alt="">
    <span class="status online"></span></span>
    </a>
    <div class="dropdown-menu menu-drop-user">
    <div class="profilename">
    <div class="profileset">
    <span class="user-img"><img src="assets/img/profiles/avator1.jpg" alt="">
    <span class="status online"></span></span>
    <div class="profilesets">
    <h6>John Doe</h6>
    <h5>Admin</h5>
    </div>
    </div>
    <hr class="m-0">
    <a class="dropdown-item" href="profile.php"> <i class="me-2" data-feather="user"></i> My Profile</a>
    <hr class="m-0">
    <a class="dropdown-item logout pb-0" href="signin.php"><img src="assets/img/icons/log-out.svg" class="me-2" alt="img">Logout</a>
    </div>
    </div>
    </li>
    </ul>

    </div>


    <div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
    <div id="sidebar-menu" class="sidebar-menu">
    <ul>
    <li>
    <a href="index1.php"><img src="assets/img/icons/dashboard.svg" alt="img"><span> Dashboard</span> </a>
    </li>
    <li class="submenu">
    <a href="javascript:void(0);"><img src="assets/img/icons/product.svg" alt="img"><span> Product</span> <span class="menu-arrow"></span></a>
    <ul>
        <li><a href="addproduct.php" class="active">Add New Product</a></li>
        <li><a href="productlist.php">Product List</a></li>
    </ul>
    </li>
    <li class="submenu">
        <a href="javascript:void(0);"><img src="assets/img/icons/product.svg" alt="img"><span>Categories</span> <span class="menu-arrow"></span></a>
        <ul>
            
            <li><a href="addcategory.php">Add Category</a></li>
            <li><a href="categorylist.php">Category List</a></li>
        
        </ul>
        </li>

    <li class="submenu">
    <a href="javascript:void(0);"><img src="assets/img/icons/sales1.svg" alt="img"><span> Sales</span> <span class="menu-arrow"></span></a>
    <ul>
    <li><a href="saleslist.php">Sales List</a></li>

    </ul>
    </li>
    <li class="submenu">
    <a href="javascript:void(0);"><img src="assets/img/icons/purchase1.svg" alt="img"><span> Purchase</span> <span class="menu-arrow"></span></a>
    <ul>
    <li><a href="addpurchase.php">Add New Purchase</a></li>
    <li><a href="purchaselist.php">Purchase List</a></li>
   
  
    </ul>
    </li>
    <li class="submenu">
    <a href="javascript:void(0);"><img src="assets/img/icons/expense1.svg" alt="img"><span> Expense</span> <span class="menu-arrow"></span></a>
    <ul>
    <li><a href="expenselist.php">Expense List</a></li>
    <li><a href="createexpense.php">Add New Expense</a></li>

    </ul>
    </li>
    
    <li class="submenu">
    <a href="javascript:void(0);"><img src="assets/img/icons/time.svg" alt="img"><span> Report</span> <span class="menu-arrow"></span></a>
    <ul>
    <li><a href="purchaseorderreport.php">Purchase order report</a></li>
    <li><a href="inventoryreport.php">Inventory Report</a></li>
    <li><a href="salesreport.php">Sales Report</a></li>
    <li><a href="invoicereport.php">Invoice Report</a></li>
    <li><a href="purchasereport.php">Purchase Report</a></li>
    <li><a href="supplierreport.php">Supplier Report</a></li>
    <li><a href="customerreport.php">Customer Report</a></li>
    </ul>
    </li>
    <li class="submenu">
    <a href="javascript:void(0);"><img src="assets/img/icons/users1.svg" alt="img"><span> Users</span> <span class="menu-arrow"></span></a>
    <ul>
    <li><a href="newuser.php">New User </a></li>
    <li><a href="userlists.php">Users List</a></li>
    </ul>
    </li>

    </ul>
    </div>
    </div>
    </div>

    <div class="page-wrapper">
    <div class="content">
    <div class="page-header">
    <div class="page-title">
    <h4>Product Add</h4>
    <h6>Create new product</h6>
    </div>
    </div>


   <!-----form _starting for submitting------->

   <form method="post">
    <script>
    $(document).ready(function() {
    $('form').on('submit', function(e) {
        var pname = $('input[name="pname"]').val();
        var category = $('select[name="category"]').val();
        var qty = $('input[name="Qty"]').val();
        var barcode = $('input[name="barcode"]').val();
        var sold = $('input[name="sold"]').val();
        var sell = $('input[name="sell"]').val();

        if (!pname || !qty || !barcode || !sold || !sell) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Empty Fields',
                text: 'Please fill in all required fields before adding a product.',
                confirmButtonColor: '#3085d6'
            });
            return false;
        }

        if (!category) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Invalid Category',
                text: 'Please select a valid category for the product.',
                confirmButtonColor: '#3085d6'
            });
            return false;
        }
    });
}); 
    </script>

    <div class="card">
    <div class="card-body">
    <div class="row">
    <div class="col-lg-3 col-sm-6 col-12">
    <div class="form-group">
    <label>Product Name</label>
    <input type="text" name="pname" >
    </div>
    </div>
    <div class="col-lg-3 col-sm-6 col-12">
    <div class="form-group">
    <label>Category</label>
    <select class="select" name="category" >
    <option value="">Choose Category</option>
    <?php
   include('mycode/fetch.category.php');

   if($fetch_all>0){
    while($row=mysqli_fetch_assoc($all_category)){
        echo '<option value="'.$row['id'].'">'.$row['categoryname'].'</option>';
    }
   } else{
     echo '<option value="">No categories found</option>';
   }

     ?>
    </select>
    </div>
    </div>


    <div class="col-lg-3 col col-12 w-50">
    <div class="mb-3 ">
    <label for="exampleInputPassword1" class="form-label">Quantity</label>
    <input type="number" class="form-control w-25" id="exampleInputPassword1" name="Qty" >
    </div>
    </div>
    


    <div class="col-lg-3 col-sm-6 col-12">
    <!-- <div class="form-group">
    <label>BarCode</label>
    <input type="number" name="barcode" required>
    </div> -->
    <div class="mb-3 ">
    <label for="exampleInputPassword1" class="form-label">BarCode</label>
    <input type="number" class="form-control" id="exampleInputPassword1" name="barcode" >
    </div>

    </div>
    <div class="col-lg-3 col-sm-6 col-12">
    <!-- <div class="form-group">
    <label>Sold Price</label>
    <input type="number" name="sold" required>
    </div> -->
    <div class="mb-3 ">
    <label for="exampleInputPassword1" class="form-label">Buying price</label>
    <input type="number" class="form-control" id="exampleInputPassword1" name="sold" >
    </div>

    </div>
    <div class="col-lg-3 col-sm-6 col-12">
    <!-- <div class="form-group">
    <label>Selling Price</label>
    <input type="number" name="sell" required>
    </div> -->
    <div class="mb-3 ">
    <label for="exampleInputPassword1" class="form-label">Selling price</label>
    <input type="number" class="form-control" id="exampleInputPassword1" name="sell" >
    </div>
    
    </div>
    <div class="col-lg-12">
    <div class="form-group">
    <label>Description</label>
    <textarea class="form-control" name="descrpt"></textarea>
    </div>
    </div>

    <div class="col-lg-12">
    <button type="submit" name="add_prdt" id="saleButton" class="btn btn-primary w-50 mt-1 mx-0 h-100">Add New product</button>
    <a href="productlist.php" class="btn btn-cancel justify-content-center mx-3 w-25 h-100">Cancel</a>
    </div>
    
    </form>
    <!----End form for submit----->
    <?php echo $message; ?>
    </div>
    </div>
    </div>

    </div>
    </div>
    </div>
    <script src="assets/js/jquery-3.6.0.min.js"></script>

    <script src="assets/js/feather.min.js"></script>

    <script src="assets/js/jquery.slimscroll.min.js"></script>

    <script src="assets/js/jquery.dataTables.min.js"></script>
    <script src="assets/js/dataTables.bootstrap4.min.js"></script>

    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <script src="assets/plugins/select2/js/select2.min.js"></script>

    <script src="assets/plugins/sweetalert/sweetalert2.all.min.js"></script>
    <script src="assets/plugins/sweetalert/sweetalerts.min.js"></script>

    <script src="assets/js/script.js"></script>
    </body>
    </html>