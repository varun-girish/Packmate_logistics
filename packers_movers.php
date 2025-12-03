<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Packers and Movers - PackMate Logistics</title>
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
    <div class="about-section">
      <div class="col-md-7">
        <h1>Packers and Movers</h1>
        <p>Our professional packers and movers ensure your belongings are handled with care and delivered safely to your new destination.</p>
        <img src="./packers_movers.jpeg" class="img-fluid" alt="Packers and Movers Image">
        <p>At PackMate Logistics, we take the stress out of moving with our professional packers and movers services. Whether you are relocating your home or office, our experienced team ensures a smooth and hassle-free move from start to finish.</p>
        <p><b><u>Comprehensive Moving Solutions:</u></b> We offer a complete range of moving services, including packing, loading, transportation, unloading, and unpacking. Our comprehensive solutions are designed to meet all your moving needs, ensuring a seamless transition.</p>  
        <p><b><u>Professional Packing Services:</u></b> Our expert packers use high-quality packing materials and techniques to protect your belongings. We handle everything from fragile items to bulky furniture with care, ensuring that your possessions arrive safely at their destination.</p>
        <p><b><u>Efficient Loading and Unloading:</u></b> Our skilled team handles the loading and unloading of your items with precision and care. We use the latest equipment and techniques to ensure that your belongings are handled safely and efficiently.</p>
        <p><b><u>Secure Transportation:</u></b> We provide secure transportation options tailored to your specific needs. Whether you are moving locally or long-distance, our fleet of vehicles is equipped to handle all types of moves, ensuring that your items are transported safely and on time.</p>
        <p><b><u>Experienced Moving Team:</u></b> Our team of experienced movers is dedicated to providing top-notch service. With years of experience in the moving industry, we have the expertise to handle any challenge that may arise during your move.</p>
        <p><b><u>Storage Solutions:</u></b> If you need temporary storage for your belongings, we offer secure storage solutions. Our storage facilities are clean, climate-controlled, and monitored 24/7, ensuring the safety of your items until you are ready to move them to their final destination.</p>
        <p><b><u>Transparent Pricing:</u></b> We provide transparent pricing with no hidden fees. Our detailed estimates outline all costs involved, ensuring that you know exactly what to expect. We strive to provide affordable moving services without compromising on quality.</p>
        <p><b><u>Customer Satisfaction:</u></b> At PackMate Logistics, customer satisfaction is our top priority. We work closely with you to understand your needs and ensure that your move is completed to your satisfaction. Our commitment to excellence has earned us a reputation as a trusted moving partner.</p>  
        <p>Contact PackMate Logistics today to learn more about our professional packers and movers services. Let us handle the heavy lifting while you focus on settling into your new space with ease and peace of mind.</p>
        <button class="btn btn-primary mt-3" data-toggle="modal" data-target="#packersMoversFormModal">Order Packers and Movers Service</button>
      </div>  
      <div class="row justify-content- mt-3" tabindex="-1" role="dialog" aria-labelledby="calculateCostBtn" aria-hidden="true"></div>
      <div class="col-md-3">
        <button id="calculateCostBtn" class="btn btn-primary mt-3" data-toggle="modal">Calculate Cost</button>
      </div>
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

  <div class="modal fade" id="packersMoversFormModal" tabindex="-1" role="dialog" aria-labelledby="packersMoversFormModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="packersMoversFormModalLabel">Order Packers and Movers Service</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        
        <div class="modal-body">
          <form id="packersMoversForm" action="packers_movers_order_process.php" method="POST">  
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
              <label for="deliveryAddress">Delivery Address</label>
              <input type="text" class="form-control" id="deliveryAddress" name="deliveryAddress" placeholder="Enter delivery address" required>
            </div>
            <div class="form-group">
              <label for="distance">Enter Distance (in km)</label>
              <input type="number" class="form-control" id="distance" name="distance" placeholder="Distance in kilometers" required>
            </div>
            <div class="form-group">
              <label for="movingDate">Moving Date</label>
              <input type="date" class="form-control" id="movingDate" name="movingDate" required>
            </div>
            <div class="form-group">
              <label for="serviceType">Service Type</label>
              <select class="form-control" id="serviceType" name="serviceType" required>
                <option value="">Choose...</option>
                <option value="1BHK">1 BHK(Home)</option>
                <option value="2BHK">2 BHK(Home)</option>
                <option value="3BHK">3 BHK(Home)</option>
                <option value="4BHK">4 BHK(Home)</option>
                <option value="OFFICE">Office Shifting</option>
              </select>
            </div>
            <div class="form-group">
              <label for="extraServices">Select Extra Services</label>
              <select class="form-control" id="extraServices" name="extraServices" required>
                <option value="unpacking">Unpacking</option>
                <option value="storage">Storage</option>
                <option value="insurance">Insurance</option>
                <option value="none">None</option>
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
    document.getElementById('calculateCostBtn').addEventListener('click', function() {
        window.location.href = 'pkcalculator.php';
    });
  </script>
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script src="scripts.js"></script>
</body>
</html>
