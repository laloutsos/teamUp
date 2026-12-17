const systemTheme = window.matchMedia('(prefers-color-scheme: dark)');

function teamUpThemePreference() {
    const savedTheme = localStorage.getItem('theme');
    return savedTheme === 'light' || savedTheme === 'dark' ? savedTheme : 'system';
}

function applyTeamUpTheme(preference) {
    const isDark = preference === 'dark' || (preference === 'system' && systemTheme.matches);
    document.documentElement.classList.toggle('dark', isDark);
    window.dispatchEvent(new CustomEvent('teamup:theme', { detail: preference }));
}

function setTeamUpTheme(preference) {
    if (preference === 'system') {
        localStorage.removeItem('theme');
    } else {
        localStorage.setItem('theme', preference);
    }

    applyTeamUpTheme(preference);
}

function toggleDarkMode() {
    setTeamUpTheme(document.documentElement.classList.contains('dark') ? 'light' : 'dark');
}

applyTeamUpTheme(teamUpThemePreference());
systemTheme.addEventListener('change', () => applyTeamUpTheme(teamUpThemePreference()));
window.addEventListener('storage', (event) => {
    if (event.key === 'theme' || event.key === null) applyTeamUpTheme(teamUpThemePreference());
});
