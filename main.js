// Sticky Navbar on Scroll
window.onscroll = function() {
    var navbar = document.getElementById("navbar");
    if (window.pageYOffset > 50) {
        navbar.style.background = "rgba(255, 255, 255, 0.9)";
        navbar.style.padding = "0.8rem 5%";
        navbar.style.boxShadow = "0 4px 6px -1px rgba(0, 0, 0, 0.1)";
    } else {
        navbar.style.background = "rgba(255, 255, 255, 0.7)";
        navbar.style.padding = "0 5%";
        navbar.style.boxShadow = "none";
    }
}

// Simple Scroll Reveal Effect
document.addEventListener("DOMContentLoaded", function() {
    const cards = document.querySelectorAll('.card, .testimonial-card');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });

    cards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'all 0.6s ease-out';
        observer.observe(card);
    });
});
