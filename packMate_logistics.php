<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PackMate Logistics</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="styles.css">
  
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a class="navbar-brand" href="#">PackMate Logistics</a>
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
  
  <header class=" text-center">
    <h1 class="display-4">Welcome to PackMate Logistics</h1>
    <p class="lead">Your trusted partner for all logistics, inventory, and moving needs.</p>
    <img src="./packMate.jpeg" class="img-fluid" alt="PackMate Logistics Image">
    <br>
    <br>
    <a href="logistics.php" class="btn btn-primary btn-lg">Explore Logistics</a>
    <a href="inventory.php" class="btn btn-secondary btn-lg">Manage Inventory</a>
    <a href="packers_movers.php" class="btn btn-success btn-lg">Packers and Movers</a>
  </header>
  <div class="container mt-5">
        <div class="jumbotron text-center">
            <h1 class="display-4">Welcome to PackMate Logistics</h1>
            <p class="lead">Your all-in-one logistics solution for inventory management, logistics, and packers & movers services.</p>
            <a class="btn btn-primary btn-lg" href="about_us.php" role="button">Learn More</a>
        </div>

        <section id="how-it-works" class="mt-5">
            <h2>How PackMate Logistics Works</h2>
            <div class="row">
            <div class="col-md-4">
                    <h3>Step 1: Calculate Your Service Cost</h3>
                    <p>Begin by estimating the cost of your desired service using our online calculators. Whether you need inventory management, logistics, or packers & movers services, our calculators provide a quick and easy way to get an accurate cost estimate based on your specific requirements.</p>
                </div>
                <div class="col-md-4">
                    <h3>Step 2: Place Your Order</h3>
                    <p>At PackMate Logistics, we make it easy for you to get started. Simply visit our website and select the service you need, whether it’s inventory management, logistics, or packers & movers. Fill out our user-friendly order form with the necessary details, including your contact information, service requirements, and any specific instructions. Once your order is submitted, you’ll receive a confirmation email with your order ID and a summary of your request.</p>
                </div>
                <div class="col-md-4">
                    <h3>Step 3: We Process Your Request</h3>
                    <p>Our team of logistics experts promptly processes your request to ensure timely and efficient service. We assign the appropriate resources based on your specific needs. For inventory management, we allocate storage space and update our system to track your items. For logistics and packers & movers services, we schedule the pickup, allocate vehicles, and assign drivers to your order. Our advanced software ensures that every detail is meticulously planned and executed.</p>
                </div>

            </div>
        </section>

        <section id="additional-benefits" class="mt-5">
            <h2>Additional Benefits</h2>
            <div class="row">
                <div class="col-md-4">
                    <h3>Customized Solutions</h3>
                    <p>PackMate Logistics offers tailored solutions to meet the unique needs of each customer. Whether you need specialized handling for delicate items, cold storage for perishables, or efficient warehouse management, we provide customized services that ensure your goods are stored and transported under optimal conditions.</p>
                </div>
                <div class="col-md-4">
                    <h3>Reliable and Timely Deliveries</h3>
                    <p>We understand the importance of reliability in logistics. Our dedicated team works around the clock to ensure your orders are processed and delivered on time. With our extensive network and state-of-the-art tracking systems, you can rest assured that your shipments are in safe hands and will reach their destination as scheduled.</p>
                </div>
                <div class="col-md-4">
                    <h3>Sustainable Practices</h3>
                    <p>At PackMate Logistics, we are committed to sustainability. We employ eco-friendly practices in our operations, such as reducing waste through efficient inventory management, using recyclable packaging materials, and optimizing delivery routes to minimize carbon emissions. Partnering with us means contributing to a greener planet while enjoying top-notch logistics services.</p>
                </div>
            </div>
        </section>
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

  <!-- Modals -->
  <div class="modal fade" id="logisticsModal" tabindex="-1" role="dialog" aria-labelledby="logisticsModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="logisticsModalLabel">Logistics Services</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p>Our comprehensive logistics services ensure your goods are delivered on time, every time. We offer end-to-end solutions tailored to your needs.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="inventoryModal" tabindex="-1" role="dialog" aria-labelledby="inventoryModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="inventoryModalLabel">Inventory Management</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p>Keep track of your inventory with our state-of-the-art management system. We provide real-time updates and detailed reports.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="packersMoversModal" tabindex="-1" role="dialog" aria-labelledby="packersMoversModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="packersMoversModalLabel">Packers and Movers</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p>Our professional packers and movers ensure a smooth and hassle-free relocation experience. We handle everything with care.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script src="scripts.js"></script>
</body>
</html>
