const hasViewTransitions = typeof document !== 'undefined' && 'startViewTransition' in document;
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function shouldBypassLink(anchor, event) {
	if (!anchor) return true;
	if (event.defaultPrevented) return true;
	if (event.button !== 0) return true;
	if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return true;

	const href = anchor.getAttribute('href');
	if (!href || href.startsWith('#')) return true;
	if (anchor.hasAttribute('download')) return true;
	if (anchor.getAttribute('target') === '_blank') return true;
	if (anchor.dataset.noTransition !== undefined) return true;

	const url = new URL(anchor.href, window.location.href);
	if (url.origin !== window.location.origin) return true;
	if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) return true;

	return false;
}

function beginLeaveTransition() {
	if (prefersReducedMotion || hasViewTransitions) return;
	document.documentElement.classList.add('is-navigating');
}

document.addEventListener('click', (event) => {
	const anchor = event.target.closest('a');
	if (shouldBypassLink(anchor, event)) return;
	beginLeaveTransition();
});

document.addEventListener('submit', (event) => {
	const form = event.target;
	if (!(form instanceof HTMLFormElement)) return;
	if (event.defaultPrevented) return;
	if (form.method && form.method.toLowerCase() !== 'post' && form.method.toLowerCase() !== 'get') return;
	if (form.target === '_blank') return;
	if (form.dataset.noTransition !== undefined) return;

	beginLeaveTransition();
});

window.addEventListener('pageshow', () => {
	document.documentElement.classList.remove('is-navigating');
});

