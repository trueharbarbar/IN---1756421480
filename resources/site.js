// Wait for the DOM to be fully loaded before executing scripts
document.addEventListener('DOMContentLoaded', function() {
    // --- Cookie Consent Logic ---
    const cookieBanner = document.getElementById('cookie-banner');
    const acceptAllBtn = document.getElementById('accept-all-cookies');
    const customizeBtn = document.getElementById('customize-cookies');
    const cookieModal = document.getElementById('cookie-modal');
    const saveCookieBtn = document.getElementById('save-cookie-preferences');
    const analyticalCheckbox = document.getElementById('analytical-cookies');
    const marketingCheckbox = document.getElementById('marketing-cookies');

    // Function to set cookie preferences in localStorage
    function setCookiePreferences(preferences) {
        if (typeof localStorage !== 'undefined') {
            localStorage.setItem('cookieConsent', JSON.stringify(preferences));
        }
    }

    // Function to get cookie preferences from localStorage
    function getCookiePreferences() {
        if (typeof localStorage !== 'undefined') {
            const consent = localStorage.getItem('cookieConsent');
            return consent ? JSON.parse(consent) : null;
        }
        return null;
    }

    // Function to show the cookie banner
    function showCookieBanner() {
        if (cookieBanner) {
            cookieBanner.style.display = 'block';
        }
    }

    // Function to hide the cookie banner
    function hideCookieBanner() {
        if (cookieBanner) {
            cookieBanner.style.display = 'none';
        }
    }

    // Function to show the cookie modal
    function showCookieModal() {
        if (cookieModal) {
            cookieModal.style.display = 'flex';
            // Load current preferences into modal checkboxes
            const preferences = getCookiePreferences();
            if (preferences) {
                if (analyticalCheckbox) analyticalCheckbox.checked = preferences.analytical;
                if (marketingCheckbox) marketingCheckbox.checked = preferences.marketing;
            }
        }
    }

    // Function to hide the cookie modal
    function hideCookieModal() {
        if (cookieModal) {
            cookieModal.style.display = 'none';
        }
    }

    // Check if consent has been given previously
    const userConsent = getCookiePreferences();
    if (!userConsent) {
        showCookieBanner();
    }

    // Event listener for 'Accept All' button
    if (acceptAllBtn) {
        acceptAllBtn.addEventListener('click', function() {
            const preferences = {
                mandatory: true,
                analytical: true,
                marketing: true
            };
            setCookiePreferences(preferences);
            hideCookieBanner();
            hideCookieModal(); // Ensure modal is hidden if it was open
        });
    }

    // Event listener for 'Customize' button
    if (customizeBtn) {
        customizeBtn.addEventListener('click', function() {
            showCookieModal();
            // Note: Banner remains visible when modal is open, as per requirements
        });
    }

    // Event listener for 'Save Selection' button in the modal
    if (saveCookieBtn) {
        saveCookieBtn.addEventListener('click', function() {
            const preferences = {
                mandatory: true, // Mandatory cookies are always active
                analytical: analyticalCheckbox ? analyticalCheckbox.checked : false,
                marketing: marketingCheckbox ? marketingCheckbox.checked : false
            };
            setCookiePreferences(preferences);
            hideCookieModal();
            hideCookieBanner(); // Hide banner after saving selection
        });
    }

    // Close modal if clicking outside (optional, but good UX)
    if (cookieModal) {
        cookieModal.addEventListener('click', function(event) {
            if (event.target === cookieModal) {
                hideCookieModal();
            }
        });
    }

    // --- Form Logic and Validation ---
    const serviceForm = document.getElementById('serviceForm');
    const selectPlanButtons = document.querySelectorAll('.select-plan-btn');
    const selectedServiceInput = document.getElementById('selectedServiceInput');

    // Set selected service when a plan button is clicked
    if (selectPlanButtons.length > 0 && selectedServiceInput) {
        selectPlanButtons.forEach(button => {
            button.addEventListener('click', function() {
                const serviceName = this.closest('.pricing-card').getAttribute('data-service-name');
                selectedServiceInput.value = serviceName;
                // Optionally scroll to the form after selection
                if (serviceForm) {
                    serviceForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        });
    }

    // Client-side form validation
    if (serviceForm) {
        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');
        const phoneInput = document.getElementById('phone');
        const projectDetailsInput = document.getElementById('project-details');

        function validateField(inputElement, errorMessageElement, validationFn, exampleText) {
            if (!inputElement || !errorMessageElement) return;

            const value = inputElement.value.trim();
            if (!validationFn(value)) {
                errorMessageElement.textContent = `कृपया एक वैध ${inputElement.previousElementSibling.textContent.toLowerCase().replace(':', '')} दर्ज करें। ${exampleText ? `उदाहरण: ${exampleText}` : ''}`;
                errorMessageElement.style.display = 'block';
                inputElement.classList.add('is-invalid');
                return false;
            } else {
                errorMessageElement.textContent = '';
                errorMessageElement.style.display = 'none';
                inputElement.classList.remove('is-invalid');
                return true;
            }
        }

        const validateName = (name) => name.length >= 2;
        const validateEmail = (email) => /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(email);
        const validatePhone = (phone) => /^\+?[0-9]{10,15}$/.test(phone);
        const validateProjectDetails = (details) => details.length >= 20;

        // Add blur event listeners for real-time validation feedback
        if (nameInput) nameInput.addEventListener('blur', () => validateField(nameInput, document.getElementById('name-error'), validateName, 'आर्यन शर्मा'));
        if (emailInput) emailInput.addEventListener('blur', () => validateField(emailInput, document.getElementById('email-error'), validateEmail, 'your.email@example.com'));
        if (phoneInput) phoneInput.addEventListener('blur', () => validateField(phoneInput, document.getElementById('phone-error'), validatePhone, '+91 9876543210'));
        if (projectDetailsInput) projectDetailsInput.addEventListener('blur', () => validateField(projectDetailsInput, document.getElementById('project-details-error'), validateProjectDetails, 'मुझे एक रोमांचक मैच3 गेम चाहिए जिसमें 50 स्तर हों...'));

        serviceForm.addEventListener('submit', function(event) {
            let isValid = true;

            // Validate all fields on submit
            if (!validateField(nameInput, document.getElementById('name-error'), validateName, 'आर्यन शर्मा')) isValid = false;
            if (!validateField(emailInput, document.getElementById('email-error'), validateEmail, 'your.email@example.com')) isValid = false;
            if (!validateField(phoneInput, document.getElementById('phone-error'), validatePhone, '+91 9876543210')) isValid = false;
            if (!validateField(projectDetailsInput, document.getElementById('project-details-error'), validateProjectDetails, 'मुझे एक रोमांचक मैच3 गेम चाहिए जिसमें 50 स्तर हों...')) isValid = false;

            if (!isValid) {
                event.preventDefault(); // Prevent form submission if validation fails
            }
        });
    }
});