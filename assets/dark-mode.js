(() => {
	if (window.tracyDarkMode) return; // one click listener, however many times this is loaded
	window.tracyDarkMode = true;

	const KEY = 'tracy-dark-mode';
	const root = document.documentElement;
	const system = matchMedia('(prefers-color-scheme: dark)');
	// same values as the --tracy-system-* of dark-mode.css
	const THEMES = {
		dark: ['invert(.9) hue-rotate(180deg)', 'invert(1) hue-rotate(180deg) contrast(1.25)', '#1a1a1a'],
		light: ['none', 'none', 'white'],
	};

	const stored = () => {
		try { return localStorage.getItem(KEY); } catch { return null; } // storage blocked: follow the system
	};

	// 'dark', 'light', or anything else to follow the system. On <html>: custom properties inherit into
	// the shadow roots of Tracy 2.13, where no selector of the page reaches.
	const apply = (theme) => ['filter', 'undo', 'bg'].forEach((name, i) => {
		if (THEMES[theme]) root.style.setProperty(`--tracy-dark-${name}`, THEMES[theme][i]);
		else root.style.removeProperty(`--tracy-dark-${name}`);
	});

	apply(stored());

	// delegated: AJAX rows come and go. composedPath(): an event from a shadow root is retargeted to its host.
	const toggle = (event) => {
		if (!event.composedPath().some((el) => el.matches?.('[data-tracy-dark-toggle]'))) return;
		if (event.type === 'keydown' && event.key !== 'Enter' && event.key !== ' ') return;
		event.preventDefault();

		const choice = stored();
		const dark = THEMES[choice] ? choice === 'dark' : system.matches;
		const theme = dark ? 'light' : 'dark';
		apply(theme);
		try { localStorage.setItem(KEY, theme); } catch { /* this page only */ }
	};

	document.addEventListener('click', toggle);
	document.addEventListener('keydown', toggle);
})();
