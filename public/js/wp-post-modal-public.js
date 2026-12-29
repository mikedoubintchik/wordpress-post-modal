(function ($) {
	'use strict';

	// Added to support accessibility for screen reader users.
	var clickedURL = null;
	var trapFocusHandler = null;

	// Check if URL is external.
	$.fn.isExternal = function () {
		var href = this.attr('href');
		if (!href) {
			return false;
		}
		try {
			var parsed = new URL(href, window.location.href);
			return parsed.hostname !== window.location.hostname;
		} catch (e) {
			return false;
		}
	};

	// Check whether a URL has a safe http/https scheme.
	function isSafeHttpUrl(rawUrl) {
		if (!rawUrl) {
			return false;
		}
		try {
			var parsed = new URL(rawUrl, window.location.href);
			return parsed.protocol === 'http:' || parsed.protocol === 'https:';
		} catch (e) {
			return false;
		}
	}

	// Check whether a URL points to the same origin.
	function isSameOriginUrl(rawUrl) {
		if (!rawUrl) {
			return false;
		}
		try {
			var parsed = new URL(rawUrl, window.location.href);
			return parsed.origin === window.location.origin;
		} catch (e) {
			return false;
		}
	}

	// Remove focus trap listener when modal closes.
	function releaseFocusTrap() {
		if (trapFocusHandler) {
			document.removeEventListener('keydown', trapFocusHandler);
			trapFocusHandler = null;
		}
	}

	// Trap focus inside the modal for keyboard accessibility.
	function trapFocus() {
		releaseFocusTrap();
		$('.close-modal').trigger('focus');

		var focusableEls = document.querySelectorAll(
			'.wp-post-modal a[href]:not([disabled]), .wp-post-modal button:not([disabled]), .wp-post-modal textarea:not([disabled]), .wp-post-modal input[type="text"]:not([disabled]), .wp-post-modal input[type="radio"]:not([disabled]), .wp-post-modal input[type="checkbox"]:not([disabled]), .wp-post-modal select:not([disabled])'
		);

		if (!focusableEls.length) {
			return;
		}

		var firstFocusableEl = focusableEls[0];
		var lastFocusableEl = focusableEls[focusableEls.length - 1];

		trapFocusHandler = function (e) {
			var isTabPressed = e.key === 'Tab' || e.keyCode === 9;
			if (!isTabPressed) {
				return;
			}

			if (e.shiftKey) {
				if (document.activeElement === firstFocusableEl) {
					lastFocusableEl.focus();
					e.preventDefault();
				}
			} else if (document.activeElement === lastFocusableEl) {
				firstFocusableEl.focus();
				e.preventDefault();
			}
		};

		document.addEventListener('keydown', trapFocusHandler);
	}

	// Check if modal is open.
	function popupOpen() {
		return $('.modal-wrapper').hasClass('show');
	}

	// Basename helper.
	function basename(path, suffix) {
		var b = String(path || '');
		var lastChar = b.charAt(b.length - 1);
		if (lastChar === '/' || lastChar === '\\') {
			b = b.slice(0, -1);
		}
		b = b.replace(/^.*[/\\]/g, '');
		if (typeof suffix === 'string' && b.slice(-suffix.length) === suffix) {
			b = b.slice(0, -suffix.length);
		}
		return b;
	}

	// Read URL query parameter safely.
	function getUrlParameter(paramName) {
		if (typeof window.URLSearchParams !== 'undefined') {
			var params = new window.URLSearchParams(window.location.search);
			if (!params.has(paramName)) {
				return undefined;
			}
			var val = params.get(paramName);
			return val === '' ? true : val;
		}

		var pageURL = window.location.search.substring(1);
		var urlVariables = pageURL.split('&');
		for (var i = 0; i < urlVariables.length; i++) {
			var parameterName = urlVariables[i].split('=');
			if (decodeURIComponent(parameterName[0]) === paramName) {
				return parameterName[1] === undefined ? true : decodeURIComponent(parameterName[1]);
			}
		}
		return undefined;
	}

	// Scroll to an anchor element inside #modal-content if present.
	function scrollToAnchor(postAnchor) {
		if (!postAnchor) {
			return;
		}
		setTimeout(function () {
			var $target = $('#modal-content').find(postAnchor).first();
			if ($target.length) {
				var offset = $target.offset();
				if (offset) {
					$('.modal-wrapper').animate({ scrollTop: offset.top }, 300);
				}
			}
		}, 200);
	}

	// Build a safe iframe element.
	function createIframeElement(url) {
		if (!isSafeHttpUrl(url)) {
			return $();
		}
		return $('<iframe>', {
			src: url,
			width: '100%',
			height: '600',
			frameborder: '0'
		});
	}

	// Suppress modal link redirect in WP Customizer.
	function modalCustomizer() {
		if (typeof wp !== 'undefined' && typeof wp.customize !== 'undefined') {
			var body = $('body');
			body.off('click.preview');

			body.on(
				'click.preview',
				'a[href]:not(.' + fromPHP.modalLinkClass + ')',
				function (e) {
					var link = $(this);
					e.preventDefault();
					wp.customize.preview.send('scroll', 0);
					wp.customize.preview.send('url', link.prop('href'));
				}
			);
		}
	}

	// Document ready.
	$(function () {
		if (typeof window.fromPHP === 'undefined') {
			return;
		}

		var $window = $(window);
		var $document = $(document);
		var scrollPos = 0;
		var currentURL =
			window.location.pathname + window.location.search + window.location.hash;
		var disablePopup = Boolean(window.MSInputMethodContext && document.documentMode);
		var breakpoint = parseInt(fromPHP.breakpoint, 10) || 0;
		var loaderUrl = String(fromPHP.pluginUrl || '').replace(/\/+$/, '') + '/images/loading.gif';

		function buildLoader() {
			return $('<img>', {
				class: 'loading',
				src: loaderUrl,
				alt: ''
			});
		}

		// Show modal functionality.
		function showModal(postLink, external) {
			scrollPos = window.scrollY || document.documentElement.scrollTop || 0;
			if (fromPHP.disableScrolling) {
				$('body, html').addClass('no-scroll');
			}
			$('.modal-wrapper').addClass('show');
			$('.wp-post-modal').addClass('show');

			setTimeout(function () {
				trapFocus();
			}, 300);

			if (postLink && postLink.length > 0 && !external && isSameOriginUrl(postLink)) {
				window.history.replaceState('', '', postLink);
			}
		}

		// Close modal functionality.
		function hideModal(originalURL) {
			var body = $('body');

			releaseFocusTrap();

			if (body.hasClass('no-scroll')) {
				body.removeClass('no-scroll');
				$('html').removeClass('no-scroll');
				window.scrollTo(0, scrollPos);
			}

			$('.modal-wrapper').removeClass('show').hide();
			$('.wp-post-modal').removeClass('show');
			$('#modal-content').empty();

			if (clickedURL && typeof clickedURL.focus === 'function') {
				clickedURL.focus();
			}

			var nowURL =
				window.location.pathname + window.location.search + window.location.hash;
			if (nowURL !== originalURL) {
				window.history.replaceState('', '', originalURL);
			}
		}

		// Close modal listeners.
		$document
			.on('keyup', function (e) {
				if ((e.key === 'Escape' || e.keyCode === 27) && popupOpen()) {
					hideModal(currentURL);
				}
			})
			.on('click', function (e) {
				if (!popupOpen()) {
					return;
				}
				var $target = $(e.target);
				var currentTargetIsLink =
					e.target instanceof HTMLAnchorElement ||
					$target.closest('.' + fromPHP.modalLinkClass).length > 0;

				if (!currentTargetIsLink) {
					hideModal(currentURL);
				}
			})
			.on('click', '.close-modal', function () {
				if (popupOpen()) {
					hideModal(currentURL);
				}
			})
			.on('click', '.wp-post-modal, .modal-content', function (e) {
				e.stopPropagation();
			});

		// Initialize modal functionality.
		function initModal() {
			if ($window.width() < breakpoint) {
				return;
			}

			var modalUrl = getUrlParameter(fromPHP.modalLinkClass);

			// Open modal from URL query parameter (same-origin URLs only for security).
			if (typeof modalUrl === 'string' && isSameOriginUrl(modalUrl)) {
				if (fromPHP.loader) {
					$('#modal-content').empty().append(buildLoader());
				}

				$.get(modalUrl, function (html) {
					var htmlContent =
						typeof html === 'string' && html.indexOf('<html') > -1
							? $(html).find(fromPHP.containerID).html()
							: html;

					$('#modal-content').html(htmlContent);
				});

				$('.modal-wrapper').fadeIn('fast', function () {
					showModal('', false);
				});
			}

			// Handle clicks on modal links.
			$('body').on('click', '.' + fromPHP.modalLinkClass, function (e) {
				var $trigger = $(this);
				var modalContent = $('#modal-content');
				var $this =
					$trigger.attr('href') !== undefined
						? $trigger
						: $trigger.find('a').first();
				var postLink = $this.attr('href');

				if (!postLink) {
					return;
				}

				var postSlug =
					postLink.lastIndexOf('/#') > -1
						? basename(postLink.substring(0, postLink.lastIndexOf('/#'))) +
							basename(postLink)
						: basename(postLink);
				var hashIndex = postSlug.lastIndexOf('#');
				var postAnchor = hashIndex !== -1 ? postSlug.substring(hashIndex) : false;
				var cleanSlug = hashIndex !== -1 ? postSlug.substring(0, hashIndex) : postSlug;
				var dataDivID = $this.attr('data-div')
					? '#' + $this.attr('data-div')
					: fromPHP.containerID;
				var dataBuddypress = $this.attr('data-buddypress');
				var isExternalLink = $this.isExternal();

				clickedURL = document.activeElement;
				e.preventDefault();

				if (fromPHP.loader) {
					modalContent.empty().append(buildLoader());
				}

				if (isExternalLink) {
					if ($trigger.hasClass('iframe') || fromPHP.iframe) {
						modalContent.empty().append(createIframeElement(postLink));
					} else {
						$.get(postLink)
							.done(function (html) {
								modalContent.html($(html).find(dataDivID).html());
							})
							.fail(function () {
								// Fallback to iframe if cross-origin fetch is blocked by CORS.
								modalContent.empty().append(createIframeElement(postLink));
							});
					}
				} else if (dataBuddypress) {
					modalContent.load(postLink + ' #buddypress');
				} else if ($trigger.hasClass('iframe')) {
					modalContent.empty().append(createIframeElement(postLink));
				} else if (fromPHP.restMethod || $trigger.hasClass('rest')) {
					var restBase =
						fromPHP.restUrl ||
						String(fromPHP.siteUrl || '').replace(/\/+$/, '') +
							'/wp-json/wp-post-modal/v1/any-post-type';
					var separator = restBase.indexOf('?') > -1 ? '&' : '?';

					$.get(restBase + separator + 'slug=' + encodeURIComponent(cleanSlug), function (response) {
						if (response && typeof response.post_content === 'string') {
							$.when(modalContent.html(response.post_content)).done(function () {
								scrollToAnchor(postAnchor);
							});
						}
					});
				} else {
					$.get(postLink, function (html) {
						var $parsed = $(html);
						var $content = $parsed.find(dataDivID);
						var htmlContent =
							typeof html === 'string' && html.indexOf('<html') > -1
								? $content.html()
								: html;

						if ($content.length) {
							$.when(modalContent.html(htmlContent)).done(function () {
								scrollToAnchor(postAnchor);
							});
						} else {
							modalContent.load(postLink, function () {
								modalContent.html($(modalContent.html()).find(dataDivID).html());
								scrollToAnchor(postAnchor);
							});
						}
					});
				}

				$('.modal-wrapper').fadeIn('fast', function () {
					showModal(fromPHP.urlState ? postLink : '', isExternalLink);
				});
			});
		}

		if (!disablePopup) {
			initModal();
		}
	});

	// Window load.
	$(window).on('load', function () {
		if (typeof window.fromPHP !== 'undefined' && fromPHP.customizing) {
			modalCustomizer();
		}
	});
})(jQuery);
