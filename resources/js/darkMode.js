export default() => {
    return {
        darkThemeEnabled: document.documentElement.classList.contains('dark'),
        toggleTheme() {
            this.darkThemeEnabled = !this.darkThemeEnabled;
            localStorage.setItem('dark', this.darkThemeEnabled);
            document.documentElement.classList.toggle('dark', this.darkThemeEnabled);
        }
    }
}
