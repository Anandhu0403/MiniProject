<?php
// File: d:\XAMPP\htdocs\MiniProject\MiniProject\Assets\AjaxPages\AjaxSearch.php
include("../Connection/Connection.php");
session_start();

$category_ids = isset($_GET['categories']) ? $_GET['categories'] : [];
$subcategory_ids = isset($_GET['subcategories']) ? $_GET['subcategories'] : [];
$brand_ids = isset($_GET['brands']) ? $_GET['brands'] : [];
$min_price = isset($_GET['min_price']) ? intval($_GET['min_price']) : 0;
$max_price = isset($_GET['max_price']) ? intval($_GET['max_price']) : 999999;

$where = [];

if (!empty($category_ids)) {
    $cat_str = implode(",", array_map('intval', $category_ids));
    $where[] = "c.category_id IN ($cat_str)";
}
if (!empty($subcategory_ids)) {
    $subcat_str = implode(",", array_map('intval', $subcategory_ids));
    $where[] = "s.subcat_id IN ($subcat_str)";
}
if (!empty($brand_ids)) {
    $brand_str = implode(",", array_map('intval', $brand_ids));
    $where[] = "b.brand_id IN ($brand_str)";
}
$where[] = "p.product_price BETWEEN $min_price AND $max_price";

$whereClause = implode(" AND ", $where);
if ($whereClause != "") {
    $whereClause = "WHERE $whereClause";
}

$query = "SELECT * FROM tbl_products p
          INNER JOIN tbl_brand b ON p.brand_id = b.brand_id
          INNER JOIN tbl_subcat s ON p.subcat_id = s.subcat_id
          INNER JOIN tbl_category c ON s.category_id = c.category_id
          $whereClause";

$result = $conn->query($query);

if ($result->num_rows > 0) {
    while ($product = $result->fetch_assoc()) {
        ?>
        <article class="product-card">
                           <a href="../User/ProductDetails.php?pid=<?php echo $product['product_id']?>" style="  text-decoration: none;">
          <img
            class="product-image"
            src="../Assets/Files/Seller/<?php echo $product['product_image']; ?>"
            alt="<?php echo $product['product_name']; ?>"
          /></a>
          <div class="product-info">
                <a href="../User/ProductDetails.php?pid=<?php echo $product['product_id']?>" style="  text-decoration: none;">
            <h3 class="product-name"><?php echo $product['product_name']; ?></h3></a>
            <p class="product-meta">Brand: <?php echo $product['brand_name']; ?></p>
            <p class="product-meta">Category: <?php echo $product['category_name']; ?></p>
            <p class="product-meta">Subcategory: <?php echo $product['subcat_name']; ?></p>
            <p class="product-price">Price: ₹<?php echo $product['product_price']; ?></p>
            <div class="btn-cart">
                 <form method="post" action="../User/add_to_cart.php">
                <input type="hidden" name="product_id" value="<?php echo $product["product_id"]; ?>" />
                <?php
                if (isset($_SESSION['uid'])) {
                  $pid = $product["product_id"];
                  $uid = $_SESSION['uid'];

                  $check = mysqli_query($conn, "SELECT * FROM tbl_cart WHERE product_id='$pid' AND user_id='$uid'");
                  if (mysqli_num_rows($check) == 0) {
                    ?>
                   <button class="btn btn-primary btn-lg mb-3 me-2">
                    <i class="bi bi-cart-plus"></i> Add to Cart
                </button>
                    <?php
                  } else {
                    ?>
                   <button class="btn btn-primary btn-lg mb-3 me-2">
                    <i class="bi bi-cart-plus"></i> Go to Cart
                </button>
                    <?php
                  }
                } else {
                  
                  ?>
                  <a href="../Guest/login.php" class="btn btn-outline-secondary btn-lg mb-3">
                    <i class="bi bi-heart"></i> Login to use Cart
                  </a>
                  <?php
                }


                ?>
              </form>
              <form method="POST">
                <input type="hidden" name="product_id" value="<?php echo $row["product_id"]; ?>" />
                <?php
                if (isset($_SESSION['uid'])) {
                  $pid = $product["product_id"];
                  $uid = $_SESSION['uid'];

                  $check = mysqli_query($conn, "SELECT * FROM tbl_wishlist WHERE product_id='$pid' AND user_id='$uid'");
                  if (mysqli_num_rows($check) == 0) {
                    ?>
                    <button class="btn btn-outline-secondary btn-lg mb-3" type="submit" name="wishlist_btn">
                      <i class="bi bi-heart"></i> Add to Wishlist
                    </button>
                    <?php
                  } else {
                    ?>
                    <button class="btn btn-outline-secondary btn-lg mb-3" type="submit" name="wishlist_btn">
                      <i class="bi bi-heart"></i> Delete Wishlist
                    </button>
                    <?php
                  }
                } else {
                
                  ?>
                  <a href="../Guest/login.php" class="btn btn-outline-secondary btn-lg mb-3">
                    <i class="bi bi-heart"></i> Login to use Wishlist
                  </a>
                  <?php
                }


                ?>


              </form>
        </div>
          </div>
        </article>
        <?php
    }
} else {
    echo "<p>No products found.</p>";
}
?>