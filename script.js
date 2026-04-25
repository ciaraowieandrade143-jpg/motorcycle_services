// TAB NAVIGATION
function showTab(tabName) {
    // Hide all tab content
    const tabs = document.querySelectorAll('.tab-content');
    tabs.forEach(tab => {
        tab.classList.remove('active');
    });

    // Remove active class from all nav tabs
    const navTabs = document.querySelectorAll('.nav-tab');
    navTabs.forEach(tab => {
        tab.classList.remove('active');
    });

    // Show selected tab
    const selectedTab = document.getElementById(tabName);
    if (selectedTab) {
        selectedTab.classList.add('active');
    }

    // Mark nav tab as active
    const activeNavTab = document.querySelector(`[data-tab="${tabName}"]`);
    if (activeNavTab) {
        activeNavTab.classList.add('active');
    }

    // Close mobile menu
    const navLinks = document.querySelector('.nav-links');
    if (navLinks) {
        navLinks.classList.remove('active');
    }
}

// NAVIGATION EVENT LISTENERS
document.addEventListener('DOMContentLoaded', () => {
    // Tab click events
    const navTabs = document.querySelectorAll('.nav-tab');
    navTabs.forEach(tab => {
        tab.addEventListener('click', (e) => {
            e.preventDefault();
            const tabName = tab.getAttribute('data-tab');
            showTab(tabName);
        });
    });

    // Hamburger menu
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');

    if (hamburger) {
        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });
    }

    // Close menu when clicking on a link
    const navLinks_items = document.querySelectorAll('.nav-links a');
    navLinks_items.forEach(link => {
        link.addEventListener('click', () => {
            navLinks.classList.remove('active');
        });
    });
});

// BOOKING MODAL
function openBookingForm(serviceName, price) {
    const modal = document.getElementById('bookingModal');
    document.getElementById('serviceName').value = serviceName;
    document.getElementById('servicePrice').value = price;
    document.getElementById('serviceDisplay').value = serviceName + ' - $' + price;
    document.getElementById('bookingMessage').textContent = '';
    modal.style.display = 'block';
}

function closeBookingForm() {
    const modal = document.getElementById('bookingModal');
    modal.style.display = 'none';
}

window.addEventListener('click', (event) => {
    const modal = document.getElementById('bookingModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
});

// SUBMIT BOOKING FORM
function submitBooking(e) {
    e.preventDefault();
    
    const bookingMessage = document.getElementById('bookingMessage');
    const formData = new FormData(document.getElementById('bookingForm'));
    
    // Collect form data
    const data = {
        serviceName: document.getElementById('serviceName').value,
        servicePrice: document.getElementById('servicePrice').value,
        customerName: document.getElementById('customerName').value,
        customerEmail: document.getElementById('customerEmail').value,
        customerPhone: document.getElementById('customerPhone').value,
        motorcycleModel: document.getElementById('motorcycleModel').value,
        bookingDate: document.getElementById('bookingDate').value,
        bookingNotes: document.getElementById('bookingNotes').value
    };
    
    // Send to PHP backend
    fetch('api/booking.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            bookingMessage.className = 'form-message success';
            bookingMessage.textContent = 'Booking confirmed! We will contact you soon.';
            document.getElementById('bookingForm').reset();
            setTimeout(() => {
                closeBookingForm();
            }, 2000);
        } else {
            bookingMessage.className = 'form-message error';
            bookingMessage.textContent = 'Error: ' + (result.message || 'Failed to submit booking');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        bookingMessage.className = 'form-message error';
        bookingMessage.textContent = 'Error submitting booking. Please try again.';
    });
}

// CONTACT FORM SUBMISSION
function submitContactForm(e) {
    e.preventDefault();
    
    const formMessage = document.getElementById('formMessage');
    const form = e.target;
    const formData = new FormData(form);
    
    const data = {
        name: form.querySelector('input[type="text"]').value,
        email: form.querySelector('input[type="email"]').value,
        subject: form.querySelectorAll('input[type="text"]')[1].value,
        message: form.querySelector('textarea').value
    };
    
    // Send to PHP backend
    fetch('api/contact.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            formMessage.className = 'form-message success';
            formMessage.textContent = 'Message sent successfully! We will get back to you soon.';
            form.reset();
            setTimeout(() => {
                formMessage.textContent = '';
            }, 5000);
        } else {
            formMessage.className = 'form-message error';
            formMessage.textContent = 'Error: ' + (result.message || 'Failed to send message');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        formMessage.className = 'form-message error';
        formMessage.textContent = 'Error sending message. Please try again.';
    });
}

// SMOOTH SCROLL
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href !== '#') {
            e.preventDefault();
            const target = document.querySelector(href);
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        }
    });
});

// ANIMATIONS ON SCROLL
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Observe feature cards and service cards
document.querySelectorAll('.feature-card, .service-card').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(20px)';
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(el);
});

// DATE PICKER MIN DATE (Today)
const dateInput = document.getElementById('bookingDate');
if (dateInput) {
    const today = new Date().toISOString().split('T')[0];
    dateInput.min = today;
}