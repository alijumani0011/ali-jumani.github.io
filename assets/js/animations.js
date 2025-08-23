document.addEventListener('DOMContentLoaded', function() {
    // Animate elements on scroll
    const animateOnScroll = function() {
        const elements = document.querySelectorAll('.animate-on-scroll');
        
        elements.forEach(element => {
            const elementPosition = element.getBoundingClientRect().top;
            const windowHeight = window.innerHeight;
            
            if (elementPosition < windowHeight - 100) {
                element.classList.add('animated');
            }
        });
    };
    
    // Initialize on load
    animateOnScroll();
    
    // Add scroll event listener
    window.addEventListener('scroll', animateOnScroll);
    
    // Back to top button
    const backToTopButton = document.getElementById('back-to-top');
    
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            backToTopButton.style.display = 'block';
        } else {
            backToTopButton.style.display = 'none';
        }
    });
    
    backToTopButton.addEventListener('click', function(e) {
        e.preventDefault();
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
    
    // GSAP animations
    gsap.from(".navbar-brand", {
        duration: 1,
        x: -50,
        opacity: 0,
        ease: "power2.out"
    });
    
    gsap.from(".navbar-nav li", {
        duration: 1,
        x: 50,
        opacity: 0,
        stagger: 0.1,
        ease: "power2.out",
        delay: 0.5
    });
    
    // Form submission animation
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitButton = this.querySelector('button[type="submit"]');
            submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Sending...';
            submitButton.disabled = true;
            
            // Simulate form submission (replace with actual AJAX call)
            setTimeout(() => {
                submitButton.innerHTML = 'Message Sent!';
                submitButton.classList.remove('btn-primary');
                submitButton.classList.add('btn-success');
                
                // Reset form
                setTimeout(() => {
                    this.reset();
                    submitButton.innerHTML = 'Send Message';
                    submitButton.classList.remove('btn-success');
                    submitButton.classList.add('btn-primary');
                    submitButton.disabled = false;
                    
                    // Show success message
                    const alert = document.createElement('div');
                    alert.className = 'alert alert-success mt-3';
                    alert.textContent = 'Your message has been sent successfully!';
                    this.appendChild(alert);
                    
                    setTimeout(() => {
                        alert.remove();
                    }, 5000);
                }, 2000);
            }, 1500);
        });
    }
});