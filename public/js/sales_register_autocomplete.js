/**
 * Sales register item & customer autocomplete - uses jQuery explicitly
 */
(function() {
	function init(retries) {
		retries = retries || 0;
		var $ = window.jQuery;
		if (!$ || !$.fn.autocomplete) {
			if (retries < 20) setTimeout(function() { init(retries + 1); }, 100);
			return;
		}
		var item = document.getElementById('item');
		var customer = document.getElementById('customer');
		if (!item || !customer) {
			if (retries < 20) setTimeout(function() { init(retries + 1); }, 100);
			return;
		}

		var itemUrl = item.getAttribute('data-search-url');
		var customerUrl = customer.getAttribute('data-search-url');
		if (!itemUrl || !customerUrl) return;
		if (item.getAttribute('data-autocomplete-init')) return;
		item.setAttribute('data-autocomplete-init', '1');

		$(item).autocomplete({
			source: function(req, res) {
				$.getJSON(itemUrl, { term: req.term }, res).fail(function() { res([]); });
			},
			minLength: 0,
			delay: 150,
			appendTo: 'body',
			select: function(e, ui) {
				$(this).val(ui.item.value);
				$('#add_item_form').submit();
				return false;
			}
		});

		$(customer).autocomplete({
			source: function(req, res) {
				$.getJSON(customerUrl, { term: req.term }, res).fail(function() { res([]); });
			},
			minLength: 0,
			delay: 150,
			appendTo: 'body',
			select: function(e, ui) {
				$(this).val(ui.item.value);
				$('#select_customer_form').submit();
			}
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
