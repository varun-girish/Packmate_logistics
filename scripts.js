// scripts.js
document.addEventListener("DOMContentLoaded", function() {
  // Smooth scrolling for internal links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener("click", function(e) {
      e.preventDefault();
      document.querySelector(this.getAttribute("href")).scrollIntoView({
        behavior: "smooth"
      });
    });
  });

  // Modal pop-up for "Learn More" buttons
  document.querySelectorAll(".btn-primary, .btn-secondary, .btn-success").forEach(button => {
    button.addEventListener("click", function() {
      const modalId = this.getAttribute("data-target");
      const modal = document.querySelector(modalId);
      if (modal) {
        $(modal).modal("show");
      }
    });
  });
});
