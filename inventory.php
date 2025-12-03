<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inventory Management - PackMate Logistics</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a class="navbar-brand" href="packmate_logistics.php">PackMate Logistics</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item">
          <a class="nav-link" href="packmate_logistics.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="logistics.php">Logistics</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="inventory.php">Inventory Management</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="packers_movers.php">Packers and Movers</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="about_us.php">About Us</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="logout.php">logout</a>
        </li>
      </ul>
    </div>
  </nav>

  <div class="container">
    <div class="col-md-7">
      <h1>Inventory Management</h1>
      <p>Keep track of your inventory with our state-of-the-art management system. We provide real-time updates and detailed reports.</p>
      <img src="./inventory.jpeg" class="img-fluid" alt="Inventory Management Image">
      <br>
      <br>
      <p>Effective inventory management is crucial for the success of any business. At PackMate Logistics, 
        we provide advanced inventory management solutions designed to optimize your stock levels, reduce costs, and enhance your overall operational efficiency.</p>
      <p><b><u>Automated Replenishment:</u></b>
        We offer automated replenishment services that ensure you never run out of stock. Our system predicts inventory needs 
        based on historical data and trends, automatically placing orders to restock items before they run out.</p>  
      <p><b><u>Accurate Inventory Forecasting:</u></b>
        Using sophisticated forecasting tools, we help you anticipate future inventory needs. 
        This minimizes overstocking and stockouts, reducing carrying costs and ensuring that you have the right products available when needed.</p>
      <p><b><u>Warehouse Management:</u></b>
        Our warehouse management solutions streamline your storage operations. We organize your inventory efficiently, 
        ensuring easy access and quick retrieval of items, which enhances productivity and reduces order fulfillment times.</p>
      <p><b><u>Customized Storage Solutions:</u></b>
        Whether you require bulk storage or specialized handling for delicate items, we provide customized storage 
        solutions to meet your specific needs. Our flexible storage options ensure that your inventory is stored safely and efficiently.</p>
      <p><b><u>Scalable Solutions:</u></b>
        Our inventory management services are scalable to accommodate businesses of all sizes. 
        Whether you are a small retailer or a large enterprise, our solutions grow with your business, adapting to your evolving needs.</p>
      <p><b><u>Sustainable Inventory Practices:</u></b>
        We are committed to sustainability in our inventory management practices. From reducing waste through better forecasting 
        to using eco-friendly packaging materials, we strive to minimize our environmental impact.</p>
      <p>Partner with PackMate Logistics for reliable, efficient, and innovative inventory management solutions. 
        Contact us today to learn how we can help you streamline your inventory processes and improve your bottom line.</p>            
      <button class="btn btn-primary mt-3" data-toggle="modal" data-target="#inventoryFormModal">Order Inventory Space</button>
    </div>
    <div class="col-md-3">
      <button id="calculateInventoryCost" class="btn btn-primary mt-3" data-toggle="modal">Calculate Cost</button>
    </div>
    <footer class="text-center py-4">
        <div class="container">
            <p>&copy; 2024 PackMate Logistics. All rights reserved.</p>
            <p>Contact Us:</p>
            <p>
                <a href="mailto:packmatelogistics@gmail.com">
                    <img src="https://img.icons8.com/ios-filled/50/000000/email-open.png" alt="Email Icon" style="width:24px; height:24px;">
                    packmatelogistics@gmail.com
                </a>
            </p>
            <p>
                <a href="https://wa.me/9663479740">
                    <img src="https://img.icons8.com/ios-filled/50/000000/whatsapp.png" alt="WhatsApp Icon" style="width:24px; height:24px;">
                    9663479740
                </a>
                <a href="https://wa.me/9019810940">
                    <img src="https://img.icons8.com/ios-filled/50/000000/whatsapp.png" alt="WhatsApp Icon" style="width:24px; height:24px;">
                    9019810940
                </a>
            </p>
        </div>
    </footer>

    <div class="modal fade" id="inventoryFormModal" tabindex="-1" role="dialog" aria-labelledby="inventoryFormModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="inventoryFormModalLabel">Order Inventory Space</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form id="inventoryForm" action="inventory_order_process.php" method="POST">  
              <div class="form-group">
                <label for="customerName">Name</label>
                <input type="text" class="form-control" id="customerName" name="customerName" placeholder="Enter your name" required>
              </div>
              <div class="form-group">
                <label for="customerEmail">Email</label>
                <input type="email" class="form-control" id="customerEmail" name="customerEmail" placeholder="Enter your email" required>
              </div>
              <div class="form-group">
                <label for="customerPhone">Phone</label>
                <input type="tel" class="form-control" id="customerPhone" name="customerPhone" placeholder="Enter your phone number" required>
              </div>
              <div class="form-group">
                <label for="pickupAddress">Pickup Address</label>
                <input type="text" class="form-control" id="pickupAddress" name="pickupAddress" placeholder="Enter pickup address" required>
              </div>
              <div class="form-group">
                <label for="prefferedLocation">Preferred Warehouse Location</label>
                <input type="text" class="form-control" id="prefferedLocation" name="prefferedLocation" placeholder="Enter preferred warehouse location" required>
              </div>
              <div class="form-group">
                <label for="productDetails">Product Details</label>
                <textarea class="form-control" id="productDetails" name="productDetails" rows="3" placeholder="Enter product details" required></textarea>
              </div>
              <div class="form-group">
                <label for="storageDate">Storage Date</label>
                <input type="date" class="form-control" id="storageDate" name="storageDate" required>
              </div>
              <div class="form-group">
                <label for="storageSpace">Storage Space (in Sqft)</label>
                <input type="number" class="form-control" id="storageSpace" name="storageSpace" placeholder="Enter storage space" required>
              </div>
              <div class="form-group">
                <label for="storageDuration">Storage Duration (in weeks)</label>
                <input type="number" class="form-control" id="storageDuration" name="storageDuration" placeholder="Enter storage duration" required>
              </div>
              <div class="form-group">
                <label for="storageType">Storage Type</label>
                <select class="form-control" id="storageType" name="storageType" required>
                  <option value="regular">Regular</option>
                  <option value="cold storage">Cold Storage</option>
                  <option value="hazardous materials">Hazardous Materials</option>
                </select>
              </div>
              <button type="submit" class="btn btn-primary">Submit</button>
            </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.getElementById('calculateInventoryCost').addEventListener('click', function() {
        window.location.href = 'inventory_calculator.php';
    });
  </script>  
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script src="scripts.js"></script>
  
</body>
</html>
