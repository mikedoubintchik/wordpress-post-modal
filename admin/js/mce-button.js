(function () {
	'use strict';

	function escapeAttr(value) {
		return String(value || '')
			.replace(/&/g, '&amp;')
			.replace(/"/g, '&quot;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;');
	}

	tinymce.create('tinymce.plugins.wp_post_modal', {
		init: function (ed) {
			ed.addButton('modal_link', {
				title: 'Insert/Edit Popup Link',
				cmd: 'add_modal_link',
				icon: 'dashicons-external'
			});

			ed.addCommand('add_modal_link', function () {
				var anchorText = ed.selection.getContent();
				var node = ed.selection.getNode();
				var currentUrl = '';
				var currentContainer = '';
				var buddypress = '';

				if (node && node.href) {
					currentUrl = node.href;
					currentContainer = node.getAttribute('data-div') || '';
					buddypress = node.getAttribute('data-buddypress') || '';
				}

				ed.windowManager.open({
					title: 'Insert/Edit Popup Link',
					body: [
						{
							type: 'textbox',
							name: 'url',
							value: currentUrl,
							label: 'URL'
						},
						{
							type: 'textbox',
							name: 'text',
							value: anchorText ? anchorText : '',
							label: 'Link Text'
						},
						{
							type: 'container',
							name: 'external',
							html: '<p>If this is an external link, provide the container ID below:</p>'
						},
						{
							type: 'textbox',
							name: 'container',
							value: currentContainer,
							label: 'Container ID'
						},
						{
							type: 'checkbox',
							name: 'buddypress',
							checked: Boolean(buddypress),
							text: 'Is this a BuddyPress profile page?'
						}
					],
					onsubmit: function (e) {
						var container = e.data.container
							? ' data-div="' + escapeAttr(e.data.container) + '"'
							: '';
						var bp = e.data.buddypress ? ' data-buddypress="yes"' : '';
						var link =
							'<a href="' +
							escapeAttr(e.data.url) +
							'" class="modal-link"' +
							container +
							bp +
							'>' +
							escapeAttr(e.data.text) +
							'</a>';
						ed.insertContent(link);
					}
				});
			});
		},

		createControl: function () {
			return null;
		},

		getInfo: function () {
			return {
				longname: 'WP Post Popup',
				author: 'Allure Web Solutions',
				version: '3.8.0'
			};
		}
	});

	tinymce.PluginManager.add('wp_post_modal', tinymce.plugins.wp_post_modal);
})();