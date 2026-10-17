(function ($) {
	'use strict';
	$(function () {
		var menuLink = $('#menu-settings a[href="options-general.php?page=sticel-analytics"]');
		if (menuLink.length && !sticelAnalyticsPromotion.seen) {
			menuLink.addClass('sticel-analytics-indicator');
			$('#menu-settings > a .wp-menu-name').addClass('sticel-analytics-indicator');
		}
		menuLink.on('click', function (event) {
			event.preventDefault();
			tb_show($(this).text(), '#TB_inline?width=640&height=540&inlineId=sticel-analytics-modal');
			$('#TB_window').addClass('sticel-analytics-window');
			$('#TB_closeWindowButton').trigger('focus');
			$('.sticel-analytics-indicator').removeClass('sticel-analytics-indicator');
			if (!sticelAnalyticsPromotion.seen) {
				$.post(sticelAnalyticsPromotion.ajaxUrl, {
					action: 'sticel_analytics_seen',
					nonce: sticelAnalyticsPromotion.nonce
				}).done(function (response) {
					if (response.success) {
						sticelAnalyticsPromotion.seen = true;
					}
				});
			}
		});
		$(document).on('click', '.sticel-analytics-enable', function () {
			var button = $(this);
			var status = button.siblings('.sticel-analytics-status');
			button.prop('disabled', true).attr('aria-busy', 'true').addClass('is-loading').text(sticelAnalyticsPromotion.loading);
			status.text('');
			function failed(message) {
				button.prop('disabled', false).removeAttr('aria-busy').removeClass('is-loading').text('View');
				status.text(message || sticelAnalyticsPromotion.error);
			}
			$.post(sticelAnalyticsPromotion.ajaxUrl, {
				action: 'sticel_analytics_enable', nonce: sticelAnalyticsPromotion.enableNonce
			}).done(function (response) {
				if (!response.success) {
					failed(response.data && response.data.message);
					return;
				}
				button.removeClass('is-loading').removeAttr('aria-busy').text(sticelAnalyticsPromotion.active);
				window.setTimeout(function () { window.location.assign(response.data.url); }, 700);
			}).fail(function (xhr) {
				var response = xhr.responseJSON;
				failed(response && response.data && response.data.message);
			});
		});
		$(document).on('tb_unload', '#TB_window', function () {
			menuLink.trigger('focus');
		});
	});
})(jQuery);
