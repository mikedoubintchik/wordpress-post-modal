(function ($) {
	'use strict';

	$(function () {
		$(document).on('click', '.admin-notice-installed .notice-dismiss', function () {
			if (typeof window.fromAdminPHP === 'undefined') {
				return;
			}

			$.ajax({
				url: window.fromAdminPHP.ajaxurl,
				type: 'POST',
				data: {
					action: 'dismiss_admin_notice_installed',
					nonce: window.fromAdminPHP.nonce
				}
			});
		});
	});
})(jQuery);
