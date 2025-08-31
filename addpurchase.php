<?php include 'mycode/conns.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
<meta name="description" content="POS - Bootstrap Admin Template">
<meta name="keywords" content="admin, estimates, bootstrap, business, corporate, creative, invoice, html5, responsive, Projects">
<meta name="author" content="Dreamguys - Bootstrap Admin Template">
<meta name="robots" content="noindex, nofollow">
<title>Sales Manager - POS System</title>

<link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.jpg">
<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/bootstrap-datetimepicker.min.css">
<link rel="stylesheet" href="assets/css/animate.css">
<link rel="stylesheet" href="assets/plugins/select2/css/select2.min.css">
<link rel="stylesheet" href="assets/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
<link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
<style>
    .page-link {
        background-color: lightgreen;
    }
    
    .search-container {
        position: relative;
        margin-bottom: 20px;
    }
    
    #searchResults {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        z-index: 1000;
        background: white;
        border: 1px solid #ddd;
        border-radius: 4px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        max-height: 300px;
        overflow-y: auto;
        display: none;
        margin-top: 5px;
    }

    .search-history {
        padding: 10px 15px;
        border-bottom: 1px solid #eee;
        background: #f8f9fa;
    }

    .search-history-title {
        font-size: 0.875rem;
        color: #6c757d;
        margin-bottom: 5px;
    }

    .history-items {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .history-item {
        background: #e9ecef;
        padding: 2px 10px;
        border-radius: 12px;
        font-size: 0.875rem;
        cursor: pointer;
    }

    .history-item:hover {
        background: #dee2e6;
    }
    
    .search-item {
        padding: 10px 15px;
        border-bottom: 1px solid #eee;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    
    .search-item:hover {
        background-color: #f8f9fa;
    }
    
    .cart-container {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        margin-top: 20px;
    }
    
    .cart-item {
        padding: 15px;
        border-bottom: 1px solid #eee;
        transition: background-color 0.2s;
    }
    
    .cart-item:hover {
        background-color: #f8f9fa;
    }
    
    .quantity-controls {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .quantity-controls button {
        width: 30px;
        height: 30px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 4px;
    }
    
    .total-amount {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        margin-top: 20px;
    }
    
    .total-amount h3 {
        margin: 0;
        color: #0d6efd;
    }
</style>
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

<a id="mobile_btn" class="mobile_btn" href="#sidebar">
<span class="bar-icon">
<span></span>
<span></span>
<span></span>
</span>
</a>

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
<li><a href="productlist.php">Product List</a></li>
<li><a href="addproduct.php">Add New Product</a></li>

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
<li><a href="addpurchase.php" class="active">Purchase Items</a></li>
<li><a href="purchaselist.php">Purchase List</a></li>

</ul>
</li>
<li class="submenu">
<a href="javascript:void(0);"><img src="assets/img/icons/expense1.svg" alt="img"><span> Expense</span> <span class="menu-arrow"></span></a>
<ul>
<li><a href="createexpense.php">Add New Expense</a></li>
<li><a href="expenselist.php">Expense List</a></li>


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

</ul>
</li>

</ul>
</div>
</div>
</div>

<!-- Main Content Area -->
<div class="page-wrapper">
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="mb-4">Purchase Items</h4>
                            
                            <!-- Search Box -->
                            <div class="search-container mb-3">
                                <input type="text" id="searchInput" class="form-control" placeholder="Search for products...">
                                <div id="searchResults"></div>
                            </div>
                            
                            <div class="cart-container" id="cartItems">
                                <!-- Cart items will be dynamically added here -->
                            </div>
                            
                            <!-- Total Amount -->
                            <div class="total-amount">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h3>Total Amount:</h3>
                                    <h3 id="totalAmount">TSHS 0.00</h3>
                                </div>
                                <button id="saleButton" class="btn btn-primary btn-lg w-50 mx-5 mt-5 text-center">SALE</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/jquery-3.6.0.min.js"></script>

<!-- Live Search and Cart Management Script -->
<script>
$(document).ready(function() {
    let cart = [];
    
    // Live Search
    $('#searchInput').keyup(function() {
        let query = $(this).val();
        if(query.length > 0) {
            $.ajax({
                url: 'search_products.php',
                method: 'POST',
                data: { query: query },
                success: function(data) {
                    $('#searchResults').html(data).show();
                }
            });
        } else {
            $('#searchResults').hide();
        }
    });
    
    // Add to Cart
    $(document).on('click', '.search-item', function() {
        let productId = $(this).data('id');
        let productName = $(this).data('name');
        let price = $(this).data('price');
        
        // Check if product already exists in cart
        let existingItem = cart.find(item => item.id === productId);
        if(existingItem) {
            existingItem.quantity++;
        } else {
            cart.push({
                id: productId,
                name: productName,
                price: price,
                quantity: 1
            });
        }
        
        updateCartDisplay();
        $('#searchResults').hide();
        $('#searchInput').val('');
    });
    
    // Update Quantity
    $(document).on('click', '.quantity-decrease', function() {
        let productId = $(this).data('id');
        let item = cart.find(item => item.id === productId);
        if(item && item.quantity > 1) {
            item.quantity--;
            updateCartDisplay();
        }
    });
    
    $(document).on('click', '.quantity-increase', function() {
        let productId = $(this).data('id');
        let item = cart.find(item => item.id === productId);
        if(item) {
            item.quantity++;
            updateCartDisplay();
        }
    });
    
    // Remove from Cart
    $(document).on('click', '.remove-item', function() {
        let productId = $(this).data('id');
        cart = cart.filter(item => item.id !== productId);
        updateCartDisplay();
    });
    
    // Update Cart Display
    // Process Sale
    $('#saleButton').click(function() {
        if (cart.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Cart Empty',
                text: 'Please add items to the cart before making a sale.',
                confirmButtonColor: '#3085d6'
            });
            return;
        }

        // Prepare sales data
        let salesData = cart.map(item => ({
            product_id: item.id,
            quantity: item.quantity,
            price: parseFloat(item.price)
        }));

        // Show loading state
        $(this).prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...');

        $.ajax({
            url: 'process_sale.php',
            method: 'POST',
            dataType: 'json',
            data: {
                sales: JSON.stringify(salesData)
            },
            success: function(result) {
                console.log('Server response:', result);
                if (result.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Sale has been processed successfully!',
                        showConfirmButton: false,
                        timer: 2000
                    });
                    // Clear cart
                    cart = [];
                    updateCartDisplay();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: result.message || 'Failed to process sale',
                        confirmButtonColor: '#3085d6'
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
                console.error('Response Text:', xhr.responseText);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to process sale. Please check the console for details.',
                    confirmButtonColor: '#3085d6'
                });
            },
            complete: function() {
                // Reset button state
                $('#saleButton').prop('disabled', false).html('SALE');
            }
        });
    });

    function updateCartDisplay() {
        let cartHtml = '';
        let total = 0;
        
        cart.forEach(item => {
            let subtotal = item.price * item.quantity;
            total += subtotal;
            
            cartHtml += `
                <div class="cart-item">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <h6 class="mb-0">${item.name}</h6>
                        </div>
                        <div class="col-md-2">
                            <span class="text-muted"><h6 class="btn btn-secondary">TSHS ${item.price.toFixed(1)}</h6></span>
                        </div>
                        <div class="col-md-4">
                            <div class="quantity-controls">
                                <button class="btn btn-sm btn-outline-secondary quantity-decrease" data-id="${item.id}">-</button>
                                <span>${item.quantity}</span>
                                <button class="btn btn-sm btn-outline-secondary quantity-increase" data-id="${item.id}">+</button>
                            </div>
                        </div>
                        <div class="col-md-1">
                            <span class="text-primary">TSHS ${subtotal.toFixed(1)}</span>
                        </div>
                        <div class="col-md-1 text-end">
                            <button class="btn btn-sm btn-danger remove-item"  data-id="${item.id}" onclick="return confirm('Are you sure you want to delete this product?');">
                                <i class="fas fa-trash" ></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;
        });
        
        $('#cartItems').html(cartHtml);
        $('#totalAmount').text('TSHS ' + total.toFixed(2));
    }
});
</script>

<script src="assets/js/feather.min.js"></script>

<script src="assets/js/jquery.slimscroll.min.js"></script>

<script src="assets/js/jquery.dataTables.min.js"></script>
<script src="assets/js/dataTables.bootstrap4.min.js"></script>

<script src="assets/js/bootstrap.bundle.min.js"></script>

<script src="assets/plugins/select2/js/select2.min.js"></script>

<script src="assets/js/moment.min.js"></script>
<script src="assets/js/bootstrap-datetimepicker.min.js"></script>

<script src="assets/plugins/sweetalert/sweetalert2.all.min.js"></script>
<script src="assets/plugins/sweetalert/sweetalerts.min.js"></script>

<script src="assets/js/script.js"></script>
</body>
</html>