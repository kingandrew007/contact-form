<?php
session_start();

// Generate CSRF Token if not exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Generate Dynamic Honeypot Field Name
if (empty($_SESSION['honeypot_field'])) {
    $_SESSION['honeypot_field'] = 'hp_' . bin2hex(random_bytes(4));
}
$hp_field = $_SESSION['honeypot_field'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Contact Form | Hardened Solution</title>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/css/intlTelInput.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: radial-gradient(circle at top left, #f8fafc, #f1f5f9); }
        .iti { width: 100%; display: block; }
        .iti__dropdown-content { border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); border: 1px solid #e2e8f0; padding: 8px; margin-top: 5px; }
        /* Hide honeypot */
        .hp-field { position: absolute; left: -9999px; top: -9999px; height: 0; width: 0; opacity: 0; z-index: -1; pointer-events: none; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 sm:p-8">

    <div class="max-w-2xl w-full bg-white rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.05)] border border-slate-100 overflow-hidden transition-all hover:shadow-[0_20px_60px_rgba(0,0,0,0.08)]">
        <div class="p-8 sm:p-12">
            <header class="mb-10 text-center">
                <h1 class="text-3xl font-bold text-slate-900 mb-2">Get in touch</h1>
                <p class="text-slate-500">Secure, premium communication channel.</p>
            </header>

            <form id="contactForm" class="space-y-6">
                <!-- CSRF & Honeypot -->
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <div class="hp-field">
                    <input type="text" name="<?php echo $hp_field; ?>" tabindex="-1" autocomplete="off">
                </div>

                <!-- Name Field -->
                <div class="relative group">
                    <input type="text" id="fullName" name="fullName" placeholder=" " required maxlength="100"
                        class="peer w-full px-4 py-4 bg-slate-50 border border-slate-200 rounded-xl outline-none transition-all duration-300 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 placeholder-transparent">
                    <label for="fullName" class="absolute left-4 top-4 text-slate-400 pointer-events-none transition-all duration-300 peer-focus:-top-2.5 peer-focus:left-3 peer-focus:text-xs peer-focus:text-indigo-600 peer-focus:bg-white peer-focus:px-2 peer-[:not(:placeholder-shown)]:-top-2.5 peer-[:not(:placeholder-shown)]:left-3 peer-[:not(:placeholder-shown)]:text-xs peer-[:not(:placeholder-shown)]:text-indigo-600 peer-[:not(:placeholder-shown)]:bg-white peer-[:not(:placeholder-shown)]:px-2">Full Name</label>
                </div>

                <!-- Email Field -->
                <div class="relative group">
                    <input type="email" id="email" name="email" placeholder=" " required
                        class="peer w-full px-4 py-4 bg-slate-50 border border-slate-200 rounded-xl outline-none transition-all duration-300 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 placeholder-transparent">
                    <label for="email" class="absolute left-4 top-4 text-slate-400 pointer-events-none transition-all duration-300 peer-focus:-top-2.5 peer-focus:left-3 peer-focus:text-xs peer-focus:text-indigo-600 peer-focus:bg-white peer-focus:px-2 peer-[:not(:placeholder-shown)]:-top-2.5 peer-[:not(:placeholder-shown)]:left-3 peer-[:not(:placeholder-shown)]:text-xs peer-[:not(:placeholder-shown)]:text-indigo-600 peer-[:not(:placeholder-shown)]:bg-white peer-[:not(:placeholder-shown)]:px-2">Email Address</label>
                </div>

                <!-- Phone Number Field -->
                <div class="relative group">
                    <input type="tel" id="phoneNumber" name="phoneNumber" placeholder=" " required
                        class="peer w-full px-4 py-4 bg-slate-50 border border-slate-200 rounded-xl outline-none transition-all duration-300 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10">
                    <label for="phoneNumber" id="phoneLabel" class="absolute left-12 top-4 text-slate-400 pointer-events-none transition-all duration-300 opacity-0 transform translate-y-2">Phone Number</label>
                </div>

                <!-- Message Field -->
                <div class="relative group">
                    <textarea id="message" name="message" rows="4" placeholder=" " required maxlength="1000"
                        class="peer w-full px-4 py-4 bg-slate-50 border border-slate-200 rounded-xl outline-none transition-all duration-300 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 placeholder-transparent resize-none"></textarea>
                    <label for="message" class="absolute left-4 top-4 text-slate-400 pointer-events-none transition-all duration-300 peer-focus:-top-2.5 peer-focus:left-3 peer-focus:text-xs peer-focus:text-indigo-600 peer-focus:bg-white peer-focus:px-2 peer-[:not(:placeholder-shown)]:-top-2.5 peer-[:not(:placeholder-shown)]:left-3 peer-[:not(:placeholder-shown)]:text-xs peer-[:not(:placeholder-shown)]:text-indigo-600 peer-[:not(:placeholder-shown)]:bg-white peer-[:not(:placeholder-shown)]:px-2">How can we help?</label>
                </div>

                <!-- Submit Button -->
                <button type="submit" id="submitBtn"
                    class="w-full py-4 bg-indigo-600 text-white font-semibold rounded-xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:shadow-indigo-300 transform transition-all active:scale-[0.98] outline-none focus:ring-4 focus:ring-indigo-500/20">
                    Send Message
                </button>
                
                <!-- Retry Button (Hidden by default) -->
                <div id="retryWrapper" class="hidden text-center mt-4">
                    <p class="text-red-500 text-sm mb-2" id="errorText"></p>
                    <button type="button" id="retryBtn" class="text-indigo-600 font-medium hover:underline">Retry Submission</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Toast Container -->
    <div id="toastContainer" class="fixed top-6 right-6 z-[9999] flex flex-col gap-3 pointer-events-none"></div>

    <!-- Success Modal -->
    <div id="successModal" class="fixed inset-0 z-[10000] hidden items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>
        <div class="relative bg-white rounded-3xl shadow-2xl max-w-lg w-full overflow-hidden transform transition-all scale-95 opacity-0 duration-300" id="modalContent">
            <div class="p-8 sm:p-10 text-center">
                <div class="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-slate-900 mb-2">Submission Successful!</h2>
                <p class="text-slate-500 mb-8">Thank you, <span id="display-name" class="font-semibold text-slate-900"></span>! We've received your request and will contact you shortly.</p>
                
                <div class="bg-slate-50 rounded-2xl p-6 text-left space-y-4 mb-8">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest">Submission Details</h3>
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <span class="block text-xs text-slate-400">Email</span>
                            <span id="display-email" class="text-sm font-medium text-slate-700"></span>
                        </div>
                        <div>
                            <span class="block text-xs text-slate-400">Phone</span>
                            <span id="display-phone" class="text-sm font-medium text-slate-700"></span>
                        </div>
                        <div>
                            <span class="block text-xs text-slate-400">Message Snippet</span>
                            <p id="display-message" class="text-sm text-slate-600 line-clamp-2 italic"></p>
                        </div>
                    </div>
                </div>

                <button id="closeModalBtn" class="w-full py-4 bg-slate-900 text-white font-semibold rounded-xl hover:bg-slate-800 transition-colors shadow-lg shadow-slate-200">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
