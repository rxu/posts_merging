/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2020, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

(function($) {
	'use strict';

	function format(template, value) {
		return String(template).replace('%s', value);
	}

	function TopicPicker($container) {
		this.$container = $container;
		this.$textarea = $container.find('.postsmerging-topics-textarea');
		this.$list = $container.find('.postsmerging-topics-list');
		this.$filter = $container.find('.postsmerging-topics-filter');
		this.$selectAll = $container.find('.postsmerging-topics-select-all');
		this.$deselectAll = $container.find('.postsmerging-topics-deselect-all');
		this.$input = $container.find('.postsmerging-topic-input');
		this.$add = $container.find('.postsmerging-topic-add');
		this.$feedback = $container.find('.postsmerging-topic-feedback');
		this.$form = $container.closest('form');
		this.url = $container.attr('data-url');

		this.lang = {
			invalid: $container.attr('data-l-invalid') || '',
			notFound: $container.attr('data-l-not-found') || '',
			topicNotFound: $container.attr('data-l-topic-not-found') || '',
			forbidden: $container.attr('data-l-forbidden') || '',
			already: $container.attr('data-l-already') || '',
			error: $container.attr('data-l-error') || ''
		};

		this.initialList = this.$list.html();
		this.initialValue = this.$textarea.val();

		this.init();
	}

	TopicPicker.prototype.init = function() {
		var self = this;

		this.$add.on('click', function(event) {
			event.preventDefault();
			self.lookup();
		});

		this.$input.on('keydown', function(event) {
			if (event.which === 13) {
				event.preventDefault();
				self.lookup();
			}
		});

		this.$list.on('change', '.postsmerging-topic-checkbox', function() {
			self.sync();
		});

		this.$filter.on('input', function() {
			self.applyFilter();
		});

		this.$filter.on('keydown', function(event) {
			if (event.which === 13) {
				event.preventDefault();
			}
		});

		this.$selectAll.on('click', function(event) {
			event.preventDefault();
			self.setAllChecked(true);
		});

		this.$deselectAll.on('click', function(event) {
			event.preventDefault();
			self.setAllChecked(false);
		});

		this.$form.on('reset', function() {
			window.setTimeout(function() {
				self.$list.html(self.initialList);
				self.$textarea.val(self.initialValue);
				self.$filter.val('');
				self.showFeedback('', false);
				self.sync();
				self.applyFilter();
			}, 0);
		});

		this.sync();
		this.applyFilter();
		this.$container.addClass('postsmerging-topics-js');
	};

	TopicPicker.prototype.lookup = function() {
		var self = this;
		var topicId = String(this.$input.val()).replace(/^\s+|\s+$/g, '');

		if (!/^[1-9][0-9]*$/.test(topicId)) {
			this.showFeedback(this.lang.invalid, true);
			return;
		}

		this.$add.prop('disabled', true);

		$.ajax({
			url: this.url,
			data: {
				topic_id: topicId
			},
			dataType: 'json'
		}).done(function(data) {
			if (data && data.success && data.topic) {
				if (self.has(data.topic.topic_id)) {
					self.showFeedback(self.lang.already, false);
				} else {
					self.addTopic(data.topic);
					self.$input.val('');
					self.showFeedback('', false);
				}
			} else if (data && data.reason === 'forbidden') {
				self.showFeedback(self.lang.forbidden, true);
			} else if (data && data.reason === 'not_found') {
				if (!self.has(topicId)) {
					self.addPlaceholder(topicId);
				}
				self.$input.val('');
				self.showFeedback(format(self.lang.notFound, topicId), true);
			} else {
				self.showFeedback(self.lang.error, true);
			}
		}).fail(function() {
			self.showFeedback(self.lang.error, true);
		}).always(function() {
			self.$add.prop('disabled', false);
		});
	};

	TopicPicker.prototype.has = function(topicId) {
		return this.$list.find('.postsmerging-topic-row[data-topic-id="' + parseInt(topicId, 10) + '"]').length > 0;
	};

	TopicPicker.prototype.addTopic = function(topic) {
		var topicId = parseInt(topic.topic_id, 10);
		var title = topic.topic_title || ('#' + topicId);
		var $row = $('<label>')
			.addClass('postsmerging-topic-row')
			.attr('data-topic-id', topicId);

		$('<input>')
			.attr({
				type: 'checkbox',
				'class': 'postsmerging-topic-checkbox',
				value: topicId
			})
			.prop('checked', true)
			.appendTo($row);

		$('<span>').addClass('postsmerging-topic-id').text('#' + topicId).appendTo($row);
		$('<span>').addClass('postsmerging-topic-title').text(title).appendTo($row);

		if (topic.forum_name) {
			$('<span>').addClass('postsmerging-topic-forum').text(topic.forum_name).appendTo($row);
		}

		this.$list.append($row);
		this.sync();
		this.scrollToRow($row);
		this.$filter.val('');
		this.applyFilter();
	};

	TopicPicker.prototype.addPlaceholder = function(topicId) {
		var id = parseInt(topicId, 10);
		var $row = $('<label>')
			.addClass('postsmerging-topic-row postsmerging-topic-missing')
			.attr('data-topic-id', id);

		$('<input>')
			.attr({
				type: 'checkbox',
				'class': 'postsmerging-topic-checkbox',
				value: id
			})
			.prop('checked', true)
			.appendTo($row);

		$('<span>').addClass('postsmerging-topic-id').text('#' + id).appendTo($row);
		$('<span>')
			.addClass('postsmerging-topic-title')
			.text(this.lang.topicNotFound)
			.appendTo($row);

		this.$list.append($row);
		this.sync();
		this.scrollToRow($row);
		this.$filter.val('');
		this.applyFilter();
	};

	TopicPicker.prototype.scrollToRow = function($row) {
		if ($row[0] && $row[0].scrollIntoView) {
			$row[0].scrollIntoView(false);
		}
	};

	TopicPicker.prototype.setAllChecked = function(checked) {
		this.$list.find('.postsmerging-topic-checkbox').prop('checked', checked);
		this.sync();
	};

	TopicPicker.prototype.applyFilter = function() {
		var query = String(this.$filter.val()).toLowerCase().replace(/^\s+|\s+$/g, '');
		var visible = 0;
		var total = 0;

		this.$list.find('.postsmerging-topic-row').each(function() {
			var $row = $(this);
			var topicId = String($row.attr('data-topic-id') || '');
			var title = $row.find('.postsmerging-topic-title').text().toLowerCase();
			var match = !query || topicId.indexOf(query) !== -1 || title.indexOf(query) !== -1;

			$row.toggle(match);
			total++;
			if (match) {
				visible++;
			}
		});

		this.$list.find('.postsmerging-topics-empty').toggle(total === 0);
		this.$list.find('.postsmerging-topics-nomatch').toggle(!!query && total > 0 && visible === 0);
	};

	TopicPicker.prototype.showFeedback = function(message, isError) {
		this.$feedback
			.text(message || '')
			.toggleClass('postsmerging-topic-error', !!isError)
			.toggle(!!message);
	};

	TopicPicker.prototype.sync = function() {
		var ids = [];

		this.$list.find('.postsmerging-topic-checkbox:checked').each(function() {
			var topicId = parseInt($(this).val(), 10);
			if (topicId > 0) {
				ids.push(topicId);
			}
		});

		ids = ids.filter(function(value, index, values) {
			return values.indexOf(value) === index;
		});
		ids.sort(function(a, b) {
			return a - b;
		});

		this.$textarea.val(ids.join(','));
		this.$list.find('.postsmerging-topics-empty').toggle(this.$list.find('.postsmerging-topic-row').length === 0);
	};

	$(function() {
		$('.postsmerging-topics').each(function() {
			new TopicPicker($(this));
		});
	});
})(jQuery);
