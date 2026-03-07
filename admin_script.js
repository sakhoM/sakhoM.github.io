// ============================================
// ADMIN DASHBOARD SCRIPT - VERSION CORRIGÉE
// ============================================

// Attendre que le DOM soit complètement chargé
document.addEventListener('DOMContentLoaded', function() {
    console.log('🔄 AdminDashboard initialisation...');
    
    // Initialiser le dashboard
    initDashboard();
    
    // Animation d'entrée principale
    animateEntrance();
});

function initDashboard() {
    console.log('🚀 Initialisation des composants...');
    
    // 1. Sidebar
    setupSidebar();
    
    // 2. Cartes de statistiques
    setupStatsCards();
    
    // 3. Tableaux
    setupTables();
    
    // 4. Graphiques
    setupCharts();
    
    // 5. Notifications
    setupNotifications();
    
    console.log('✅ Dashboard initialisé');
}

function animateEntrance() {
    console.log('🎬 Lancement des animations...');
    
    // Animation d'entrée du body
    document.body.style.opacity = '0';
    document.body.style.transition = 'opacity 0.8s ease';
    
    setTimeout(() => {
        document.body.style.opacity = '1';
        console.log('✨ Body fade-in terminé');
    }, 300);
    
    // Animation séquentielle des sections
    const sections = [
        '.main-header',
        '.stats-grid',
        '.tables-section:nth-child(1)',
        '.tables-section:nth-child(2)',
        '.charts-section'
    ];
    
    sections.forEach((selector, index) => {
        const element = document.querySelector(selector);
        if (element) {
            element.style.opacity = '0';
            element.style.transform = 'translateY(30px)';
            
            setTimeout(() => {
                element.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
                element.style.opacity = '1';
                element.style.transform = 'translateY(0)';
                console.log(`📦 Animation: ${selector}`);
            }, 500 + (index * 200));
        }
    });
}

function setupSidebar() {
    console.log('🔄 Configuration sidebar...');
    
    const navItems = document.querySelectorAll('.nav-item');
    const toggleBtn = document.querySelector('.sidebar-toggle');
    
    // Animation des items de navigation
    navItems.forEach((item, index) => {
        item.style.opacity = '0';
        item.style.transform = 'translateX(-20px)';
        
        setTimeout(() => {
            item.style.transition = 'all 0.5s ease';
            item.style.opacity = '1';
            item.style.transform = 'translateX(0)';
        }, 100 + (index * 100));
    });
    
    // Toggle mobile
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            const sidebar = document.querySelector('.admin-sidebar');
            sidebar.classList.toggle('active');
            console.log('📱 Sidebar toggled');
        });
    }
}

function setupStatsCards() {
    console.log('📊 Configuration cartes stats...');
    
    const statCards = document.querySelectorAll('.stat-card');
    
    statCards.forEach((card, index) => {
        // Reset et préparation
        card.style.opacity = '0';
        card.style.transform = 'translateY(40px) scale(0.95)';
        
        // Animation d'entrée décalée
        setTimeout(() => {
            card.style.transition = 'all 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55)';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0) scale(1)';
            
            // Ajout de l'animation float
            card.style.animation = `float 6s ease-in-out infinite ${index * 0.2}s`;
        }, 300 + (index * 200));
        
        // Effets de survol
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
            this.style.boxShadow = '0 20px 40px rgba(41, 98, 255, 0.3)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
            this.style.boxShadow = '';
        });
        
        // Animation des barres de progression
        const progressFill = card.querySelector('.progress-fill');
        if (progressFill) {
            const width = progressFill.style.width || '0%';
            progressFill.style.width = '0%';
            
            setTimeout(() => {
                progressFill.style.transition = 'width 2s ease-in-out';
                progressFill.style.width = width;
            }, 1000 + (index * 300));
        }
    });
}

function setupTables() {
    console.log('📋 Configuration tableaux...');
    
    const tables = document.querySelectorAll('.admin-table tbody');
    
    tables.forEach(table => {
        const rows = table.querySelectorAll('tr');
        
        rows.forEach((row, index) => {
            row.style.opacity = '0';
            row.style.transform = 'translateX(-30px)';
            
            setTimeout(() => {
                row.style.transition = 'all 0.5s ease';
                row.style.opacity = '1';
                row.style.transform = 'translateX(0)';
            }, 100 + (index * 50));
        });
    });
}

function setupCharts() {
    console.log('📈 Configuration graphiques...');
    
    if (typeof Chart === 'undefined') {
        console.warn('⚠️ Chart.js non chargé');
        return;
    }
    
    // Graphique des réservations
    const ctx = document.getElementById('reservationsChart');
    if (ctx) {
        createReservationsChart(ctx);
    }
}

function createReservationsChart(ctx) {
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
            datasets: [{
                label: 'Réservations',
                data: [12, 19, 8, 15, 22, 18, 25],
                borderColor: '#2962ff',
                backgroundColor: 'rgba(41, 98, 255, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#2962ff',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: {
                duration: 2000,
                easing: 'easeOutQuart'
            },
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(255, 255, 255, 0.05)' },
                    ticks: { color: 'rgba(255, 255, 255, 0.7)' }
                },
                x: {
                    grid: { color: 'rgba(255, 255, 255, 0.05)' },
                    ticks: { color: 'rgba(255, 255, 255, 0.7)' }
                }
            }
        }
    });
}

function setupNotifications() {
    console.log('🔔 Configuration notifications...');
    
    // Notification de bienvenue
    setTimeout(() => {
        showNotification('Dashboard administrateur chargé avec succès', 'success');
    }, 1500);
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = 'notification';
    
    const icons = {
        'success': 'check-circle',
        'error': 'exclamation-circle',
        'warning': 'exclamation-triangle',
        'info': 'info-circle'
    };
    
    notification.innerHTML = `
        <i class="fas fa-${icons[type] || 'info-circle'}"></i>
        <span>${message}</span>
        <button onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
    `;
    
    // Styles
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${getNotificationColor(type)};
        color: white;
        padding: 15px 20px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        z-index: 9999;
        animation: slideIn 0.5s ease;
        max-width: 400px;
    `;
    
    document.body.appendChild(notification);
    
    // Auto-remove
    setTimeout(() => {
        if (notification.parentElement) {
            notification.style.animation = 'slideOut 0.5s ease';
            setTimeout(() => notification.remove(), 500);
        }
    }, 5000);
}

function getNotificationColor(type) {
    const colors = {
        'success': 'linear-gradient(135deg, #00c853, #00b248)',
        'error': 'linear-gradient(135deg, #d50000, #c40000)',
        'warning': 'linear-gradient(135deg, #ffab00, #ff8f00)',
        'info': 'linear-gradient(135deg, #2962ff, #304ffe)'
    };
    return colors[type] || colors.info;
}

// Ajout des keyframes CSS dynamiquement
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
    
    @keyframes float {
        0%, 100% { 
            transform: translateY(0) rotate(0deg); 
        }
        33% { 
            transform: translateY(-10px) rotate(1deg); 
        }
        66% { 
            transform: translateY(-5px) rotate(-1deg); 
        }
    }
    
    .notification {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 10000;
    }
`;
document.head.appendChild(style);

// Export des fonctions globales
window.showNotification = showNotification;
window.initDashboard = initDashboard;