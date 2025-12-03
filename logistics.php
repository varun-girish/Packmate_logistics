<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Logistics - PackMate Logistics</title>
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
      <h1>Logistics</h1>
      <p>Our comprehensive logistics services ensure your goods are delivered on time, every time. We offer end-to-end solutions tailored to your needs.</p>
      <img src="logistics.jpg" class="img-fluid" alt="Logistics Image">
      <br><br>
      <div class="about-text">
        <p>At PackMate Logistics, we understand that efficient logistics is the backbone of successful business operations. 
          Our comprehensive logistics services are designed to streamline your supply chain, reduce costs, and improve your delivery times.</p>
        <p><b><u>Comprehensive Supply Chain Solutions:</u></b>
          We offer a full range of supply chain solutions tailored to meet your specific needs. 
          From procurement and warehousing to distribution and delivery, we ensure that your goods move seamlessly from origin to destination.</p>
        <p><b><u>Advanced Tracking and Management:</u></b>
          Our state-of-the-art tracking and management systems provide real-time visibility into your shipments. 
          You can monitor the status of your deliveries at every stage, ensuring peace of mind and the ability to make informed decisions.</p>
        <p><b><u>Flexible and Scalable Services:</u></b>
          Whether you need to manage a single shipment or an entire logistics network, our flexible and scalable services are designed to grow with your business. 
          We adapt to your requirements, providing customized solutions that fit your changing needs.</p>
        <p><b><u>Experienced and Professional Team:</u></b>
          Our team of logistics professionals brings years of experience and expertise to the table. We are dedicated to providing top-notch service and support, 
          ensuring that your logistics operations run smoothly and efficiently.</p>
        <p><b><u>Cost-Effective Solutions:</u></b>
          We understand the importance of cost management in logistics. Our efficient processes and strategic partnerships enable us to offer competitive pricing 
          without compromising on quality or service.</p>
        <p>Partner with PackMate Logistics for reliable, efficient, and innovative logistics solutions. Contact us today to learn more about how we can support your 
          business and help you achieve your logistics goals.</p>            
      </div>
      <button class="btn btn-primary mt-3" data-toggle="modal" data-target="#logisticsFormModal">Order Logistics Service</button>
    </div>
    
    <div class="col-md-3">
      <button id="calculateLogisticsCost" class="btn btn-primary mt-3">Calculate Cost</button>
    </div>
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

  <div class="modal fade" id="logisticsFormModal" tabindex="-1" role="dialog" aria-labelledby="logisticsFormModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="logisticsFormModalLabel">Order Logistics Service</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <div class="form-group">
            <form action="logistics_order_process.php" method="POST">  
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
              <label for="deliveryAddress">Delivery Address</label>
              <input type="text" class="form-control" id="deliveryAddress" name="deliveryAddress" placeholder="Enter delivery address" required>
            </div>
            <div class="form-group">
              <label for="distance">Enter Distance (in km) </label>
              <input type="number" class="form-control" id="distance" name="distance" placeholder="Distance in kilometers" required>
            </div>
            <div class="form-group">
              <label for="weight">Enter Weight (in kg) </label>
              <input type="number" class="form-control" id="weight" name="weight" placeholder="Weight in kilograms" required>
            </div>
            <div class="form-group">
              <label for="shipmentDate">Shipment Date</label>
              <input type="date" class="form-control" id="shipmentDate" name="shipmentDate" required>
            </div>
            <div class="form-group">
              <label for="shipmentType">Shipment Type</label>
              <select class="form-control" id="shipmentType" name="shipmentType" required>
                <option value="standard">Standard</option>
                <option value="express">Express</option>
                <option value="overnight">Overnight</option>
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

  
  <script>
    document.getElementById('logisticsForm').addEventListener('click', function() {
      window.location.href = 'logistics_order_details.php';
    });
  </script>

  <script>
    document.getElementById('calculateLogisticsCost').addEventListener('click', function() {
      window.location.href = 'logi_calculator.php';
    });
  </script>
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
