<?php
    include("../Assets/Connection/Connection.php");
session_start();
include("../Assets/Template/Guest/header.php");
if(!isset($_SESSION['uid'])) {
  header("Location:../Guest/Login.php");
  exit();
}
$user_id=$_SESSION['uid'];
?>
<body>

<div class="container py-5">
    <!-- Header Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h1 class="display-5 fw-bold text-primary mb-2">Your Orders</h1>
                    <p class="text-muted fs-5">Track and manage your recent purchases</p>
                </div>
                <div class="text-end">
                    <a href="search.php" class="btn btn-outline-primary btn-lg">
                        <i class="bi bi-arrow-left me-2"></i>Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders Section -->
    <div class="row">
        <div class="col-12">
            <?php
                $selquery="select * from tbl_orderdetails o inner join tbl_products p on p.product_id = o.product_id where user_id=$user_id";
                $data=$conn->query($selquery);
                if($data->num_rows>0){

                
                while($row=$data->fetch_assoc()){
                    ?>
              
            <div class="card shadow-sm mb-4 border-0 order-card">
                <div class="card-body p-4" id="cart-item-<?php echo $row['orderdetails_id'] ?>">
                    <div class="row align-items-center">
                        <!-- Product Image -->
                        <div class="col-md-3 col-lg-2 mb-3 mb-md-0">
                            <div class="product-image-container">
                                <img src="../Assets/Files/Seller/<?php echo $row['product_image'] ?>"
                                     alt="<?php echo $row['product_name']?>"
                                     class="img-fluid rounded-3 shadow-sm product-image">
                            </div>
                        </div>

                        <!-- Product Details -->
                        <div class="col-md-6 col-lg-7 mb-3 mb-md-0">
                            <h4 class="card-title fw-bold mb-2"><?php echo $row['product_name']?></h4>
                            

                            <!-- Order Info Pills -->
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="badge bg-light text-dark fs-6 px-3 py-2">
                                    <i class="bi bi-calendar-event me-1"></i>
                                    Ordered: <?php echo $row['order_date']?>
                                </span>
                                <span class="badge 
                                <?= $row['payment_status'] == 'completed' ? 'bg-success' : 
                                    ($row['payment_status'] == 'pending' ? 'bg-warning' : 'bg-danger') ?> 
                                        fs-6 px-3 py-2">
                                             <i class="bi bi-credit-card me-1"></i>
                                    <?= $row['payment_status'] ?>
                                </span>

                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="col-md-3 col-lg-3 text-end">
                            <div class="d-grid gap-2">
                                <button class="btn btn-outline-primary btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#orderDetails<?php echo $row['orderdetails_id'] ?>">
                                    <i class="bi bi-eye me-1"></i>View Details
                                </button>
                               
                            </div>
                        </div>
                    </div>

                    <!-- Order Status Progress (Optional) -->
                     <?php
                     if($row['delivery_status']=='cancelled'){
                        ?>
                     <div class="row mt-4">
                        <div class="col-12">
                            <div class="order-progress">
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-danger"
                                         role="progressbar"
                                        style="width: 100%">
                                    </div>
                                </div>
                                <div class="d-flex justify-content-center mt-2">
                                    <small class="text-muted">Item Cancelled</small>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                        <?php
                     }
                     else{
                        ?>
                            <div class="row mt-4">
                        <div class="col-12">
                            <div class="order-progress">
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-success"
                                         role="progressbar"
                                        style="width: <?= $row['payment_status'] == 'completed' ? 100 : ($row['payment_status'] == 'pending' ? 50 : 25) ?>%">
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between mt-2">
                                    <small class="text-muted">Order Placed</small>
                                    <small class="text-muted">Processing</small>
                                    <small class="text-muted">Shipped</small>
                                    <small class="text-muted">Delivered</small>
                                </div>
                            </div>
                        </div>
                    </div>

                        <?php
                     }
                        ?>
                    
                </div>
            </div>

            <!-- Order Details Modal -->
            <div class="modal fade" id="orderDetails<?php echo $row['orderdetails_id'] ?>" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Order Details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <img src="../Assets/Files/Seller/<?php echo $row['product_image'] ?>"
                                         alt="<?php echo $row['product_name']?>"
                                         class="img-fluid rounded-3">
                                </div>
                                <div class="col-md-8">
                                    <h4><?php echo $row['product_name']?></h4>
                                    <p class="text-muted"><?php echo $row['product_description']?></p>
                                    <hr>
                                    <div class="row">
                                        <div class="col-6">
                                            <strong>Order Date:</strong><br>
                                            <?php echo $row['order_date']?>
                                        </div>
                                        <div class="col-6">
                                            <strong>Payment Status:</strong><br>
                                            <span class="badge 
                                <?= $row['payment_status'] == 'completed' ? 'bg-success' : 
                                    ($row['payment_status'] == 'pending' ? 'bg-warning' : 'bg-danger') ?> 
                                        fs-6 px-3 py-2">
                                             <i class="bi bi-credit-card me-1"></i>
                                    <?= $row['payment_status'] ?>
                                </span>
                                        </div>
                                    </div>
                                     <div class="row">
                                        <div class="col-6">
                                            <strong>Shipping Address:</strong><br>
                                            <?php echo $row['shipping_address']?>
                                        </div>
                                        <div class="col-6">
                                            <strong>Amount:</strong><br>
                                            <?php echo $row['total_price']?>

                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6">
                                            <strong> Product Quantity</strong><br>
                                           <?php echo $row['product_quantity']?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
            <?php
          }
          }
          else{

          
            ?>
            <!-- Empty State -->
            <div class="text-center py-5">
                <div class="empty-state">
                    <i class="bi bi-bag-x display-1 text-muted mb-4"></i>
                    <h3 class="text-muted mb-3">No Orders Yet</h3>
                    <p class="text-muted mb-4">You haven't placed any orders yet. Start shopping to see your orders here!</p>
                    <a href="search.php" class="btn btn-primary btn-lg">
                        <i class="bi bi-shop me-2"></i>Start Shopping
                    </a>
                </div>
            </div>
            <?php
          }
          ?>
        </div>
    </div>
</div>

<!-- Custom Styles -->
<style>
.order-card {
    transition: all 0.3s ease;
    border-left: 4px solid #007bff;
}

.order-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
}

.product-image-container {
    position: relative;
    overflow: hidden;
    border-radius: 12px;
}

.product-image {
    width: 100%;
    height: 120px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.product-image:hover {
    transform: scale(1.05);
}

.order-progress .progress {
    border-radius: 10px;
}

.empty-state {
    padding: 4rem 2rem;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 20px;
    border: 2px dashed #dee2e6;
}

.badge {
    border-radius: 20px;
    font-weight: 500;
}

.btn {
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-1px);
}

.card-title {
    color: #2c3e50;
}

.display-5 {
    font-weight: 700;
}

@media (max-width: 768px) {
    .order-card .row {
        text-align: center;
    }

    .order-card .col-md-3 {
        margin-bottom: 1rem;
    }
}
</style>

<!-- Custom JavaScript -->
<script>

// Add smooth scrolling and animations
document.addEventListener('DOMContentLoaded', function() {
    // Animate cards on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe all order cards
    document.querySelectorAll('.order-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });
});
</script>



</body>
<?php  include("../Assets/Template/Guest/footer.php");?>