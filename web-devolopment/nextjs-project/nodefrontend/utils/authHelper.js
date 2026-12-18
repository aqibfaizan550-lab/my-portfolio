export function getLoggedInUser() {
    if (typeof window === 'undefined') return null;
    
    const userStr = localStorage.getItem('user');
    if (!userStr || userStr === 'undefined') return null;

    try {
        return JSON.parse(userStr);
    } catch (err) {
        return null;
    }
}

export function logoutUser() {
    if (typeof window === 'undefined') return;
    
    localStorage.removeItem('token');
    localStorage.removeItem('user');
    window.location.href = '/login';
}