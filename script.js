document.addEventListener("DOMContentLoaded", () => {
    // Register GSAP plugins if needed (none strictly needed for basic tweens, but good practice)
    
    // Initial setup: hide elements to prevent FOUC (Flash of Unstyled Content) before animation
    gsap.set(".navbar .nav-links li", { opacity: 0, y: -20 });
    gsap.set(".logo", { opacity: 0, x: 20 }); // Since RTL, logo is on the right, x:20 moves it further right initially
    gsap.set(".header-action", { opacity: 0, x: -20 });
    
    gsap.set(".hero-subtitle", { opacity: 0, y: 30 });
    gsap.set(".hero-title .white-text", { opacity: 0, y: 30 });
    gsap.set(".hero-title .gold-text", { opacity: 0, y: 30 });
    gsap.set(".hero-description", { opacity: 0, y: 30 });
    gsap.set(".hero-buttons .btn", { opacity: 0, y: 30 });
    
    // Create a timeline for organized staggered animations
    const tl = gsap.timeline({ defaults: { ease: "power3.out" } });
    
    // Header Animation
    tl.to(".logo", { opacity: 1, x: 0, duration: 0.8 }, 0.2)
      .to(".header-action", { opacity: 1, x: 0, duration: 0.8 }, 0.2)
      .to(".navbar .nav-links li", { 
          opacity: 1, 
          y: 0, 
          duration: 0.6, 
          stagger: 0.1 
      }, 0.4);
      
    // Hero Content Animation
    tl.to(".hero-subtitle", { opacity: 1, y: 0, duration: 0.8 }, 0.8)
      .to(".hero-title .white-text", { opacity: 1, y: 0, duration: 0.8 }, 1.0)
      .to(".hero-title .gold-text", { opacity: 1, y: 0, duration: 0.8 }, 1.2)
      .to(".hero-description", { opacity: 1, y: 0, duration: 0.8 }, 1.4)
      .to(".hero-buttons .btn", { 
          opacity: 1, 
          y: 0, 
          duration: 0.8, 
          stagger: 0.2 
      }, 1.6);
      
    // Slight zoom effect on background image
    gsap.fromTo(".hero-bg", 
        { scale: 1.05 }, 
        { scale: 1, duration: 10, ease: "power1.out" }
    );
    
    // Mobile Menu Toggle
    const mobileMenuBtn = document.getElementById("mobile-menu-btn");
    const navLinks = document.getElementById("nav-links");
    
    if (mobileMenuBtn && navLinks) {
        mobileMenuBtn.addEventListener("click", () => {
            navLinks.classList.toggle("active");
            
            // Toggle hamburger to close icon (optional, just visual feedback)
            if (navLinks.classList.contains("active")) {
                gsap.to(".menu-toggle", { rotation: 90, duration: 0.3 });
            } else {
                gsap.to(".menu-toggle", { rotation: 0, duration: 0.3 });
            }
        });
        
        // Close menu when clicking a link
        const links = navLinks.querySelectorAll("a");
        links.forEach(link => {
            link.addEventListener("click", () => {
                navLinks.classList.remove("active");
                gsap.to(".menu-toggle", { rotation: 0, duration: 0.3 });
            });
        });
    }

    // Register ScrollTrigger
    gsap.registerPlugin(ScrollTrigger);

    // About Section Animation
    if (document.querySelector(".about")) {
        const aboutTl = gsap.timeline({
            scrollTrigger: {
                trigger: ".about",
                start: "top 80%",
            }
        });

        aboutTl.from(".about .section-subtitle", { opacity: 0, y: 20, duration: 0.6 })
               .from(".about .section-title", { opacity: 0, y: 20, duration: 0.6 }, "-=0.4")
               .from(".about-description", { opacity: 0, y: 20, duration: 0.6 }, "-=0.4")
               .from(".feature-item", { opacity: 0, y: 30, duration: 0.6, stagger: 0.15 }, "-=0.4")
               .from(".about-image-wrapper", { opacity: 0, x: -30, duration: 0.8 }, "-=0.6");
    }

    // Testimonials Swiper
    if (document.querySelector(".testimonials-slider")) {
        new Swiper('.testimonials-slider', {
            slidesPerView: 1,
            spaceBetween: 20,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            breakpoints: {
                768: {
                    slidesPerView: 2,
                    spaceBetween: 30,
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 30,
                },
            }
        });
    }

    // Services Section Animation
    if (document.querySelector(".services")) {
        const servicesTl = gsap.timeline({
            scrollTrigger: {
                trigger: ".services",
                start: "top 80%",
            }
        });

        servicesTl.from(".services .section-subtitle", { opacity: 0, y: 20, duration: 0.6 })
                  .from(".services .section-title", { opacity: 0, y: 20, duration: 0.6 }, "-=0.4")
                  .from(".service-card", { opacity: 0, y: 40, duration: 0.6, stagger: 0.1 }, "-=0.4");
    }

    // Coverage Section Animation
    if (document.querySelector(".coverage")) {
        const coverageTl = gsap.timeline({
            scrollTrigger: {
                trigger: ".coverage",
                start: "top 80%",
            }
        });

        coverageTl.from(".coverage .section-subtitle", { opacity: 0, y: 20, duration: 0.6 })
                  .from(".coverage .section-title", { opacity: 0, y: 20, duration: 0.6 }, "-=0.4")
                  .from(".coverage .about-description", { opacity: 0, y: 20, duration: 0.6 }, "-=0.4")
                  .from(".zone-item", { opacity: 0, x: 30, duration: 0.6, stagger: 0.15 }, "-=0.4")
                  .from(".coverage .about-image-wrapper", { opacity: 0, x: -30, duration: 0.8 }, "-=0.6");
    }

    // Testimonials Section Animation
    if (document.querySelector(".testimonials")) {
        const testimonialsTl = gsap.timeline({
            scrollTrigger: {
                trigger: ".testimonials",
                start: "top 80%",
            }
        });

        testimonialsTl.from(".testimonials-header", { opacity: 0, y: 30, duration: 0.6 })
                      .from(".testimonials-slider", { opacity: 0, y: 40, duration: 0.8 }, "-=0.3");
    }

    // Contact Section Animation
    if (document.querySelector(".contact")) {
        const contactTl = gsap.timeline({
            scrollTrigger: {
                trigger: ".contact",
                start: "top 80%",
            }
        });

        contactTl.from(".contact-title", { opacity: 0, y: 30, duration: 0.6 })
                 .from(".contact-description", { opacity: 0, y: 20, duration: 0.6 }, "-=0.4")
                 .from(".contact-btn", { opacity: 0, scale: 0.9, duration: 0.5 }, "-=0.2")
                 .from(".contact-pill", { opacity: 0, y: 20, duration: 0.5, stagger: 0.1 }, "-=0.2");
    }

    // Footer Animation
    if (document.querySelector(".footer")) {
        const footerTl = gsap.timeline({
            scrollTrigger: {
                trigger: ".footer",
                start: "top 90%",
            }
        });

        footerTl.from(".footer-col", { opacity: 0, y: 30, duration: 0.6, stagger: 0.1 })
                .from(".footer-bottom", { opacity: 0, duration: 0.6 }, "-=0.3");
    }
});
