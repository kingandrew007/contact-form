/**
 * Premium Contact Form - Phase 4: UI Feedback & UX Refinement
 * Includes: Toast system, enhanced loading states, and cleanup logic.
 */

document.addEventListener('DOMContentLoaded', () => {
    const contactForm = document.getElementById('contactForm');
    const submitBtn = document.getElementById('submitBtn');
    const retryWrapper = document.getElementById('retryWrapper');
    const retryBtn = document.getElementById('retryBtn');
    const errorText = document.getElementById('errorText');
    const phoneInput = document.getElementById('phoneNumber');
    const phoneLabel = document.getElementById('phoneLabel');
    const fullNameInput = document.getElementById('fullName');
    const emailInput = document.getElementById('email');
    const messageInput = document.getElementById('message');
    const toastContainer = document.getElementById('toastContainer');
    const successModal = document.getElementById('successModal');
    const modalContent = document.getElementById('modalContent');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const displayName = document.getElementById('display-name');
    const displayEmail = document.getElementById('display-email');
    const displayPhone = document.getElementById('display-phone');
    const displayMessage = document.getElementById('display-message');

    // --- 1. PHONE INPUT SYSTEM ---
    const iti = window.intlTelInput(phoneInput, {
        initialCountry: "auto",
        geoIpLookup: callback => {
            fetch("https://ipapi.co/json")
                .then(res => res.json())
                .then(data => callback(data.country_code))
                .catch(() => callback("us"));
        },
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
        separateDialCode: true,
        showSelectedDialCode: true,
        allowDropdown: true,
        autoPlaceholder: "aggressive",
        formatOnDisplay: true,
        countrySearch: true,
        preferredCountries: ["in", "us", "gb", "ae"],
    });

    const updatePhoneLabel = () => {
        if (phoneInput.value.trim() !== "" || document.activeElement === phoneInput) {
            phoneLabel.classList.add('iti-active-label');
            phoneLabel.classList.remove('opacity-0', 'translate-y-2');
        } else {
            phoneLabel.classList.remove('iti-active-label');
            phoneLabel.classList.add('opacity-0', 'translate-y-2');
        }
    };

    phoneInput.addEventListener('focus', updatePhoneLabel);
    phoneInput.addEventListener('blur', updatePhoneLabel);
    phoneInput.addEventListener('input', updatePhoneLabel);

    // --- 2. PREMIUM TOAST SYSTEM ---
    const showToast = (message, type = 'success') => {
        const toast = document.createElement('div');
        const colorClass = type === 'success' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-rose-50 text-rose-800 border-rose-200';
        const icon = type === 'success' 
            ? '<svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>'
            : '<svg class="w-5 h-5 text-rose-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>';

        toast.className = `flex items-center p-4 min-w-[300px] rounded-2xl border shadow-xl transition-all duration-500 transform translate-y-8 opacity-0 pointer-events-auto ${colorClass}`;
        toast.innerHTML = `
            <div class="mr-3">${icon}</div>
            <div class="text-sm font-medium mr-4">${message}</div>
            <button class="ml-auto text-current opacity-50 hover:opacity-100">&times;</button>
        `;

        toastContainer.appendChild(toast);

        // Animate in
        requestAnimationFrame(() => {
            toast.classList.remove('translate-y-8', 'opacity-0');
        });

        // Close logic
        const closeToast = () => {
            toast.classList.add('translate-y-[-12px]', 'opacity-0');
            setTimeout(() => toast.remove(), 500);
        };

        toast.querySelector('button').onclick = closeToast;
        setTimeout(closeToast, 4000);
    };

    // --- 3. ENHANCED LOADING STATE ---
    const setLoading = (loading) => {
        if (loading) {
            submitBtn.disabled = true;
            submitBtn.dataset.original = submitBtn.innerHTML;
            submitBtn.innerHTML = `
                <div class="flex items-center justify-center">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Submitting...
                </div>
            `;
            submitBtn.classList.add('opacity-80', 'cursor-not-allowed');
            retryWrapper.classList.add('hidden');
        } else {
            submitBtn.disabled = false;
            submitBtn.innerHTML = submitBtn.dataset.original || 'Send Message';
            submitBtn.classList.remove('opacity-80', 'cursor-not-allowed');
        }
    };

    // --- 4. CACHING & PERSISTENCE ---
    const CACHE_KEY = 'contact_form_data';
    const loadFromCache = () => {
        const cachedData = localStorage.getItem(CACHE_KEY);
        if (cachedData) {
            const data = JSON.parse(cachedData);
            fullNameInput.value = data.fullName || '';
            emailInput.value = data.email || '';
            phoneInput.value = data.phone || '';
            messageInput.value = data.message || '';
            if (data.country) iti.setCountry(data.country);
            updatePhoneLabel();
        }
    };
    loadFromCache();

    const saveToCache = () => {
        localStorage.setItem(CACHE_KEY, JSON.stringify({
            fullName: fullNameInput.value,
            email: emailInput.value,
            phone: phoneInput.value,
            country: iti.getSelectedCountryData().iso2,
            message: messageInput.value
        }));
    };
    [fullNameInput, emailInput, phoneInput, messageInput].forEach(el => el.addEventListener('input', saveToCache));

    // --- 5. SUBMISSION ENGINE ---
    const submitForm = async (isAutoRetry = false) => {
        setLoading(true);
        const formData = new FormData(contactForm);
        const countryData = iti.getSelectedCountryData();
        
        formData.append('phone_raw', phoneInput.value);
        formData.append('dial_code', countryData.dialCode);
        formData.append('country_iso', countryData.iso2);
        formData.append('name', fullNameInput.value); // Backend alias
        
        try {
            const response = await fetch('php/submit.php', {
                method: 'POST',
                body: formData
            });

            if (!response.ok) throw new Error('HTTP Status: ' + response.status);

            const result = await response.json();

            if (result.status === 'success') {
                // POPULATE MODAL
                displayName.innerText = fullNameInput.value;
                displayEmail.innerText = emailInput.value;
                displayPhone.innerText = phoneInput.value;
                displayMessage.innerText = messageInput.value.substring(0, 100) + (messageInput.value.length > 100 ? '...' : '');

                // SHOW MODAL
                successModal.classList.remove('hidden');
                successModal.classList.add('flex');
                setTimeout(() => {
                    modalContent.classList.remove('scale-95', 'opacity-0');
                    modalContent.classList.add('scale-100', 'opacity-100');
                }, 10);

                showToast(result.message || "Thank you! Your message has been submitted successfully.", 'success');
                
                // CLEANUP
                localStorage.removeItem(CACHE_KEY);
                contactForm.reset();
                iti.setCountry(countryData.iso2); // Reset to last successful or auto
                updatePhoneLabel();
            } else {
                showToast(result.message || 'Something went wrong. Please try again.', 'error');
            }
        } catch (error) {
            console.error('Submission Error:', error);
            if (!isAutoRetry) {
                console.log('Initiating auto-retry in 2s...');
                setTimeout(() => submitForm(true), 2000);
            } else {
                errorText.innerText = "Network issue detected. Please try again manually.";
                retryWrapper.classList.remove('hidden');
                showToast("Network issue. Your lead is being saved locally.", 'error');
            }
        } finally {
            setLoading(false);
        }
    };

    contactForm.addEventListener('submit', (e) => {
        e.preventDefault();
        if (!iti.isValidNumber()) {
            showToast('Please enter a valid phone number.', 'error');
            return;
        }
        submitForm();
    });

    retryBtn.addEventListener('click', () => submitForm());

    // --- 6. MODAL CONTROL ---
    const closeModal = () => {
        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            successModal.classList.remove('flex');
            successModal.classList.add('hidden');
        }, 300);
    };

    closeModalBtn.addEventListener('click', closeModal);
    successModal.addEventListener('click', (e) => {
        if (e.target === successModal || e.target.classList.contains('bg-slate-900/60')) {
            closeModal();
        }
    });
});
