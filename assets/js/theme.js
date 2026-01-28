/**
 * Theme Management JavaScript
 * Handles light/dark mode switching with cookie persistence
 */

document.addEventListener('DOMContentLoaded', function() {
    initializeTheme();
    setupThemeToggle();
});

/**
 * Initialize theme from cookie
 */
function initializeTheme() {
    const theme = getThemeFromCookie();
    if (theme) {
        setTheme(theme);
    } else {
        // Default to light theme
        setTheme('light');
    }
}

/**
 * Setup theme toggle button
 */
function setupThemeToggle() {
    const themeToggle = document.getElementById('themeToggle');
    const themeIcon = themeToggle?.querySelector('.theme-icon');

    if (themeToggle) {
        themeToggle.addEventListener('click', function() {
            const currentTheme = document.body.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            setTheme(newTheme);
        });
    }
}

/**
 * Set theme
 */
function setTheme(theme) {
    const body = document.body;
    const themeIcon = document.querySelector('.theme-icon');

    // Update body class and data attribute
    body.className = body.className.replace(/theme-\w+/g, '');
    body.classList.add(`theme-${theme}`);
    body.setAttribute('data-theme', theme);

    // Update icon to show the OPPOSITE theme (what clicking will switch TO)
    if (themeIcon) {
        if (theme === 'light') {
            // Light theme active - show dark icon (click to go dark)
            themeIcon.src = 'https://res.cloudinary.com/ddgxpsauv/image/upload/v1769613066/light-bulb_c4bhh7.png';
            themeIcon.alt = 'Switch to dark theme';
        } else {
            // Dark theme active - show light icon (click to go light)
            themeIcon.src = 'https://res.cloudinary.com/ddgxpsauv/image/upload/v1769615466/incandescent-light-bulb_hsji12.png';
            themeIcon.alt = 'Switch to light theme';
        }
    }

    // Save to cookie
    setThemeCookie(theme);
}

/**
 * Get theme from cookie
 */
function getThemeFromCookie() {
    const cookies = document.cookie.split(';');
    for (let cookie of cookies) {
        const [name, value] = cookie.trim().split('=');
        if (name === 'theme') {
            return value;
        }
    }
    return null;
}

/**
 * Set theme cookie
 */
function setThemeCookie(theme) {
    const expires = new Date();
    expires.setTime(expires.getTime() + (365 * 24 * 60 * 60 * 1000)); // 1 year
    document.cookie = `theme=${theme}; expires=${expires.toUTCString()}; path=/; SameSite=Strict`;
}
