// ========================================
// HOVEDFUNKTIONALITET
// ========================================

document.addEventListener('DOMContentLoaded', function() {
    // Initialiser alle funktioner
    initNavbar();
    initSmoothScroll();
    initSkillBars();
    initBackToTop();
    initFormValidation();
    initAnimations();
});

// ========================================
// NAVIGATION & MOBILE MENU
// ========================================

function initNavbar() {
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    const navLinks = document.querySelectorAll('.nav-link');
    const navbar = document.querySelector('.navbar');

    // Toggle mobile menu
    if (hamburger) {
        hamburger.addEventListener('click', function() {
            hamburger.classList.toggle('active');
            navMenu.classList.toggle('active');
        });
    }

    // Luk menu når der klikkes på et link
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (hamburger && navMenu) {
                hamburger.classList.remove('active');
                navMenu.classList.remove('active');
            }
        });
    });

    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Highlight active nav link baseret på scroll position
    window.addEventListener('scroll', highlightNavLink);
}

function highlightNavLink() {
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link');
    
    let current = '';
    
    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.clientHeight;
        
        if (window.scrollY >= (sectionTop - 100)) {
            current = section.getAttribute('id');
        }
    });
    
    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href').substring(1) === current) {
            link.classList.add('active');
        }
    });
}

// ========================================
// SMOOTH SCROLL
// ========================================

function initSmoothScroll() {
    const links = document.querySelectorAll('a[href^="#"]');
    
    links.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetSection = document.querySelector(targetId);
            
            if (targetSection) {
                const navbarHeight = document.querySelector('.navbar').offsetHeight;
                const targetPosition = targetSection.offsetTop - navbarHeight;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
}

// ========================================
// SKILL BARS ANIMATION
// ========================================

function initSkillBars() {
    const skillBars = document.querySelectorAll('.skill-progress');
    let animated = false;

    function animateSkills() {
        const skillsSection = document.querySelector('.skills');
        if (!skillsSection) return;
        
        const skillsSectionTop = skillsSection.offsetTop;
        const skillsSectionHeight = skillsSection.clientHeight;
        const windowHeight = window.innerHeight;
        
        // Tjek om skills section er synlig
        if (window.scrollY + windowHeight > skillsSectionTop + 100 && !animated) {
            skillBars.forEach(bar => {
                const progress = bar.getAttribute('data-progress');
                bar.style.width = progress + '%';
            });
            animated = true;
        }
    }

    // Kør animation ved scroll
    window.addEventListener('scroll', animateSkills);
    
    // Kør også ved page load hvis section er synlig
    animateSkills();
}

// ========================================
// BACK TO TOP BUTTON
// ========================================

function initBackToTop() {
    const backToTopBtn = document.getElementById('backToTop');
    
    if (!backToTopBtn) return;

    // Vis/skjul knap baseret på scroll position
    window.addEventListener('scroll', function() {
        if (window.scrollY > 300) {
            backToTopBtn.classList.add('visible');
        } else {
            backToTopBtn.classList.remove('visible');
        }
    });

    // Scroll til toppen ved klik
    backToTopBtn.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

// ========================================
// FORM VALIDATION & SUBMISSION
// ========================================

function initFormValidation() {
    const contactForm = document.getElementById('contactForm');
    
    if (!contactForm) return;

    contactForm.addEventListener('submit', function(e) {
        // Valider form før submission
        if (!validateForm(contactForm)) {
            e.preventDefault();
            return false;
        }
        
        // Hvis validering går godt, vis loading state
        const submitBtn = contactForm.querySelector('.btn-submit');
        if (submitBtn) {
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sender...';
            submitBtn.disabled = true;
        }
    });

    // Real-time validation
    const inputs = contactForm.querySelectorAll('input, textarea');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
        
        input.addEventListener('input', function() {
            // Fjern error state når bruger begynder at rette
            if (this.classList.contains('error')) {
                this.classList.remove('error');
                const errorMsg = this.parentElement.querySelector('.error-message');
                if (errorMsg) {
                    errorMsg.remove();
                }
            }
        });
    });
}

function validateForm(form) {
    let isValid = true;
    const inputs = form.querySelectorAll('input[required], textarea[required]');
    
    inputs.forEach(input => {
        if (!validateField(input)) {
            isValid = false;
        }
    });
    
    return isValid;
}

function validateField(field) {
    const value = field.value.trim();
    const fieldName = field.getAttribute('name');
    let errorMessage = '';
    
    // Fjern eksisterende error messages
    const existingError = field.parentElement.querySelector('.error-message');
    if (existingError) {
        existingError.remove();
    }
    field.classList.remove('error');
    
    // Valider baseret på felt type
    if (value === '') {
        errorMessage = 'Dette felt er påkrævet';
    } else if (fieldName === 'email') {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
            errorMessage = 'Indtast en gyldig email adresse';
        }
    } else if (fieldName === 'name' && value.length < 2) {
        errorMessage = 'Navn skal være mindst 2 tegn';
    } else if (fieldName === 'message' && value.length < 10) {
        errorMessage = 'Besked skal være mindst 10 tegn';
    }
    
    // Vis error hvis der er en
    if (errorMessage) {
        field.classList.add('error');
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.textContent = errorMessage;
        errorDiv.style.color = '#ff4757';
        errorDiv.style.fontSize = '0.85rem';
        errorDiv.style.marginTop = '0.3rem';
        field.parentElement.appendChild(errorDiv);
        return false;
    }
    
    return true;
}

// ========================================
// SCROLL ANIMATIONS
// ========================================

function initAnimations() {
    // Intersection Observer til at animere elementer når de kommer i view
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observér alle elementer der skal animeres
    const animateElements = document.querySelectorAll(
        '.skill-item, .project-card, .about-text, .contact-item'
    );
    
    animateElements.forEach(element => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(30px)';
        element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(element);
    });
}

// Tilføj CSS for animation
const style = document.createElement('style');
style.textContent = `
    .animate-in {
        opacity: 1 !important;
        transform: translateY(0) !important;
    }
    
    input.error,
    textarea.error {
        border-color: #ff4757 !important;
        box-shadow: 0 0 10px rgba(255, 71, 87, 0.2) !important;
    }
`;
document.head.appendChild(style);

// ========================================
// UTILITY FUNKTIONER
// ========================================

// Debounce function til scroll events
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Check hvis element er i viewport
function isInViewport(element) {
    const rect = element.getBoundingClientRect();
    return (
        rect.top >= 0 &&
        rect.left >= 0 &&
        rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
        rect.right <= (window.innerWidth || document.documentElement.clientWidth)
    );
}

// ========================================
// PERFORMANCE OPTIMERING
// ========================================

// Lazy load billeder
if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                if (img.dataset.src) {
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                    observer.unobserve(img);
                }
            }
        });
    });

    // Observér alle billeder med data-src attribut
    document.querySelectorAll('img[data-src]').forEach(img => {
        imageObserver.observe(img);
    });
}

// ========================================
// KONSOL BESKED
// ========================================

console.log('%c👋 Hej developer!', 'font-size: 20px; font-weight: bold; color: #00d4ff;');
console.log('%cDenne portfolio er lavet af Luudi_110', 'font-size: 14px; color: #b8c1ec;');
console.log('%cInteresseret i at samarbejde? Kontakt mig!', 'font-size: 14px; color: #00d4ff;');
