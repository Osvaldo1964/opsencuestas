const API_URL = 'api-encuestas/App';

// Funcion Global para manejar Fetch con Token
async function fetchWithAuth(url, options = {}) {
    const token = localStorage.getItem('jwt_token');
    
    if (!token) {
        window.location.href = 'index.html'; // Redirigir si no hay token
        return;
    }

    const headers = {
        'Content-Type': 'application/json',
        'Authorization': 'Bearer ' + token,
        ...options.headers
    };

    try {
        const response = await fetch(`${API_URL}${url}`, {
            ...options,
            headers
        });

        if (response.status === 401) {
            // Token expirado o inválido
            localStorage.removeItem('jwt_token');
            localStorage.removeItem('user_data');
            window.location.href = 'index.html';
            return null;
        }

        return response;
    } catch (error) {
        console.error('Error de red:', error);
        throw error;
    }
}

function logout() {
    localStorage.removeItem('jwt_token');
    localStorage.removeItem('user_data');
    window.location.href = 'index.html';
}

let userPermissions = [];

// Utilidad para revisar Auth en páginas protegidas
async function checkAuth() {
    const token = localStorage.getItem('jwt_token');
    if (!token) {
        window.location.href = 'index.html';
    } else {
        const userData = JSON.parse(localStorage.getItem('user_data'));
        const userDisplay = document.getElementById('user-display');
        if(userDisplay && userData) {
            userDisplay.textContent = `Hola, ${userData.nombre_completo}`;
        }
        
        // Cargar permisos en rutas internas
        if(!window.location.href.includes('index.html')) {
            await fetchUserPermissions();
        }
    }
}

async function fetchUserPermissions() {
    try {
        const response = await fetchWithAuth('/Controllers/PermissionController.php?mis_permisos=true');
        if (response && response.ok) {
            userPermissions = await response.json();
            applyPermissions();
        }
    } catch(e) { console.error("Error al cargar permisos", e); }
}

function applyPermissions() {
    document.querySelectorAll('[data-modulo]').forEach(el => {
        const modId = el.getAttribute('data-modulo'); // ej: "1" (Datos Generales), "2", "3", etc.
        const reqPerm = el.getAttribute('data-perm') || 'r'; // r, w, u, d
        
        const perm = userPermissions.find(p => p.id == modId);
        
        let hasAccess = false;
        if(perm) {
            if(reqPerm === 'r' && perm.r_read == 1) hasAccess = true;
            if(reqPerm === 'w' && perm.w_write == 1) hasAccess = true;
            if(reqPerm === 'u' && perm.u_update == 1) hasAccess = true;
            if(reqPerm === 'd' && perm.d_delete == 1) hasAccess = true;
        }

        if(!hasAccess) {
            el.classList.add('d-none');
        } else {
            el.classList.remove('d-none');
        }
    });
}
