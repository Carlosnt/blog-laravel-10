const isDark = localStorage.getItem('dark') == 'true';
document.documentElement.classList.toggle('dark',isDark);
