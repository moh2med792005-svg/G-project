<svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes }}>
    <defs>
        <linearGradient id="aiJobHubGrad" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#4F46E5" />
            <stop offset="50%" stop-color="#6366F1" />
            <stop offset="100%" stop-color="#9333EA" />
        </linearGradient>
        <linearGradient id="circuitGrad" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#38BDF8" />
            <stop offset="100%" stop-color="#A855F7" />
        </linearGradient>
    </defs>
    
    <!-- Background rounded square with vibrant gradient and subtle shadow styling -->
    <rect x="6" y="6" width="88" height="88" rx="22" fill="url(#aiJobHubGrad)" />
    
    <!-- Modern Briefcase Handle -->
    <path d="M37 34V25C37 21.6863 39.6863 19 43 19H57C60.3137 19 63 21.6863 63 25V34" stroke="white" stroke-width="4.5" stroke-linecap="round" fill="none" opacity="0.95" />
    
    <!-- Modern Briefcase Base -->
    <rect x="20" y="34" width="60" height="46" rx="10" stroke="white" stroke-width="4.5" fill="none" opacity="0.95" />
    
    <!-- AI Neural Network Circuitry inside the briefcase -->
    <path d="M34 57L50 45L66 57L50 69L34 57Z" stroke="url(#circuitGrad)" stroke-width="3" fill="#ffffff" fill-opacity="0.12" />
    
    <!-- Connection lines -->
    <path d="M50 45V69M34 57H66" stroke="white" stroke-width="2.5" stroke-linecap="round" opacity="0.85" />
    
    <!-- Central AI Core & Satellite Nodes -->
    <circle cx="50" cy="57" r="5" fill="#38BDF8" />
    <circle cx="34" cy="57" r="3.5" fill="white" />
    <circle cx="66" cy="57" r="3.5" fill="white" />
    <circle cx="50" cy="45" r="3.5" fill="white" />
    <circle cx="50" cy="69" r="3.5" fill="white" />
</svg>
