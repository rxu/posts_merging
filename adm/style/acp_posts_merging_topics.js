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
		this.$empty = $container.find('.postsmerging-topics-empty');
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
			error: $container.attr('data-l-error') || '',
			remove: $container.attr('data-l-remove') || ''
		};

		this.initialList = this.$list.html();
		this.initialValue = this.$textarea.val();

		this.init();
	}

	TopicPicker.prototype.init = function() {
		var self = this;

		this.$container.addClass('postsmerging-topics-js');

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

		this.$list.on('click', '.postsmerging-topic-remove', function(event) {
			event.preventDefault();
			$(this).closest('li').remove();
			self.sync();
		});

		this.$form.on('reset', function() {
			window.setTimeout(function() {
				self.$list.html(self.initialList);
				self.$textarea.val(self.initialValue);
				self.showFeedback('', false);
				self.sync();
			}, 0);
		});

		this.sync();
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
		return this.$list.find('li[data-topic-id="' + parseInt(topicId, 10) + '"]').length > 0;
	};

	TopicPicker.prototype.addTopic = function(topic) {
		var $item = $('<li>').attr('data-topic-id', parseInt(topic.topic_id, 10));
		var title = topic.topic_title || ('#' + topic.topic_id);

		$('<span>').addClass('postsmerging-topic-title').text(title).appendTo($item);

		if (topic.forum_name) {
			$('<span>').addClass('postsmerging-topic-forum').text(' ' + topic.forum_name).appendTo($item);
		}

		this.addRemove($item);
		this.$list.append($item);
		this.sync();
	};

	TopicPicker.prototype.addPlaceholder = function(topicId) {
		var $item = $('<li>')
			.addClass('postsmerging-topic-missing')
			.attr('data-topic-id', parseInt(topicId, 10));

		$('<span>')
			.addClass('postsmerging-topic-title')
			.text(format(this.lang.topicNotFound, topicId))
			.appendTo($item);

		this.addRemove($item);
		this.$list.append($item);
		this.sync();
	};

	TopicPicker.prototype.addRemove = function($item) {
		$('<button>')
			.attr({
				type: 'button',
				'class': 'button2 postsmerging-topic-remove',
				'aria-label': this.lang.remove
			})
			.text(this.lang.remove)
			.appendTo($item);
	};

	TopicPicker.prototype.showFeedback = function(message, isError) {
		this.$feedback
			.text(message || '')
			.toggleClass('postsmerging-topic-error', !!isError)
			.toggle(!!message);
	};

	TopicPicker.prototype.sync = function() {
		var ids = [];

		this.$list.find('li[data-topic-id]').each(function() {
			var topicId = parseInt($(this).attr('data-topic-id'), 10);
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
		this.$empty.toggle(ids.length === 0);
	};

	$(function() {
		$('.postsmerging-topics').each(function() {
			new TopicPicker($(this));
		});
	});
})(jQuery);
