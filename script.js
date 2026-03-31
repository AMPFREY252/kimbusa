// Advanced Modern JavaScript for KIMBUSA Website
// Includes cutting-edge animations, interactions, and modern features

document.addEventListener('DOMContentLoaded', function() {
    
    // Contact Form Handling
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Show loading state
            const submitBtn = contactForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Sending...';
            submitBtn.disabled = true;
            
            // Get form data
            const formData = new FormData(contactForm);
            
            // Send via AJAX
            fetch(contactForm.action, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    showNotification('Message sent successfully! We will get back to you soon.', 'success');
                    contactForm.reset();
                } else {
                    // Show error message
                    showNotification(data.message || 'Failed to send message. Please try again.', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('An error occurred. Please try again.', 'error');
            })
            .finally(() => {
                // Restore button
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            });
        });
    }
    
    // Notification system
    function showNotification(message, type = 'info') {
        // Remove existing notifications
        const existing = document.querySelector('.notification');
        if (existing) {
            existing.remove();
        }
        
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.textContent = message;
        
        // Add styles
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            z-index: 10000;
            max-width: 400px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transform: translateX(100%);
            transition: transform 0.3s ease;
        `;
        
        // Set background color based on type
        switch(type) {
            case 'success':
                notification.style.backgroundColor = '#28a745';
                break;
            case 'error':
                notification.style.backgroundColor = '#dc3545';
                break;
            default:
                notification.style.backgroundColor = '#17a2b8';
        }
        
        // Add to page
        document.body.appendChild(notification);
        
        // Animate in
        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
        }, 100);
        
        // Remove after 5 seconds
        setTimeout(() => {
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 300);
        }, 5000);
    }
    
    // Modern Navigation with Glassmorphism Effects
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    const navbar = document.querySelector('.navbar');
    
    // Scroll-based navigation effects
    let lastScrollY = window.scrollY;
    window.addEventListener('scroll', () => {
        const currentScrollY = window.scrollY;
        
        if (currentScrollY > 100) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
        
        // Hide/show navbar on scroll
        if (currentScrollY > lastScrollY && currentScrollY > 300) {
            navbar.style.transform = 'translateY(-100%)';
        } else {
            navbar.style.transform = 'translateY(0)';
        }
        
        lastScrollY = currentScrollY;
    });
    
    // Mobile menu toggle
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            navToggle.classList.toggle('active');
            document.body.style.overflow = navMenu.classList.contains('active') ? 'hidden' : 'auto';
        });
    }
    
    // Active navigation link with smooth scroll
    const navLinks = document.querySelectorAll('.nav-link');
    const currentPage = window.location.pathname.split('/').pop() || 'index.html';
    
    navLinks.forEach(link => {
        if (link.getAttribute('href') === currentPage) {
            link.classList.add('active');
        }
        
        // Smooth scroll for anchor links
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href.startsWith('#')) {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
    
    // Advanced Scroll Animations with Intersection Observer
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const element = entry.target;
                const animation = element.dataset.animation || 'fadeIn';
                const delay = element.dataset.delay || '0';
                
                setTimeout(() => {
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                    element.classList.add('animate-in');
                }, parseFloat(delay) * 1000);
                
                observer.unobserve(element);
            }
        });
    }, observerOptions);
    
    // Observe elements for scroll animations
    const animateElements = document.querySelectorAll('.stat-card, .benefit-card, .vm-card, .district-card, .value-item, .timeline-item, .step, .payment-method, .faq-item, .leader-card, .event-card, .contact-method, .patron-card, .qualification-card, .social-card, .annual-event, .guideline-card, .district-rep, .faculty-rep, .leader-contact, .glass-card, .neuro-card');
    
    animateElements.forEach((element, index) => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(30px)';
        element.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
        element.dataset.delay = index * 0.1;
        observer.observe(element);
    });
    
    // Advanced Parallax Effects
    const parallaxElements = document.querySelectorAll('.hero, .page-header');
    
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const rate = scrolled * -0.5;
        
        parallaxElements.forEach(element => {
            const rect = element.getBoundingClientRect();
            if (rect.top < window.innerHeight && rect.bottom > 0) {
                element.style.transform = `translateY(${rate * 0.5}px)`;
            }
        });
    });
    
    // Modern Form Validation with Real-time Feedback
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        const inputs = form.querySelectorAll('input, textarea, select');
        
        inputs.forEach(input => {
            // Focus effects
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
                this.parentElement.querySelector('label')?.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
                this.parentElement.querySelector('label')?.classList.remove('focused');
                validateField(this);
            });
            
            // Real-time validation
            input.addEventListener('input', function() {
                validateField(this);
            });
            
            // Input animations
            input.addEventListener('focus', function() {
                this.style.transform = 'translateY(-2px)';
                this.style.boxShadow = '0 5px 15px rgba(46, 125, 50, 0.2)';
            });
            
            input.addEventListener('blur', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'none';
            });
        });
        
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (validateForm(form)) {
                submitForm(form);
            } else {
                shakeForm(form);
            }
        });
    });
    
    function validateField(field) {
        const value = field.value.trim();
        let isValid = true;
        let errorMessage = '';
        
        // Remove existing error
        const existingError = field.parentElement.querySelector('.error-message');
        if (existingError) {
            existingError.remove();
        }
        
        // Required field validation
        if (field.hasAttribute('required') && !value) {
            isValid = false;
            errorMessage = 'This field is required';
        }
        
        // Email validation
        if (field.type === 'email' && value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                isValid = false;
                errorMessage = 'Please enter a valid email address';
            }
        }
        
        // Phone validation
        if (field.type === 'tel' && value) {
            const phoneRegex = /^\+?[\d\s-]{10,}$/;
            if (!phoneRegex.test(value)) {
                isValid = false;
                errorMessage = 'Please enter a valid phone number';
            }
        }
        
        // Password validation
        if (field.type === 'password' && value) {
            if (value.length < 8) {
                isValid = false;
                errorMessage = 'Password must be at least 8 characters';
            }
        }
        
        // Show validation feedback
        if (!isValid) {
            field.style.borderColor = '#e74c3c';
            field.style.background = 'rgba(231, 76, 60, 0.05)';
            showError(field, errorMessage);
            field.classList.add('error');
        } else {
            field.style.borderColor = '#27ae60';
            field.style.background = 'rgba(39, 174, 96, 0.05)';
            field.classList.remove('error');
            field.classList.add('success');
            
            // Add success checkmark
            if (!field.parentElement.querySelector('.success-check')) {
                const checkmark = document.createElement('span');
                checkmark.className = 'success-check';
                checkmark.innerHTML = '✓';
                checkmark.style.cssText = `
                    position: absolute;
                    right: 15px;
                    top: 50%;
                    transform: translateY(-50%);
                    color: #27ae60;
                    font-weight: bold;
                    animation: fadeIn 0.3s ease;
                `;
                field.parentElement.style.position = 'relative';
                field.parentElement.appendChild(checkmark);
            }
        }
        
        return isValid;
    }
    
    function validateForm(form) {
        const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
        let isValid = true;
        
        inputs.forEach(input => {
            if (!validateField(input)) {
                isValid = false;
            }
        });
        
        return isValid;
    }
    
    function showError(field, message) {
        const errorElement = document.createElement('div');
        errorElement.className = 'error-message';
        errorElement.textContent = message;
        errorElement.style.cssText = `
            color: #e74c3c;
            font-size: 0.9rem;
            margin-top: 0.5rem;
            animation: slideInUp 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        `;
        
        const icon = document.createElement('span');
        icon.textContent = '⚠';
        icon.style.marginRight = '0.5rem';
        errorElement.insertBefore(icon, errorElement.firstChild);
        
        field.parentElement.appendChild(errorElement);
    }
    
    function shakeForm(form) {
        form.style.animation = 'shake 0.5s ease';
        setTimeout(() => {
            form.style.animation = '';
        }, 500);
    }
    
    function submitForm(form) {
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        // Show loading state
        submitBtn.innerHTML = '<span class="loading"></span> Processing...';
        submitBtn.disabled = true;
        submitBtn.style.transform = 'scale(0.95)';
        
        // Simulate form submission
        setTimeout(() => {
            showNotification('Form submitted successfully! We\'ll get back to you soon.', 'success');
            form.reset();
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            submitBtn.style.transform = 'scale(1)';
            
            // Reset field styles
            form.querySelectorAll('input, textarea, select').forEach(field => {
                field.style.borderColor = '';
                field.style.background = '';
                field.classList.remove('error', 'success');
                const checkmark = field.parentElement.querySelector('.success-check');
                if (checkmark) checkmark.remove();
            });
        }, 2000);
    }
    
    // Advanced Notification System
    function showNotification(message, type = 'info', duration = 5000) {
        // Remove existing notifications
        const existingNotifications = document.querySelectorAll('.notification');
        existingNotifications.forEach(notification => {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        });
        
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        
        // Add icon based on type
        let icon = '';
        let gradient = '';
        switch(type) {
            case 'success':
                icon = '✓';
                gradient = 'linear-gradient(135deg, #4facfe, #00f2fe)';
                break;
            case 'error':
                icon = '✗';
                gradient = 'linear-gradient(135deg, #f093fb, #f5576c)';
                break;
            case 'warning':
                icon = '⚠';
                gradient = 'linear-gradient(135deg, #43e97b, #38f9d7)';
                break;
            default:
                icon = 'ℹ';
                gradient = 'linear-gradient(135deg, var(--primary-blue), var(--primary-green))';
        }
        
        notification.style.cssText = `
            position: fixed;
            top: 100px;
            right: 20px;
            padding: 1rem 1.5rem;
            border-radius: 1rem;
            color: white;
            font-weight: 500;
            z-index: 1080;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            transform: translateX(400px);
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            display: flex;
            align-items: center;
            gap: 1rem;
            min-width: 300px;
            background: ${gradient};
            animation: slideInRight 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55) forwards;
        `;
        
        const iconElement = document.createElement('span');
        iconElement.className = 'notification-icon';
        iconElement.textContent = icon;
        iconElement.style.cssText = `
            font-size: 1.2rem;
            font-weight: bold;
        `;
        
        notification.appendChild(iconElement);
        notification.appendChild(document.createTextNode(message));
        
        document.body.appendChild(notification);
        
        // Auto remove after duration
        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, duration);
    }
    
    // Modern Scroll to Top Button with Smooth Animation
    const scrollToTopBtn = document.createElement('button');
    scrollToTopBtn.className = 'scroll-to-top';
    scrollToTopBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
    scrollToTopBtn.setAttribute('aria-label', 'Scroll to top');
    scrollToTopBtn.style.cssText = `
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--primary-blue), var(--primary-green));
        color: white;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        opacity: 0;
        visibility: hidden;
        transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        z-index: 1030;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        transform: scale(0.8);
    `;
    
    document.body.appendChild(scrollToTopBtn);
    
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            scrollToTopBtn.style.opacity = '1';
            scrollToTopBtn.style.visibility = 'visible';
            scrollToTopBtn.style.transform = 'scale(1)';
            scrollToTopBtn.style.animation = 'bounce 2s infinite';
        } else {
            scrollToTopBtn.style.opacity = '0';
            scrollToTopBtn.style.visibility = 'hidden';
            scrollToTopBtn.style.transform = 'scale(0.8)';
            scrollToTopBtn.style.animation = '';
        }
    });
    
    scrollToTopBtn.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
    
    // Enhanced Modal System with Advanced Animations
    const modals = document.querySelectorAll('.modal');
    
    modals.forEach(modal => {
        const closeBtn = modal.querySelector('.close');
        
        // Close modal when clicking close button
        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                closeModal(modal);
            });
        }
        
        // Close modal when clicking outside
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal(modal);
            }
        });
        
        // Close modal with Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal.classList.contains('show')) {
                closeModal(modal);
            }
        });
    });
    
    function openModal(modal) {
        modal.classList.add('show');
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        
        // Animate modal content
        const modalContent = modal.querySelector('.modal-content');
        if (modalContent) {
            modalContent.style.animation = 'zoomIn 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55)';
        }
    }
    
    function closeModal(modal) {
        modal.classList.remove('show');
        
        const modalContent = modal.querySelector('.modal-content');
        if (modalContent) {
            modalContent.style.animation = 'zoomOut 0.3s ease';
        }
        
        setTimeout(() => {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }, 300);
    }
    
    // Advanced FAQ Accordion with Smooth Animations
    const faqItems = document.querySelectorAll('.faq-item');
    
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        
        if (question) {
            question.addEventListener('click', () => {
                const isActive = item.classList.contains('active');
                const answer = item.querySelector('.faq-answer');
                
                // Close all other FAQs
                faqItems.forEach(otherItem => {
                    if (otherItem !== item) {
                        otherItem.classList.remove('active');
                        const otherAnswer = otherItem.querySelector('.faq-answer');
                        if (otherAnswer) {
                            otherAnswer.style.maxHeight = null;
                        }
                    }
                });
                
                // Toggle current FAQ
                item.classList.toggle('active');
                
                if (answer) {
                    if (!isActive) {
                        answer.style.maxHeight = answer.scrollHeight + 'px';
                        answer.style.transition = 'max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
                    } else {
                        answer.style.maxHeight = null;
                    }
                }
            });
        }
    });
    
    // Advanced Tab System with Smooth Transitions
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');
    
    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            const targetTab = button.getAttribute('data-tab');
            
            // Remove active class from all buttons and contents
            tabButtons.forEach(btn => {
                btn.classList.remove('active');
                btn.style.transform = 'scale(1)';
            });
            tabContents.forEach(content => {
                content.classList.remove('active');
                content.style.opacity = '0';
                content.style.transform = 'translateY(20px)';
            });
            
            // Add active class to clicked button
            button.classList.add('active');
            button.style.transform = 'scale(1.05)';
            
            // Show corresponding content
            const targetContent = document.querySelector(`[data-content="${targetTab}"]`);
            if (targetContent) {
                targetContent.classList.add('active');
                setTimeout(() => {
                    targetContent.style.opacity = '1';
                    targetContent.style.transform = 'translateY(0)';
                }, 50);
            }
        });
    });
    
    // Advanced Search Functionality with Debouncing
    const searchInputs = document.querySelectorAll('input[type="search"]');
    
    searchInputs.forEach(input => {
        let searchTimeout;
        
        input.addEventListener('input', (e) => {
            clearTimeout(searchTimeout);
            const query = e.target.value.toLowerCase().trim();
            
            searchTimeout = setTimeout(() => {
                performSearch(query);
            }, 300);
        });
        
        // Add search animation
        input.addEventListener('focus', function() {
            this.style.transform = 'scale(1.02)';
            this.style.boxShadow = '0 5px 15px rgba(46, 125, 50, 0.2)';
        });
        
        input.addEventListener('blur', function() {
            this.style.transform = 'scale(1)';
            this.style.boxShadow = 'none';
        });
    });
    
    function performSearch(query) {
        // Constitution search
        const constitutionContent = document.querySelector('.constitution-content');
        if (constitutionContent) {
            const articles = constitutionContent.querySelectorAll('.article-content');
            
            articles.forEach(article => {
                const text = article.textContent.toLowerCase();
                if (query === '' || text.includes(query)) {
                    article.style.display = 'block';
                    article.style.animation = 'fadeIn 0.4s ease';
                } else {
                    article.style.display = 'none';
                }
            });
        }
        
        // Event search
        const eventCards = document.querySelectorAll('.event-card');
        if (eventCards.length > 0) {
            eventCards.forEach(card => {
                const text = card.textContent.toLowerCase();
                if (query === '' || text.includes(query)) {
                    card.style.display = 'block';
                    card.style.animation = 'fadeIn 0.4s ease';
                } else {
                    card.style.display = 'none';
                }
            });
        }
        
        // Show search results count
        const visibleElements = document.querySelectorAll('.article-content:not([style*="display: none"]), .event-card:not([style*="display: none"])').length;
        if (query) {
            showNotification(`Found ${visibleElements} results for "${query}"`, 'info', 3000);
        }
    }
    
    // Advanced Calendar Functionality
    const calendarDays = document.querySelectorAll('.calendar-day');
    
    calendarDays.forEach(day => {
        day.addEventListener('click', () => {
            if (day.classList.contains('has-event')) {
                const date = day.textContent;
                day.style.animation = 'pulse 0.6s ease';
                showNotification(`Events on ${date}: Check the events list for details.`, 'info');
                
                setTimeout(() => {
                    day.style.animation = '';
                }, 600);
            }
        });
        
        // Add hover effect
        day.addEventListener('mouseenter', () => {
            if (day.classList.contains('has-event')) {
                day.style.transform = 'scale(1.1)';
                day.style.boxShadow = '0 5px 15px rgba(46, 125, 50, 0.3)';
            }
        });
        
        day.addEventListener('mouseleave', () => {
            day.style.transform = 'scale(1)';
            day.style.boxShadow = 'none';
        });
    });
    
    // Advanced Image Lazy Loading with Blur Effect
    const images = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                
                // Add blur effect
                img.style.filter = 'blur(10px)';
                img.style.transition = 'filter 0.6s ease';
                
                img.src = img.dataset.src;
                
                img.onload = () => {
                    img.style.filter = 'blur(0)';
                    img.classList.add('loaded');
                };
                
                imageObserver.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
    
    // Advanced Counter Animation with Easing
    const counters = document.querySelectorAll('.counter');
    
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const target = parseInt(counter.getAttribute('data-target'));
                const duration = 2000;
                const increment = target / (duration / 16);
                let current = 0;
                
                const updateCounter = () => {
                    current += increment;
                    if (current < target) {
                        counter.textContent = Math.ceil(current);
                        requestAnimationFrame(updateCounter);
                    } else {
                        counter.textContent = target;
                        counter.style.animation = 'pulse 0.6s ease';
                    }
                };
                
                updateCounter();
                counterObserver.unobserve(counter);
            }
        });
    });
    
    counters.forEach(counter => counterObserver.observe(counter));
    
    // Advanced Hover Effects for Cards
    const cards = document.querySelectorAll('.card, .stat-card, .benefit-card, .vm-card, .district-card, .value-item, .timeline-item, .step, .payment-method, .faq-item, .leader-card, .event-card, .contact-method, .glass-card, .neuro-card');
    
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-12px) scale(1.05)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
    
    // Advanced Loading States for Buttons
    const buttons = document.querySelectorAll('.btn');
    
    buttons.forEach(button => {
        button.addEventListener('click', function() {
            if (!this.classList.contains('no-loading')) {
                this.classList.add('loading');
                this.style.transform = 'scale(0.95)';
                
                setTimeout(() => {
                    this.classList.remove('loading');
                    this.style.transform = 'scale(1)';
                }, 2000);
            }
        });
    });
    
    // Advanced Keyboard Navigation
    document.addEventListener('keydown', (e) => {
        // Press '/' to focus search
        if (e.key === '/' && document.activeElement.tagName !== 'INPUT' && document.activeElement.tagName !== 'TEXTAREA') {
            e.preventDefault();
            const searchInput = document.querySelector('input[type="search"]');
            if (searchInput) {
                searchInput.focus();
                searchInput.style.animation = 'pulse 0.6s ease';
            }
        }
        
        // Press 'Escape' to close modals
        if (e.key === 'Escape') {
            modals.forEach(modal => {
                if (modal.classList.contains('show')) {
                    closeModal(modal);
                }
            });
        }
        
        // Press 'Ctrl+K' for command palette (if implemented)
        if (e.ctrlKey && e.key === 'k') {
            e.preventDefault();
            showNotification('Command palette coming soon!', 'info', 2000);
        }
    });
    
    // Advanced Touch Support for Mobile
    let touchStartX = 0;
    let touchStartY = 0;
    let touchEndX = 0;
    let touchEndY = 0;
    
    document.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].screenX;
        touchStartY = e.changedTouches[0].screenY;
    });
    
    document.addEventListener('touchend', (e) => {
        touchEndX = e.changedTouches[0].screenX;
        touchEndY = e.changedTouches[0].screenY;
        handleSwipe();
    });
    
    function handleSwipe() {
        const swipeThreshold = 50;
        const diffX = touchStartX - touchEndX;
        const diffY = touchStartY - touchEndY;
        
        if (Math.abs(diffX) > Math.abs(diffY) && Math.abs(diffX) > swipeThreshold) {
            // Horizontal swipe detected
            if (diffX > 0) {
                console.log('Swiped left');
                // Could be used for carousel navigation
            } else {
                console.log('Swiped right');
                // Could be used for carousel navigation
            }
        }
    }
    
    // Advanced Print Styles
    window.addEventListener('beforeprint', () => {
        document.body.classList.add('printing');
    });
    
    window.addEventListener('afterprint', () => {
        document.body.classList.remove('printing');
    });
    
    // Advanced Performance Monitoring
    if (window.performance) {
        window.addEventListener('load', () => {
            const perfData = performance.getEntriesByType('navigation')[0];
            console.log('Page Load Time:', perfData.loadEventEnd - perfData.fetchStart, 'ms');
        });
    }
    
    // Advanced Error Handling
    window.addEventListener('error', (e) => {
        console.error('JavaScript error:', e.error);
        showNotification('An error occurred. Please refresh the page.', 'error');
    });
    
    // Advanced Service Worker Registration (if available)
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js')
                .then(registration => {
                    console.log('SW registered: ', registration);
                })
                .catch(registrationError => {
                    console.log('SW registration failed: ', registrationError);
                });
        });
    }
    
    // Add CSS animations dynamically
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes slideOutRight {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(100px);
            }
        }
        
        @keyframes zoomOut {
            from {
                opacity: 1;
                transform: scale(1);
            }
            to {
                opacity: 0;
                transform: scale(0.8);
            }
        }
        
        .focused label {
            color: var(--primary-blue);
            transform: translateY(-2px);
            font-size: 0.9rem;
        }
        
        .error {
            border-color: #e74c3c !important;
            background: rgba(231, 76, 60, 0.05) !important;
        }
        
        .success {
            border-color: #27ae60 !important;
            background: rgba(39, 174, 96, 0.05) !important;
        }
        
        .success-check {
            animation: fadeIn 0.3s ease;
        }
        
        .animate-in {
            animation: fadeIn 0.6s ease forwards;
        }
        
        .loading {
            position: relative;
            color: transparent !important;
        }
        
        .loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 16px;
            height: 16px;
            margin: -8px 0 0 -8px;
            border: 2px solid currentColor;
            border-top: 2px solid transparent;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @media print {
            .printing .no-print {
                display: none !important;
            }
            
            .printing .print-only {
                display: block !important;
            }
        }
    `;
    document.head.appendChild(style);
    
    console.log('🚀 KIMBUSA Advanced Website - Modern JavaScript loaded successfully!');
});
