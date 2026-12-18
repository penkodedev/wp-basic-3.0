(function () {
	'use strict';

	function formatCounterValue(value, decimals) {
		return new Intl.NumberFormat(document.documentElement.lang || undefined, {
			minimumFractionDigits: decimals,
			maximumFractionDigits: decimals
		}).format(value);
	}

	function animateCounter(element, state) {
		var target = Number(element.dataset.counterTarget);
		var duration = Number(element.dataset.counterDuration);
		var suffix = element.dataset.counterSuffix || '';
		var decimals = Number(element.dataset.counterDecimals) || 0;

		if (!Number.isFinite(target) || !Number.isFinite(duration) || duration < 0) {
			return;
		}

		if (duration === 0) {
			element.textContent = formatCounterValue(target, decimals) + suffix;
			return;
		}

		var startTime = null;

		function frame(timestamp) {
			if (startTime === null) {
				startTime = timestamp;
			}

			var progress = Math.min((timestamp - startTime) / duration, 1);
			var easedProgress = 1 - Math.pow(1 - progress, 3);
			var currentValue = target * easedProgress;

			element.textContent = formatCounterValue(currentValue, decimals) + suffix;

			if (progress < 1) {
				state.frameId = window.requestAnimationFrame(frame);
			} else {
				state.frameId = null;
				element.textContent = formatCounterValue(target, decimals) + suffix;
			}
		}

		state.frameId = window.requestAnimationFrame(frame);
	}

	function initializeCounters() {
		var counters = document.querySelectorAll('.counter-number[data-counter-target]');
		var counterStates = new WeakMap();
		var previousScrollPosition = window.scrollY;
		var scrollDirection = 'down';

		counters.forEach(function (counter) {
			var decimals = Number(counter.dataset.counterDecimals) || 0;
			var suffix = counter.dataset.counterSuffix || '';

			counterStates.set(counter, {
				frameId: null,
				hasCounted: false
			});
			counter.textContent = formatCounterValue(0, decimals) + suffix;
		});

		function resetCounter(counter) {
			var state = counterStates.get(counter);

			if (state.frameId !== null) {
				window.cancelAnimationFrame(state.frameId);
			}

			state.frameId = null;
			state.hasCounted = false;
			counter.textContent = formatCounterValue(0, Number(counter.dataset.counterDecimals) || 0) + (counter.dataset.counterSuffix || '');
		}

		function startCounter(counter) {
			var state = counterStates.get(counter);

			if (state.hasCounted) {
				return;
			}

			state.hasCounted = true;
			animateCounter(counter, state);
		}

		function isCounterVisible(counter) {
			var bounds = counter.getBoundingClientRect();

			return bounds.bottom > 0 && bounds.top < window.innerHeight;
		}

		function updateCountersForScroll() {
			counters.forEach(function (counter) {
				if ('up' === scrollDirection) {
					if (counterStates.get(counter).hasCounted) {
						resetCounter(counter);
					}
				} else if (isCounterVisible(counter)) {
					startCounter(counter);
				}
			});
		}

		window.addEventListener('scroll', function () {
			var currentScrollPosition = window.scrollY;

			if (currentScrollPosition !== previousScrollPosition) {
				scrollDirection = currentScrollPosition < previousScrollPosition ? 'up' : 'down';
				previousScrollPosition = currentScrollPosition;
				updateCountersForScroll();
			}
		}, { passive: true });

		if ('IntersectionObserver' in window) {
			var observer = new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						updateCountersForScroll();
					}
				});
			}, { threshold: 0.25 });

			counters.forEach(function (counter) {
				observer.observe(counter);
			});
		} else {
			updateCountersForScroll();
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initializeCounters);
	} else {
		initializeCounters();
	}
}());
