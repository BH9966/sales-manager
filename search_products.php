<?php
include 'mycode/conns.php';

if(isset($_POST['query'])) {
    $search = mysqli_real_escape_string($connect, $_POST['query']);
    
    $sql = "SELECT * FROM addproduct
            WHERE product_name LIKE '%$search%' 
            OR description LIKE '%$search%' 
            LIMIT 8";
            
    $result = mysqli_query($connect, $sql);
    
    if($result) {
        $output = '';
        if(mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                $product_id=$row['product_id'];
                $product_name=$row['product_name'];
                $selling_price=$row['selling_price'];
                $description=$row['description'];
                $output .= '<div class="search-item" data-id="'.$product_id.'" data-name="'.htmlspecialchars($product_name).'" data-price="'.$selling_price.'">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">'.htmlspecialchars($product_name).'</h6>
                            <small class="text-muted">'.$description.'</small>
                        </div>
                        <div class="text-primary">TSHS.'.number_format($selling_price, 1).'</div>
                    </div>
                </div>';
            }
        } else {
            $output .= '<div class="p-3 text-center  btn-danger text-white"><h4>No products found</h4></div>';
        }
        echo $output;
    } else {
        echo '<div class="p-3 text-center text-danger">Error searching products</div>';
    }
} else {
    echo '<div class="p-3 text-center text-danger">Please enter a search term</div>';
}

?>