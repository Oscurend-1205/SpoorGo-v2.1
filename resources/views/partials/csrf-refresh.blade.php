{{-- 
    Global CSRF Token Auto-Refresh
    Include this in any page to automatically refresh CSRF tokens before form submission
--}}

<script>
(function() {
    // Refresh CSRF token from server
    async function refreshCsrfToken() {
        try {
            const response = await fetch('{{ url("/sanctum/csrf-cookie") }}', {
                method: 'GET',
                credentials: 'same-origin'
            });
            
            // Get the new token from cookies
            const cookies = document.cookie.split(';');
            for (let cookie of cookies) {
                const [name, value] = cookie.trim().split('=');
                if (name === 'XSRF-TOKEN') {
                    return decodeURIComponent(value);
                }
            }
            
            // Fallback: Fetch fresh token from page
            const pageResponse = await fetch(window.location.href, { 
                method: 'GET', 
                credentials: 'same-origin' 
            });
            const html = await pageResponse.text();
            const match = html.match(/name="csrf-token" content="([^"]+)"/);
            if (match && match[1]) {
                return match[1];
            }
        } catch (e) {
            console.error('Failed to refresh CSRF token:', e);
        }
        return null;
    }

    // Update all CSRF tokens on the page
    function updatePageTokens(newToken) {
        // Update meta tag
        const meta = document.querySelector('meta[name="csrf-token"]');
        if (meta) meta.setAttribute('content', newToken);
        
        // Update all hidden CSRF inputs
        document.querySelectorAll('input[name="_token"]').forEach(input => {
            input.value = newToken;
        });
    }

    // Intercept form submissions
    document.addEventListener('submit', async function(e) {
        const form = e.target;
        const tokenInput = form.querySelector('input[name="_token"]');
        
        if (!tokenInput) return; // No CSRF token, skip
        
        // Check if token might be stale (page loaded more than 1 hour ago)
        const pageLoadTime = window.PAGE_LOAD_TIME || Date.now();
        const tokenAge = (Date.now() - pageLoadTime) / 1000 / 60; // minutes
        
        if (tokenAge > 60) {
            e.preventDefault();
            
            // Refresh token
            const newToken = await refreshCsrfToken();
            if (newToken) {
                updatePageTokens(newToken);
                // Re-submit the form
                form.submit();
            } else {
                // If refresh failed, reload page
                alert('Session expired. The page will reload.');
                window.location.reload();
            }
        }
    }, true);

    // Store page load time
    window.PAGE_LOAD_TIME = Date.now();

    // Periodic token refresh (every 30 minutes)
    setInterval(async function() {
        const newToken = await refreshCsrfToken();
        if (newToken) {
            updatePageTokens(newToken);
            console.log('CSRF token refreshed automatically');
        }
    }, 30 * 60 * 1000); // 30 minutes

})();
</script>
