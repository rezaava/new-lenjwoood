// Add interactive animations
document.addEventListener("DOMContentLoaded", function () {
  // Add click animation to buy buttons
  const buyButtons = document.querySelectorAll(".buy-btn");
  buyButtons.forEach((button) => {
    button.addEventListener("click", function (e) {
      // Create ripple effect
      const ripple = document.createElement("span");
      const rect = this.getBoundingClientRect();
      const size = Math.max(rect.width, rect.height);
      const x = e.clientX - rect.left - size / 2;
      const y = e.clientY - rect.top - size / 2;

      ripple.style.width = ripple.style.height = size + "px";
      ripple.style.left = x + "px";
      ripple.style.top = y + "px";
      ripple.classList.add("ripple");

      this.appendChild(ripple);

      setTimeout(() => {
        ripple.remove();
      }, 600);

      // Show success message
      this.innerHTML = '<i class="fas fa-check me-2"></i>اضافه شد!';
      this.style.background = "#28a745";

      setTimeout(() => {
        this.innerHTML =
          '<i class="fas fa-shopping-cart me-2"></i>افزودن به سبد خرید';
        this.style.background = "";
      }, 2000);
    });
  });

  // Add heart animation
  const heartButtons = document.querySelectorAll(".action-btn");
  heartButtons.forEach((button) => {
    if (button.querySelector(".fa-heart")) {
      button.addEventListener("click", function () {
        const heart = this.querySelector(".fa-heart");
        heart.classList.toggle("fas");
        heart.classList.toggle("far");

        if (heart.classList.contains("fas")) {
          this.style.color = "#dc3545";
          // Add heart animation
          heart.style.animation = "heartBeat 0.6s ease-in-out";
          setTimeout(() => {
            heart.style.animation = "";
          }, 600);
        } else {
          this.style.color = "";
        }
      });
    }
  });

  // Add loading animation on page load
  const cards = document.querySelectorAll(".product-card");
  cards.forEach((card, index) => {
    card.style.animationDelay = index * 0.1 + "s";
  });
});

// Add CSS for ripple effect
const style = document.createElement("style");
style.textContent = `
            .ripple {
                position: absolute;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.6);
                transform: scale(0);
                animation: ripple-animation 0.6s linear;
                pointer-events: none;
            }
            
            @keyframes ripple-animation {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
            
            @keyframes heartBeat {
                0% { transform: scale(1); }
                14% { transform: scale(1.3); }
                28% { transform: scale(1); }
                42% { transform: scale(1.3); }
                70% { transform: scale(1); }
            }
        `;
document.head.appendChild(style);

// product
document.addEventListener("DOMContentLoaded", () => {
  const filterToggle = document.getElementById("filterToggle");
  const closeFilter = document.getElementById("closeFilter");
  const filterSidebar = document.getElementById("filterSidebar");
  const filterOverlay = document.getElementById("filterOverlay");

  // Toggle filter sidebar on mobile
  filterToggle.addEventListener("click", () => {
    filterSidebar.classList.add("show");
    filterOverlay.classList.add("show");
    document.body.style.overflow = "hidden";
  });

  // Close filter sidebar
  function closeFilterSidebar() {
    filterSidebar.classList.remove("show");
    filterOverlay.classList.remove("show");
    document.body.style.overflow = "";
  }

  closeFilter.addEventListener("click", closeFilterSidebar);
  filterOverlay.addEventListener("click", closeFilterSidebar);

  // Handle window resize
  window.addEventListener("resize", () => {
    if (window.innerWidth >= 992) {
      closeFilterSidebar();
    }
  });

  // Filter functionality
  const filterInputs = document.querySelectorAll(
    ".filter-sidebar input, .filter-sidebar select"
  );

  filterInputs.forEach((input) => {
    input.addEventListener("change", function () {
      // Here you can implement actual filtering logic
      console.log(
        "Filter changed:",
        this.id || this.name,
        this.value || this.checked
      );

      // Example: You can call a function to filter products
      // filterProducts();
    });
  });

  // Sort functionality
  const sortLinks = document.querySelectorAll(".navbar-nav .nav-link");

  sortLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
      e.preventDefault();

      // Remove active class from all links
      sortLinks.forEach((l) => l.classList.remove("active"));

      // Add active class to clicked link
      this.classList.add("active");

      // Here you can implement actual sorting logic
      console.log("Sort by:", this.textContent);

      // Example: You can call a function to sort products
      // sortProducts(this.textContent);
    });
  });

  // Example filter function (you can expand this based on your needs)
  function filterProducts() {
    const freeShipping = document.getElementById("freeShipping").checked;
    const installment = document.getElementById("installment").checked;
    const topStore = document.getElementById("topStore").checked;
    const local = document.getElementById("local").checked;
    const wholesale = document.getElementById("wholesale").checked;

    // Get all product cards
    const productCards = document.querySelectorAll(".product-card");

    productCards.forEach((card) => {
      let shouldShow = true;

      // Example filtering logic
      if (freeShipping) {
        // Check if product has free shipping
        // shouldShow = shouldShow && card.dataset.freeShipping === 'true';
      }

      if (installment) {
        // Check if product has installment option
        const hasInstallmentBadge = card.querySelector(".badge");
        shouldShow = shouldShow && hasInstallmentBadge;
      }

      // Show or hide the product card
      if (shouldShow) {
        card.closest(".col-xl-3").style.display = "block";
      } else {
        card.closest(".col-xl-3").style.display = "none";
      }
    });
  }

  // Example sort function
  function sortProducts(sortType) {
    const productsContainer = document.querySelector(
      ".products-container .row"
    );
    const productCards = Array.from(productsContainer.children);

    productCards.sort((a, b) => {
      const priceA = Number.parseInt(
        a.querySelector(".price").textContent.replace(/[^\d]/g, "")
      );
      const priceB = Number.parseInt(
        b.querySelector(".price").textContent.replace(/[^\d]/g, "")
      );

      switch (sortType) {
        case "ارزان ترین":
          return priceA - priceB;
        case "گران ترین":
          return priceB - priceA;
        case "جدید ترین":
          // You can implement date-based sorting here
          return 0;
        default:
          return 0;
      }
    });

    // Re-append sorted cards
    productCards.forEach((card) => {
      productsContainer.appendChild(card);
    });
  }

  // Smooth scrolling for better UX
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute("href"));
      if (target) {
        target.scrollIntoView({
          behavior: "smooth",
          block: "start",
        });
      }
    });
  });
});

// product
// 
  function addToCart() {
            // Add loading state
            const btn = document.querySelector('.add-to-cart-btn');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>در حال افزودن...';
            btn.disabled = true;
            
            // Simulate API call
            setTimeout(() => {
                btn.innerHTML = '<i class="fas fa-check me-2"></i>افزوده شد!';
                btn.style.background = 'linear-gradient(135deg, #28a745, #20c997)';
                
                // Show success message
                showNotification('محصول با موفقیت به سبد خرید افزوده شد!', 'success');
                
                // Reset button after 2 seconds
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.style.background = 'linear-gradient(135deg, #e74c3c, #c0392b)';
                    btn.disabled = false;
                }, 2000);
            }, 1500);
        }
        
        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
            notification.style.cssText = 'top: 20px; left: 20px; z-index: 9999; min-width: 300px;';
            notification.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            document.body.appendChild(notification);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 5000);
        }
        
        // Add smooth scrolling for internal links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Add hover effects to feature items
        document.querySelectorAll('.feature-item').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(5px)';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
            });
        });
        
        // Initialize tooltips if needed
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        