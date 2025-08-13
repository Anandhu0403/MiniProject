<?php include("../Assets/Connection/Connection.php") ?>
<?php session_start();
include("../Assets/Template/Guest/header.php");
if (isset($_POST["wishlist_btn"])) {
  if (isset($_SESSION['uid'])) {
    $pid = $_POST["product_id"];
    $uid = $_SESSION['uid'];

    $check = mysqli_query($conn, "SELECT * FROM tbl_wishlist WHERE product_id='$pid' AND user_id='$uid'");
    if (mysqli_num_rows($check) == 0) {
      $insertQuery = "INSERT INTO tbl_wishlist(user_id, product_id, wishlist_adddate) VALUES ('$uid', '$pid', CURDATE())";
      if ($conn->query($insertQuery)) {
        echo "<script>window.location='Wishlist.php';</script>";
      }
    } else {
      $delQuery = "DELETE FROM tbl_wishlist WHERE user_id='$uid' AND product_id='$pid'";
      if ($conn->query($delQuery)) {
        echo "<script>window.location='Wishlist.php';</script>";
      }
    }
  } else {
    // If someone tries to POST without being logged in
    echo "<script>alert('Please login to use the wishlist feature.'); window.location='login.php';</script>";
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Search</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
  body {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
  }

  .custom-select {
    position: relative;
    display: inline-block;
    width: 200px;
    font-family: Arial, sans-serif;
  }

  .select-box-brand,
  .select-box-category,
  .select-box-sub-category {
    border: 1px solid #ccc;
    padding: 10px;
    cursor: pointer;
    background-color: #fff;
    outline: 2px solid #4CAF50;
  }

  .dropdown-options {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    z-index: 10;
    border: 1px solid #ccc;
    background-color: #fff;
    max-height: 200px;
    overflow-y: auto;
  }

  .dropdown-options label {
    display: block;
    padding: 8px 10px;
    cursor: pointer;
  }

  .dropdown-options label {
    border-radius: 4px;
  }

  .dropdown-options label:hover {
    background-color: #f0f0f0;
  }

  .dropdown-options input[type="checkbox"] {
    margin-right: 8px;
  }

  .custom-select.open .dropdown-options {
    display: block;
  }

  .main-layout {
    display: flex;
    padding: 20px;
    overflow-x: hidden;
    gap: 20px;
  }

  .filter-panel {
    width: 250px;
    flex-shrink: 0;
    background-color: #f4f4f4;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
  }

  .product-container {
    display: flex;
    flex-direction: column;
    gap: 20px;
    width: calc(100% - 270px);
    max-width: 100%;
  }

  .product-card {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
    flex-direction: row;
    padding: 15px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    flex-wrap: wrap;
    max-width: 100%;
    box-sizing: border-box;


  }

  .product-card:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    transition: 0.3s;
  }

  .product-image {
    width: 250px;
    height: auto;
    border: 1px solid #ddd;
    border-radius: 4px;
    padding: 5px;
    object-fit: cover;
  }

  .product-info {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    flex: 1;
    padding: 10px;
    position: relative;

  }

  .product-detail {
    display: flex;
    flex-direction: column;
    gap: 4px;
  }

  .product-name {
    font-weight: bold;
    font-size: 1.2rem;
    margin-bottom: 8px;
  }

  .product-meta {
    font-size: 0.9rem;
    margin: 2px 0;
  }

  .product-price {
    position: absolute;
    top: 0;
    right: 0;
    font-weight: bold;
    font-size: 1.5rem;
    color: #d32f2f
  }

  .slider {
    -webkit-appearance: none;
    width: 79%;
    height: 15px;
    border-radius: 5px;
    background: #d3d3d3;
    outline: none;
    opacity: 0.7;
    -webkit-transition: .2s;
    transition: opacity .2s;
  }

  .slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 25px;
    height: 25px;
    border-radius: 50%;
    background: #04AA6D;
    cursor: pointer;
  }

  .slider::-moz-range-thumb {
    width: 25px;
    height: 25px;
    border-radius: 50%;
    background: #04AA6D;
    cursor: pointer;
  }


  .filter-group {
    margin-bottom: 15px;
   
  }


  /* new one */
  .price-filter-group {
    background: white;
    padding: 12px;
    width: 205px;


    border-radius: 6px;
    border: 1px solid #ddd;
  }


  .price-filter-title {
    font-size: 14px;
    font-weight: 600;
    color: #333;
    margin-bottom: 12px;
    text-align: center;
  }


  .price-inputs {
    display: flex;
    gap: 8px;
    margin-bottom: 15px;
    align-items: center;
  }

  .price-input-group {
    flex: 1;
  }

  .price-input-label {
    font-size: 11px;
    color: #666;
    margin-bottom: 4px;
    display: block;
    text-transform: uppercase;
    font-weight: 500;
  }

  .price-input {
    width: 105%;
    padding: 6px 8px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 12px;
    text-align: center;
    background: #f9f9f9;
  }

  .price-input:focus {
    outline: none;
    border-color: #4CAF50;
    background: white;
  }

  .price-separator {
    color: #999;
    font-weight: bold;
    margin: 0 5px;
    margin-top: 18px;
  }

  .compact-slider-wrapper {
    position: relative;
    margin: 10px 0;
  }

  .compact-slider-track {
    height: 4px;
    background: #ddd;
    border-radius: 2px;
    position: relative;
    margin: 12px 0;
  }

  .compact-slider-range {
    height: 4px;
    background: #4CAF50;
    border-radius: 2px;
    position: absolute;
  }

  .compact-range-slider {
    position: absolute;
    width: 100%;
    height: 4px;
    background: none;
    pointer-events: none;
    top: 0px;
  }

  .compact-range-slider input {
    position: absolute;
    width: 100%;
    height: 4px;
    background: none;
    pointer-events: all;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    cursor: pointer;
  }

  .compact-range-slider input::-webkit-slider-thumb {
    -webkit-appearance: none;
    width: 16px;
    height: 16px;
    background: white;
    border: 2px solid #4CAF50;
    border-radius: 50%;
    cursor: pointer;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  }

  .compact-range-slider input::-moz-range-thumb {
    width: 16px;
    height: 16px;
    background: white;
    border: 2px solid #4CAF50;
    border-radius: 50%;
    cursor: pointer;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    -moz-appearance: none;
  }

  .compact-range-slider input::-webkit-slider-track {
    background: transparent;
  }

  .compact-range-slider input::-moz-range-track {
    background: transparent;
  }

  .price-range-labels {
    display: flex;
    justify-content: space-between;
    font-size: 10px;
    color: #999;
    margin-top: 5px;
  }

  .current-range {
    font-size: 12px;
    color: #4CAF50;
    font-weight: 600;
    text-align: center;
    margin-top: 8px;
  }

  .btn-cart {
    display: flex;
    justify-content: right;

  }

  @media(max-width:768px) {
    .product-card {
      flex-direction: column;
      align-items: center;
      text-align: center
    }

    .product-image {
      width: 100%;
      max-width: 250px;
      height: auto;
    }

    .product-info {
      width: 100%;
      position: static;
    }

    .product-price {
      position: static;
      margin-top: 10px;
      font-size: 1.8rem;
    }
  }
</style>

<body>

  <main class="main-layout">
    <!-- Sidebar Filter Section -->
    <aside class="filter-panel">
      <section class="filter-container">
        <h3 class="filter-heading">Filters</h3>
        <div class="filter-group">
          <label for="" class="filter-label"></label>
          <div class="custom-select" id="brand-select">
            <div class="select-box-brand">Select Brand</div>
            <div class="dropdown-options">
              <?php $selQuery = "select * from tbl_brand";
              $data = $conn->query($selQuery);
              while ($row = $data->fetch_assoc()) {
                ?>
                <label>
                  <input type="checkbox" name="brand" value="<?php echo $row["brand_id"] ?>" />
                  <?php echo $row["brand_name"] ?></label>
                <?php
              }


              ?>
            </div>
          </div>
        </div>
        <div class="filter-group">
          <label for="" class="filter-label"></label>
          <div class="custom-select" id="category-select">
            <div class="select-box-category">Select Category</div>
            <div class="dropdown-options">
              <?php $selQuery = "select * from tbl_category ";
              $data = $conn->query($selQuery);
              while ($row = $data->fetch_assoc()) {
                ?>
                <label>
                  <input type="checkbox" value="<?php echo $row['category_id'] ?>" name="category"
                    onchange="getSubcategory()" />
                  <?php echo $row['category_name'] ?></label>
                <?php
              }


              ?>
            </div>
          </div>
        </div>
        <div class="filter-group">
          <label for="" class="filter-label"></label>
          <div class="custom-select" id="sub-category-select">
            <div class="select-box-sub-category">Select Sub-Category</div>
            <div class="dropdown-options" id="subcat-checkboxes">

            </div>
          </div>
        </div>



        <div class="filter-group">
          <div class="price-filter-group">
            <div class="price-filter-title">Price Range</div>

            <div class="price-inputs">
              <div class="price-input-group">
                <label class="price-input-label">Min</label>
                <input type="number" id="minPriceInput" class="price-input" value="0"  max="300000">
              </div>
              <div class="price-separator">-</div>
              <div class="price-input-group">
                <label class="price-input-label">Max</label>
                <input type="number" id="maxPriceInput" class="price-input" value="200000" max="300000">
              </div>
            </div>

            <div class="compact-slider-wrapper">
              <div class="compact-slider-track">
                <div class="compact-slider-range" id="compactSliderRange"></div>
              </div>
              <div class="compact-range-slider">
                <input type="range" id="minPriceSlider" name="min-range"  max="300000" value="0">
                <input type="range" id="maxPriceSlider" name="max-range"  max="300000" value="200000">
              </div>
            </div>

            <div class="price-range-labels">
              <span>₹0</span>
              <span>₹300K</span>
            </div>

            <div class="current-range" id="currentPriceRange">
              ₹0 - ₹2,00,000
            </div>
          </div>
        </div>
      </section>
    </aside>

  
    <section class="product-container" id="product-list">
      <?php
      $products="";
      if(isset($_GET['query']) ? trim($_GET['query']) : ''){
        $products= $_GET['query'];
        $products= mysqli_real_escape_string($conn, string: $products);
        
      }
      
      $selQuery = "SELECT * FROM tbl_products p 
                 INNER JOIN tbl_brand b ON p.brand_id = b.brand_id 
                 INNER JOIN tbl_subcat s ON p.subcat_id = s.subcat_id 
                 INNER JOIN tbl_category c ON s.category_id = c.category_id";
      if(!empty($products))
      {
        $selQuery.=" WHERE p.product_name LIKE '%$products%' 
                   OR b.brand_name LIKE '%$products%' 
                   OR c.category_name LIKE '%$products%' 
                   OR s.subcat_name LIKE '%$products%'";
      }
      $data = $conn->query($selQuery);
      if ($data->num_rows == 0) {
      echo "<p>No products found matching your search.</p>";
      }
      while ($row = $data->fetch_assoc()) {
        ?>
        <article class="product-card">
          <a href="ProductDetails.php?pid=<?php echo $row['product_id'] ?>" style="  text-decoration: none;">
            <img src="../Assets/Files/Seller/<?php echo $row['product_image']; ?>" alt="" class="product-image" /></a>
          <div class="product-info">
            <div class="product-detail">
              <a href="ProductDetails.php?pid=<?php echo $row['product_id'] ?>" style="  text-decoration: none;">
                <h3 class="product-name"><?php echo $row['product_name']; ?></h3>
              </a>
              <p class="product-meta">Brand: <?php echo $row['brand_name']; ?></p>
              <p class="product-meta">Category: <?php echo $row['category_name']; ?></p>
              <p class="product-meta">Subcategory: <?php echo $row['subcat_name']; ?></p>
            </div>
            <p class="product-price">Price: ₹<?php echo $row['product_price']; ?></p>
            <div class="btn-cart" style="gap:4px">
              <form method="post" action="add_to_cart.php">
                <input type="hidden" name="product_id" value="<?php echo $row["product_id"]; ?>" />
                <?php
                if (isset($_SESSION['uid'])) {
                  $pid = $row["product_id"];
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
                  $pid = $row["product_id"];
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
      ?>
    </section>
  </main>
  <!--Ajax for product filter !-->
  
  <script src="../Assets/JQ/jQuery.js"></script>
  <script>
    function getFilterValues(name) {
      return Array.from(document.querySelectorAll('input[name="' + name + '"]:checked')).map(cb => cb.value);
    }

    function fetchFilteredProducts() {
      const categories = getFilterValues("category");
      const subcategories = getFilterValues("subcategory");
      const brands = getFilterValues("brand");
      const minPrice = document.getElementById("minPriceSlider").value;
      const maxPrice = document.getElementById("maxPriceSlider").value;


    

      $.ajax({
        url: "../Assets/AjaxPages/AjaxSearch.php",
        data: {
          "categories[]": categories,
          "subcategories[]": subcategories,
          "brands[]": brands,
          min_price: minPrice,
          max_price: maxPrice,
        },
        success: function (data) {
          $("#product-list").html(data);
        },
        error: function (xhr, status, error) {
          console.log("Error:", error);
        }
      });
    }

    //event listeners 
    document.querySelectorAll('input[type="checkbox"], #min-range, #max-range').forEach(el => {
      el.addEventListener('change', fetchFilteredProducts);
    });

    //  trigger to price filter
    $('#minPriceInput, #maxPriceInput, #minPriceSlider, #maxPriceSlider').on('input change', fetchFilteredProducts);

    //trigger fetchFilteredProducts when subcategories are loaded
    $(document).on('change', '.subcategory-checkbox', fetchFilteredProducts);
  </script>










  <!-- ajax for subcategory  -->

  <script src="../Assets/JQ/jQuery.js"></script>
  <script>
    function getSubcategory() {
      var selected = [];

      document.querySelectorAll('input[name="category"]:checked').forEach(function (checkbox) {
        selected.push(checkbox.value);
      });

      if (selected.length === 0) {
        document.getElementById("subcat-checkboxes").innerHTML = "";
        return;
      }

      $.ajax({
        url: "../Assets/AjaxPages/AjaxSubCatSearch.php?did=" + selected.join(","),
        success: function (html) {
          document.getElementById("subcat-checkboxes").innerHTML = html;
        }
      });
    }


  </script>



  <script>
    const selectBrand = document.getElementById("brand-select");
    const boxSelector = document.querySelector(".select-box-brand");
    boxSelector.addEventListener("click", () => {
      selectBrand.classList.toggle("open");
    });

    //close if clicking outside
    window.addEventListener("click", function (e) {
      if (!selectBrand.contains(e.target)) {
        selectBrand.classList.remove("open");
      }
    });
  </script>
  <script>
    const selectCategory = document.getElementById("category-select");
    const boxCategory = selectCategory.querySelector(".select-box-category");

    boxCategory.addEventListener("click", () => {
      selectCategory.classList.toggle("open");
    });

    window.addEventListener("click", function (e) {
      if (!selectCategory.contains(e.target)) {
        selectCategory.classList.remove("open");
      }
    });
  </script>
  <script>
    const selectSubCategory = document.getElementById("sub-category-select");
    const boxSubCategory = selectSubCategory.querySelector(".select-box-sub-category");

    boxSubCategory.addEventListener("click", () => {
      selectSubCategory.classList.toggle("open");
    });

    window.addEventListener("click", function (e) {
      if (!selectSubCategory.contains(e.target)) {
        selectSubCategory.classList.remove("open");
      }
    });
  </script>

  <script>
    var slider = document.getElementById("myRange");
    var output = document.getElementById("demo");
    output.innerHTML = slider.value; 

    // Update the current slider
    slider.oninput = function () {
      output.innerHTML = this.value;
    }
  </script>


  <script>
    const minPriceSlider = document.getElementById('minPriceSlider');
    const maxPriceSlider = document.getElementById('maxPriceSlider');
    const minPriceInput = document.getElementById('minPriceInput');
    const maxPriceInput = document.getElementById('maxPriceInput');
    const compactSliderRange = document.getElementById('compactSliderRange');
    const currentPriceRange = document.getElementById('currentPriceRange');

    const absoluteMin = 0;
    const absoluteMax = 300000;

    function formatCurrency(amount) {
      if (amount >= 100000) {
        return '₹' + (amount / 100000) + 'L';
      } else if (amount >= 1000) {
        return '₹' + (amount / 1000) + 'K';
      }
      return '₹' + amount;
    }

    function formatCurrencyFull(amount) {
      return '₹' + amount.toLocaleString('en-IN');
    }

    function updateCompactSliderRange() {
      const minVal = parseInt(minPriceSlider.value);
      const maxVal = parseInt(maxPriceSlider.value);

      const minPercent = ((minVal - absoluteMin) / (absoluteMax - absoluteMin)) * 100;
      const maxPercent = ((maxVal - absoluteMin) / (absoluteMax - absoluteMin)) * 100;

      compactSliderRange.style.left = minPercent + '%';
      compactSliderRange.style.width = (maxPercent - minPercent) + '%';

      currentPriceRange.textContent = formatCurrencyFull(minVal) + ' - ' + formatCurrencyFull(maxVal);
    }

    function handleMinSlider() {
      const minVal = parseInt(minPriceSlider.value);
      const maxVal = parseInt(maxPriceSlider.value);

      if (minVal >= maxVal - 1000) {
        minPriceSlider.value = maxVal - 1000;
      }

      minPriceInput.value = minPriceSlider.value;
      updateCompactSliderRange();
    }

    function handleMaxSlider() {
      const minVal = parseInt(minPriceSlider.value);
      const maxVal = parseInt(maxPriceSlider.value);

      if (maxVal <= minVal + 1000) {
        maxPriceSlider.value = minVal + 1000;
      }

      maxPriceInput.value = maxPriceSlider.value;
      updateCompactSliderRange();
    }

    function handleMinInput() {
      const minVal = Math.max(absoluteMin, Math.min(parseInt(minPriceInput.value), parseInt(maxPriceInput.value) - 1000));
      minPriceInput.value = minVal;
      minPriceSlider.value = minVal;
      updateCompactSliderRange();
    }

    function handleMaxInput() {
      const maxVal = Math.min(absoluteMax, Math.max(parseInt(maxPriceInput.value), parseInt(minPriceInput.value) + 1000));
      maxPriceInput.value = maxVal;
      maxPriceSlider.value = maxVal;
      updateCompactSliderRange();
    }

    // Event listeners for compact slider
    minPriceSlider.addEventListener('input', handleMinSlider);
    maxPriceSlider.addEventListener('input', handleMaxSlider);
    minPriceInput.addEventListener('input', handleMinInput);
    maxPriceInput.addEventListener('input', handleMaxInput);

    // Initialize compact slider
    updateCompactSliderRange();

    // Original single slider functionality
    const originalSlider = document.getElementById("myRange");
    const originalOutput = document.getElementById("demo");
    originalOutput.innerHTML = formatCurrencyFull(parseInt(originalSlider.value));

  </script>
</body>
<?php  include("../Assets/Template/Guest/footer.php");?>
</html>