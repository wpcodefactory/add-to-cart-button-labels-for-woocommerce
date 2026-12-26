/* Add to Cart Button Labels admin: switch text, insert chips, confirm, Quick Edit values. Works without it too. */
(function ($) {
	'use strict';
	var last = null;

	// Switch state text follows the checkbox.
	$(document).on('change', '.wpf-atc-switch input', function () {
		var $s = $(this).closest('.wpf-atc-switch').find('.state');
		$s.text(this.checked ? ($s.data('on') || 'On') : ($s.data('off') || 'Off'));
	});

	// Insert chips: into the label field last focused (else the first one on the page).
	$(document).on('focus', '.wpf-atc-label-input', function () { last = this; });
	$(document).on('click', '.wpf-atc-chip', function () {
		var el = last || $('.wpf-atc-label-input').get(0);
		if (!el) { return; }
		var code = $(this).data('insert'), s = el.selectionStart || el.value.length, e = el.selectionEnd || el.value.length;
		var pad = (s > 0 && el.value.charAt(s - 1) !== ' ') ? ' ' : '';
		el.value = el.value.slice(0, s) + pad + code + el.value.slice(e);
		el.focus();
		el.selectionStart = el.selectionEnd = s + pad.length + code.length;
	});

	// Phone: show the open tab when the tab row scrolls sideways.
	$('.wpf-atc-header__tabs, .wpf-atc-header__subtabs').each(function () {
		var $cur = $(this).find('a.current');
		if ($cur.length && this.scrollWidth > this.clientWidth) {
			this.scrollLeft = $cur.position().left + this.scrollLeft - 12;
		}
	});

	// Confirm before removing.
	$(document).on('click', '[data-confirm]', function (ev) {
		if (!window.confirm($(this).data('confirm'))) { ev.preventDefault(); }
	});

	// Quick Edit: fill our fields from the row.
	if (window.inlineEditPost && inlineEditPost.edit) {
		var edit = inlineEditPost.edit;
		inlineEditPost.edit = function (id) {
			edit.apply(this, arguments);
			var postId = typeof id === 'object' ? parseInt(this.getId(id), 10) : id;
			var $d = $('#post-' + postId).find('.alg-wc-atcbl-quick-data');
			var $row = $('#edit-' + postId);
			$row.find('input[name="alg_wc_atcbl_quick_single"]').val($d.data('single') || '');
			$row.find('input[name="alg_wc_atcbl_quick_archive"]').val($d.data('archive') || '');
		};
	}
})(jQuery);
