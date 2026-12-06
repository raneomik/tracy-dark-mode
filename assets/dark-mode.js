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

	// The panels popped out with Tracy's "window" button live in another document, which has neither this
	// stylesheet (Tracy serves its assets before the container registers custom CSS) nor these properties.
	const popups = new Set();
	let theme = stored();

	// 'dark', 'light', or anything else to follow the system. On <html>: custom properties inherit into
	// the shadow roots of Tracy 2.13, where no selector of the page reaches.
	const paint = (el) => ['filter', 'undo', 'bg'].forEach((name, i) => {
		if (THEMES[theme]) el.style.setProperty(`--tracy-dark-${name}`, THEMES[theme][i]);
		else el.style.removeProperty(`--tracy-dark-${name}`);
	});

	const apply = (value) => {
		theme = value;
		paint(root);
		popups.forEach((win) => win.closed ? popups.delete(win) : paint(win.document.documentElement));
	};

	apply(theme);

	// Tracy opens a panel with window.open('', 'tracy_debug_panel_…') and fills the blank document it gets back
	// (the bar is in a shadow root since 2.13, hence the lookup). Same stylesheet, same properties, kept in step by apply().
	const css = () => (document.querySelector('tracy-bar')?.shadowRoot ?? document).querySelector('style[data-tracy-dark-css]')?.textContent ?? '';
	const open = window.open;
	window.open = function (...args) {
		const win = open.apply(this, args);
		if (win && String(args[1]).startsWith('tracy_debug_panel_')) {
			const doc = win.document;
			doc.head.appendChild(doc.createElement('style')).textContent = css();
			paint(doc.documentElement);
			popups.add(win);
			win.addEventListener('pagehide', () => popups.delete(win));
		}
		return win;
	};

	// delegated: AJAX rows come and go. composedPath(): an event from a shadow root is retargeted to its host.
	const toggle = (event) => {
		if (!event.composedPath().some((el) => el.matches?.('[data-tracy-dark-toggle]'))) return;
		if (event.type === 'keydown' && event.key !== 'Enter' && event.key !== ' ') return;
		event.preventDefault();

		const dark = THEMES[theme] ? theme === 'dark' : system.matches;
		const next = dark ? 'light' : 'dark';
		apply(next);
		try { localStorage.setItem(KEY, next); } catch { /* this page only */ }
	};

	document.addEventListener('click', toggle);
	document.addEventListener('keydown', toggle);
})();
