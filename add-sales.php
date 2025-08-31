<!DOCTYPE html>
    <html lang="en">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="description" content="POS - Bootstrap Admin Template">
    <meta name="keywords" content="admin, estimates, bootstrap, business, corporate, creative, invoice, html5, responsive, Projects">
    <meta name="author" content="Dreamguys - Bootstrap Admin Template">
    <meta name="robots" content="noindex, nofollow">
    <title>Dreams Pos admin template</title>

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
        <style>
.search-results {
    position: absolute;
    z-index: 1000;
    width: 100%;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 4px;
    max-height: 300px;
    overflow-y: auto;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.search-result-item {
    padding: 10px 15px;
    border-bottom: 1px solid #eee;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 10px;
}

.search-result-item:hover {
    background: #f8f9fa;
}

.search-result-item img {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 4px;
}

.cart-item {
    transition: all 0.3s ease;
    margin-bottom: 10px;
}

.cart-item:hover {
    background: #f8f9fa;
}

.quantity-control {
    display: flex;
    align-items: center;
    gap: 8px;
}

.quantity-control button {
    width: 30px;
    height: 30px;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

.stock-warning {
    color: #dc3545;
    font-size: 0.8rem;
}
</style>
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

    <li class="nav-item">
    <div class="top-nav-search">
    <a href="javascript:void(0);" class="responsive-search">
    <i class="fa fa-search"></i>
    </a>
    <form action="#">
    <div class="searchinputs">
    <input type="text" placeholder="Search Here ...">
    <div class="search-addon">
    <span><img src="assets/img/icons/closes.svg" alt="img"></span>
    </div>
    </div>
    <a class="btn" id="searchdiv"><img src="assets/img/icons/search.svg" alt="img"></a>
    </form>
    </div>
    </li>


    <li class="nav-item dropdown has-arrow flag-nav">
    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="javascript:void(0);" role="button">
    <img src="assets/img/flags/us1.png" alt="" height="20">
    </a>
    <div class="dropdown-menu dropdown-menu-right">
    <a href="javascript:void(0);" class="dropdown-item">
    <img src="assets/img/flags/us.png" alt="" height="16"> English
    </a>

    </div>
    </li>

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
    <a class="dropdown-item" href="profile.html"> <i class="me-2" data-feather="user"></i> My Profile</a>
    <a class="dropdown-item" href="generalsettings.html"><i class="me-2" data-feather="settings"></i>Settings</a>
    <hr class="m-0">
    <a class="dropdown-item logout pb-0" href="signin.html"><img src="assets/img/icons/log-out.svg" class="me-2" alt="img">Logout</a>
    </div>
    </div>
    </li>
    </ul>


    <div class="dropdown mobile-user-menu">
    <a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
    <div class="dropdown-menu dropdown-menu-right">
    <a class="dropdown-item" href="profile.html">My Profile</a>
    <a class="dropdown-item" href="generalsettings.html">Settings</a>
    <a class="dropdown-item" href="signin.html">Logout</a>
    </div>
    </div>

    </div>


    <div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
    <div id="sidebar-menu" class="sidebar-menu">
    <ul>
    <li>
    <a href="index.html"><img src="assets/img/icons/dashboard.svg" alt="img"><span> Dashboard</span> </a>
    </li>
    <li class="submenu">
    <a href="javascript:void(0);"><img src="assets/img/icons/product.svg" alt="img"><span> Product</span> <span class="menu-arrow"></span></a>
    <ul>
        <li><a href="addproduct.php">Add New Product</a></li>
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
    <li><a href="purchaselist.php">Purchase List</a></li>
    <li><a href="addpurchase.php">Add Purchase</a></li>
    <li><a href="importpurchase.php">Import Purchase</a></li>
    </ul>
    </li>
    <li class="submenu">
    <a href="javascript:void(0);"><img src="assets/img/icons/expense1.svg" alt="img"><span> Expense</span> <span class="menu-arrow"></span></a>
    <ul>
    <li><a href="expenselist.php">Expense List</a></li>
    <li><a href="createexpense.php">Add Expense</a></li>
    <li><a href="expensecategory.php">Expense Category</a></li>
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
    <h4>Add Sale</h4>
    <h6>Add your new sale</h6>
    </div>
    </div>

    <div class="card">
    <div class="card-body">
    <div class="row">
    <div class="col-lg-3 col-sm-6 col-12">
    <div class="form-group">
    <label>Customer</label>
    <div class="row">
    <div class="col-lg-10 col-sm-10 col-10">
    <select class="select">
    <option>Choose</option>
    <option>Customer Name</option>
    </select>
    </div>
    <div class="col-lg-2 col-sm-2 col-2 ps-0">
    <div class="add-icon">
    <span><img src="assets/img/icons/plus1.svg" alt="img"></span>
    </div>
    </div>
    </div>
    </div>
    </div>
    <div class="col-lg-3 col-sm-6 col-12">
    <div class="form-group">
    <label>Customer</label>

    <div class="input-groupicon">
    <input type="text" placeholder="Choose Date" class="datetimepicker">
    <a class="addonset">
    <img src="assets/img/icons/calendars.svg" alt="img">
    </a>
    </div>
    </div>
    </div>
    <div class="col-lg-3 col-sm-6 col-12">
    <div class="form-group">
    <label>Supplier</label>
    <select class="select">
    <option>Choose</option>
    <option>Supplier Name</option>
    </select>
    </div>
    </div>
    <div class="col-lg-12 col-sm-6 col-12">
    <div class="form-group">
        <label>Product Name</label>
        <div class="input-groupicon position-relative">
            <input type="text" id="productSearch" class="form-control" placeholder="Type product name or code...">
            <div class="addonset">
                <img src="assets/img/icons/scanners.svg" alt="img">
            </div>
            <div id="searchResults" class="search-results" style="display: none;"></div>
        </div>
    </div>
</div>
<!-- for result -->
<div class="row">
    <div class="col-lg-12">
        <div id="cartItems" class="cart-items-container"></div>
    </div>
</div>
<div class="row mt-3">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Order Summary</h5>
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal:</span>
                    <span id="subtotal">$0.00</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Tax (10%):</span>
                    <span id="tax">$0.00</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <h5>Total Amount:</h5>
                    <h5 id="totalAmount">$0.00</h5>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End  -->
    <div class="row">
    <div class="table-responsive mb-3">
    <table class="table">
    <thead>
    <tr>
    <th>#</th>
    <th>Product Name</th>
    <th>QTY</th>
    <th>Price</th>
    <th>Discount</th>
    <th>Tax</th>
    <th>Subtotal</th>
    <th></th>
    </tr>
    </thead>
    <tbody>
    <tr>
    <td>1</td>
    <td class="productimgname">
    <a class="product-img">
    <img src="assets/img/product/product7.jpg" alt="product">
    </a>
    <a href="javascript:void(0);">Apple Earpods</a>
    </td>
    <td>1.00</td>
    <td>15000.00</td>
    <td>0.00</td>
    <td>0.00</td>
    <td>1500.00</td>
    <td>
    <a href="javascript:void(0);" class="delete-set"><img src="assets/img/icons/delete.svg" alt="svg"></a>
    </td>
    </tr>
    <tr>
    <td>2</td>
    <td class="productimgname">
    <a class="product-img">
    <img src="assets/img/product/product8.jpg" alt="product">
    </a>
    <a href="javascript:void(0);">iPhone 11</a>
    </td>
    <td>1.00</td>
    <td>1500.00</td>
    <td>0.00</td>
    <td>0.00</td>
    <td>1500.00</td>
    <td>
    <a href="javascript:void(0);" class="delete-set"><img src="assets/img/icons/delete.svg" alt="svg"></a>
    </td>
    </tr>
    <tr>
    <td>2</td>
    <td class="productimgname">
    <a class="product-img">
    <img src="assets/img/product/product1.jpg" alt="product">
    </a>
    <a href="javascript:void(0);">Macbook pro</a>
    </td>
    <td>1.00</td>
    <td>1500.00</td>
    <td>0.00</td>
    <td>0.00</td>
    <td>1500.00</td>
    <td>
    <a href="javascript:void(0);" class="delete-set"><img src="assets/img/icons/delete.svg" alt="svg"></a>
    </td>
    </tr>
    </tbody>
    </table>
    </div>
    </div>
    <div class="row">
    <div class="col-lg-3 col-sm-6 col-12">
    <div class="form-group">
    <label>Order Tax</label>
    <input type="text">
    </div>
    </div>
    <div class="col-lg-3 col-sm-6 col-12">
    <div class="form-group">
    <label>Discount</label>
    <input type="text">
    </div>
    </div>
    <div class="col-lg-3 col-sm-6 col-12">
    <div class="form-group">
    <label>Shipping</label>
    <input type="text">
    </div>
    </div>
    <div class="col-lg-3 col-sm-6 col-12">
    <div class="form-group">
    <label>Status</label>
    <select class="select">
    <option>Choose Status</option>
    <option>Completed</option>
    <option>Inprogress</option>
    </select>
    </div>
    </div>
    <div class="row">
    <div class="col-lg-6 ">
    <div class="total-order w-100 max-widthauto m-auto mb-4">
    <ul>
    <li>
    <h4>Order Tax</h4>
    <h5>$ 0.00 (0.00%)</h5>
    </li>
    <li>
    <h4>Discount	</h4>
    <h5>$ 0.00</h5>
    </li>
    </ul>
    </div>
    </div>
    <div class="col-lg-6 ">
    <div class="total-order w-100 max-widthauto m-auto mb-4">
    <ul>
    <li>
    <h4>Shipping</h4>
    <h5>$ 0.00</h5>
    </li>
    <li class="total">
    <h4>Grand Total</h4>
    <h5>$ 0.00</h5>
    </li>
    </ul>
    </div>
    </div>
    </div>
    <div class="col-lg-12">
    <a href="javascript:void(0);" class="btn btn-submit me-2">Submit</a>
    <a href="javascript:void(0);" class="btn btn-cancel">Cancel</a>
    </div>
    </div>
    </div>
    </div>
    </div>
    </div>
    </div>

    <script>
$(document).ready(function() {
    let cart = {};
    let searchTimeout;

    // Live search with debounce
    $('#productSearch').on('keyup', function() {
        clearTimeout(searchTimeout);
        let query = $(this).val();
        
        if(query.length < 2) {
            $('#searchResults').empty().hide();
            return;
        }

        searchTimeout = setTimeout(() => {
            $.ajax({
                url: 'search_products.php',
                method: 'GET',
                data: { query: query },
                success: function(response) {
                    if(response.status === 'success') {
                        let products = response.data;
                        let html = '';
                        
                        if(products.length === 0) {
                            html = '<div class="search-result-item">No products found</div>';
                        } else {
                            products.forEach(function(product) {
                                html += `
                                    <div class="search-result-item" 
                                         data-id="${product.id}" 
                                         data-name="${product.product_name}" 
                                         data-price="${product.price}"
                                         data-stock="${product.stock_quantity}">
                                        <img src="${product.image || 'assets/img/product/product1.jpg'}" alt="${product.product_name}">
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between">
                                                <strong>${product.product_name}</strong>
                                                <span class="text-primary">$${product.price}</span>
                                            </div>
                                            <small class="text-muted">${product.product_code} - ${product.category_name}</small>
                                            ${product.stock_quantity <= 5 ? 
                                                `<div class="stock-warning">Low stock: ${product.stock_quantity} remaining</div>` : 
                                                ''}
                                        </div>
                                    </div>
                                `;
                            });
                        }
                        $('#searchResults').html(html).show();
                    }
                }
            });
        }, 300);
    });

    // Close search results when clicking outside
    $(document).on('click', function(e) {
        if(!$(e.target).closest('#productSearch, #searchResults').length) {
            $('#searchResults').hide();
        }
    });

    // Add product to cart
    $('#searchResults').on('click', '.search-result-item', function() {
        let id = $(this).data('id');
        let name = $(this).data('name');
        let price = parseFloat($(this).data('price'));
        let stock = parseInt($(this).data('stock'));

        if(cart[id]) {
            if(cart[id].qty < stock) {
                cart[id].qty += 1;
            } else {
                alert('Maximum stock limit reached!');
                return;
            }
        } else {
            cart[id] = { 
                name: name, 
                price: price, 
                qty: 1,
                stock: stock
            };
        }
        updateCart();
        $('#searchResults').empty().hide();
        $('#productSearch').val('');
    });

    // Quantity controls
    $('#cartItems').on('click', '.qty-btn', function() {
        let id = $(this).data('id');
        let action = $(this).data('action');
        
        if(action === 'inc') {
            if(cart[id].qty < cart[id].stock) {
                cart[id].qty += 1;
            } else {
                alert('Maximum stock limit reached!');
                return;
            }
        } else if(action === 'dec' && cart[id].qty > 1) {
            cart[id].qty -= 1;
        }
        updateCart();
    });

    // Remove product
    $('#cartItems').on('click', '.remove-btn', function() {
        let id = $(this).data('id');
        delete cart[id];
        updateCart();
    });

    function updateCart() {
        let html = '';
        let subtotal = 0;
        
        Object.keys(cart).forEach(function(id) {
            let item = cart[id];
            let itemSubtotal = item.price * item.qty;
            subtotal += itemSubtotal;
            
            html += `
                <div class="card cart-item">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div class="mb-2 mb-md-0">
                                <h6 class="mb-1">${item.name}</h6>
                                <small class="text-muted">Unit Price: $${item.price}</small>
                                ${item.qty >= item.stock ? 
                                    `<div class="stock-warning">Maximum stock limit reached</div>` : 
                                    ''}
                            </div>
                            <div class="quantity-control mb-2 mb-md-0">
                                <button class="btn btn-sm btn-outline-secondary qty-btn" data-id="${id}" data-action="dec">-</button>
                                <span class="mx-2">${item.qty}</span>
                                <button class="btn btn-sm btn-outline-secondary qty-btn" data-id="${id}" data-action="inc">+</button>
                            </div>
                            <div class="text-end">
                                <strong class="d-block">$${itemSubtotal.toFixed(2)}</strong>
                                <button class="btn btn-sm btn-danger remove-btn mt-1" data-id="${id}">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
        
        let tax = subtotal * 0.1; // 10% tax
        let total = subtotal + tax;
        
        $('#cartItems').html(html);
        $('#subtotal').text('$' + subtotal.toFixed(2));
        $('#tax').text('$' + tax.toFixed(2));
        $('#totalAmount').text('$' + total.toFixed(2));
    }
});
</script>
    <script src="assets/js/jquery-3.6.0.min.js"></script>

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