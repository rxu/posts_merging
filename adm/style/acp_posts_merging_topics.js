/**
 *
 * Posts Merging extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

(function($) {
	'use strict';

	function format(template, value) {
		return String(template).replace('%s', value);
	}

	function trim(value) {
		return String(value).replace(/^\s+|\s+$/g, '');
	}

	function TopicPicker($container) {
		this.$container = $container;
		this.$textarea = $container.find('.postsmerging-topics-textarea');
		this.$input = $container.find('.postsmerging-topic-input');
		this.$clearInput = $container.find('.postsmerging-topic-clear-input');
		this.$feedback = $container.find('.postsmerging-topic-feedback');
		this.$suggestions = $container.find('.postsmerging-topic-suggestions');
		this.$empty = $container.find('.postsmerging-topics-empty');
		this.$body = $container.find('.postsmerging-topics-body');
		this.$count = $container.find('.postsmerging-topics-count');
		this.$clear = $container.find('.postsmerging-topics-clear');
		this.$list = $container.find('.postsmerging-topics-list');
		this.$form = $container.closest('form');
		this.$confirm = $('#postsmerging_clear_confirm');
		this.$confirmYes = this.$confirm.find('.postsmerging-clear-confirm');
		this.$confirmNo = this.$confirm.find('.postsmerging-clear-cancel');
		this.url = $container.attr('data-search-url');

		this.lang = {
			count: $container.attr('data-l-count') || '',
			remove: $container.attr('data-l-remove') || '',
			already: $container.attr('data-l-already') || '',
			noResults: $container.attr('data-l-no-results') || '',
			error: $container.attr('data-l-error') || ''
		};

		this.initialList = this.$list.html();
		this.initialValue = this.$textarea.val();
		this.suggestions = [];
		this.lastResults = [];
		this.activeIndex = -1;
		this.lastQuery = '';
		this.request = null;
		this.timer = null;

		this.init();
	}

	TopicPicker.prototype.init = function() {
		var self = this;

		this.$container.addClass('postsmerging-topics-js');

		this.$input.on('input', function() {
			self.refresh();
		});

		this.$clearInput.on('click', function(event) {
			event.preventDefault();
			self.$input.val('');
			self.refresh();
			self.$input.trigger('focus');
		});

		this.$input.on('keydown', function(event) {
			if (event.which === 13) {
				event.preventDefault();
				self.commit();
			} else if (event.which === 27) {
				self.closeSuggestions();
			} else if (event.which === 38) {
				event.preventDefault();
				self.moveActive(-1);
			} else if (event.which === 40) {
				event.preventDefault();
				self.moveActive(1);
			}
		});

		this.$suggestions.on('mousedown', '.postsmerging-topic-suggestion', function(event) {
			event.preventDefault();
			self.choose(parseInt($(this).attr('data-index'), 10));
		});

		this.$list.on('click', '.postsmerging-topic-remove', function(event) {
			event.preventDefault();
			$(this).closest('.postsmerging-topic-row').remove();
			self.sync();
		});

		this.$clear.on('click', function(event) {
			event.preventDefault();
			self.openConfirm();
		});

		this.$confirmYes.on('click', function(event) {
			event.preventDefault();
			self.closeConfirm();
			self.clearList();
		});

		this.$confirmNo.on('click', function(event) {
			event.preventDefault();
			self.closeConfirm();
		});

		this.$form.on('reset', function() {
			window.setTimeout(function() {
				if (self.request) {
					self.request.abort();
					self.request = null;
				}

				window.clearTimeout(self.timer);
				self.$list.html(self.initialList);
				self.$textarea.val(self.initialValue);
				self.$input.val('');
				self.closeSuggestions();
				self.showFeedback('', false);
				self.sync();
			}, 0);
		});

		$(document).on('mousedown', function(event) {
			if (!$(event.target).closest(self.$container).length) {
				self.closeSuggestions();
			}
		});

		$(document).on('keydown', function(event) {
			if (!self.$confirm.is(':visible')) {
				return;
			}

			if (event.which === 13 || event.which === 27) {
				event.preventDefault();
				event.stopImmediatePropagation();
			}

			if (event.which === 13 && document.activeElement !== self.$confirmNo[0]) {
				self.closeConfirm();
				self.clearList();
			} else if (event.which === 13 || event.which === 27) {
				self.closeConfirm();
			}
		});

		this.sync();
	};

	TopicPicker.prototype.query = function() {
		return trim(this.$input.val());
	};

	TopicPicker.prototype.refresh = function() {
		var self = this;
		var query = this.query();

		this.updateState();
		this.applyFilter();
		this.showFeedback('', false);
		window.clearTimeout(this.timer);

		if (!query) {
			this.closeSuggestions();
			return;
		}

		if (/^[0-9]+$/.test(query)) {
			this.search(query);
			return;
		}

		this.timer = window.setTimeout(function() {
			self.search(query);
		}, 250);
	};

	TopicPicker.prototype.commit = function() {
		var self = this;
		var query = this.query();

		if (!query) {
			return;
		}

		if (this.lastQuery === query) {
			if (this.suggestions.length) {
				this.choose(this.activeIndex >= 0 ? this.activeIndex : 0);
			} else if (this.lastResults.length) {
				this.showFeedback(this.lang.already, false);
			} else {
				this.showFeedback(this.lang.noResults, true);
			}

			return;
		}

		this.search(query, function(topics, addable) {
			if (addable.length) {
				self.choose(0);
			} else if (topics.length) {
				self.showFeedback(self.lang.already, false);
			} else {
				self.showFeedback(self.lang.noResults, true);
			}
		});
	};

	TopicPicker.prototype.search = function(query, done) {
		var self = this;

		if (this.request) {
			this.request.abort();
		}

		this.request = $.ajax({
			url: this.url,
			data: {
				q: query
			},
			dataType: 'json'
		}).done(function(data) {
			self.request = null;

			if (self.query() !== query) {
				return;
			}

			var topics = (data && data.success && data.topics) ? data.topics : [];

			self.lastQuery = query;
			self.lastResults = topics;
			self.renderSuggestions(topics);

			if (done) {
				done(topics, self.suggestions);
			}
		}).fail(function(request, status) {
			self.request = null;

			if (status === 'abort') {
				return;
			}

			self.closeSuggestions();
			self.showFeedback(self.lang.error, true);
		});
	};

	TopicPicker.prototype.renderSuggestions = function(topics) {
		var self = this;
		var addable = [];

		this.$suggestions.empty();
		this.activeIndex = -1;

		$.each(topics, function(index, topic) {
			if (!self.has(topic.topic_id)) {
				addable.push(topic);
			}
		});

		this.suggestions = addable;
		this.$list.find('.postsmerging-topics-nomatch').prop('hidden', true);

		if (!addable.length) {
			this.$suggestions.prop('hidden', true);
			this.$input.attr('aria-expanded', 'false').removeAttr('aria-activedescendant');

			if (!topics.length) {
				$('<div>')
					.addClass('postsmerging-topic-suggestions-empty')
					.text(this.lang.noResults)
					.appendTo(this.$suggestions);
				this.$suggestions.prop('hidden', false);
				this.$input.attr('aria-expanded', 'true');
			}

			return;
		}

		$.each(addable, function(index, topic) {
			var $item = $('<div>')
				.addClass('postsmerging-topic-suggestion')
				.attr({
					role: 'option',
					id: 'postsmerging_topic_suggestion_' + index,
					'data-index': index
				});

			$('<span>').addClass('postsmerging-topic-suggestion-id').text('#' + parseInt(topic.topic_id, 10)).appendTo($item);
			$('<span>').addClass('postsmerging-topic-suggestion-title').text(topic.topic_title || ('#' + topic.topic_id)).appendTo($item);

			if (topic.forum_name) {
				$('<span>').addClass('postsmerging-topic-suggestion-forum').attr('title', topic.forum_name).text(topic.forum_name).appendTo($item);
			}

			$('<span>').addClass('postsmerging-topic-suggestion-add').attr('aria-hidden', 'true').text('+').appendTo($item);

			$item.appendTo(self.$suggestions);
		});

		this.$suggestions.prop('hidden', false);
		this.$input.attr('aria-expanded', 'true');
		this.highlight(0);
	};

	TopicPicker.prototype.highlight = function(index) {
		var count = this.suggestions.length;

		if (!count) {
			return;
		}

		index = (index + count) % count;
		this.activeIndex = index;

		var $active = this.$suggestions.find('.postsmerging-topic-suggestion')
			.removeClass('postsmerging-topic-suggestion-active')
			.eq(index)
			.addClass('postsmerging-topic-suggestion-active');

		this.$input.attr('aria-activedescendant', 'postsmerging_topic_suggestion_' + index);

		if ($active[0] && $active[0].scrollIntoView) {
			$active[0].scrollIntoView({block: 'nearest'});
		}
	};

	TopicPicker.prototype.moveActive = function(step) {
		if (!this.suggestions.length || this.$suggestions.prop('hidden')) {
			return;
		}

		this.highlight((this.activeIndex < 0 ? 0 : this.activeIndex) + step);
	};

	TopicPicker.prototype.closeSuggestions = function() {
		this.suggestions = [];
		this.lastResults = [];
		this.activeIndex = -1;
		this.lastQuery = '';
		this.$suggestions.empty().prop('hidden', true);
		this.$input.attr('aria-expanded', 'false').removeAttr('aria-activedescendant');
		this.applyFilter();
	};

	TopicPicker.prototype.openConfirm = function() {
		if (!this.$list.find('.postsmerging-topic-row').length) {
			return;
		}

		phpbb.alert.open(this.$confirm);
		this.$confirmYes.trigger('focus');
	};

	TopicPicker.prototype.closeConfirm = function() {
		phpbb.alert.close(this.$confirm, true);
	};

	TopicPicker.prototype.clearList = function() {
		this.$list.find('.postsmerging-topic-row').remove();
		this.sync();
	};

	TopicPicker.prototype.choose = function(index) {
		var topic = this.suggestions[index];

		if (!topic) {
			return;
		}

		if (this.has(topic.topic_id)) {
			this.showFeedback(this.lang.already, false);
			this.closeSuggestions();
			return;
		}

		this.addTopic(topic);
	};

	TopicPicker.prototype.has = function(topicId) {
		var id = parseInt(topicId, 10);

		return this.$list.find('.postsmerging-topic-row').filter(function() {
			return parseInt($(this).attr('data-topic-id'), 10) === id;
		}).length > 0;
	};

	TopicPicker.prototype.addTopic = function(topic) {
		var id = parseInt(topic.topic_id, 10);

		if (!id || this.has(id)) {
			return;
		}

		var $row = $('<div>')
			.addClass('postsmerging-topic-row')
			.attr('data-topic-id', id);

		$('<span>').addClass('postsmerging-topic-id').text('#' + id).appendTo($row);
		$('<span>').addClass('postsmerging-topic-title').text(topic.topic_title || ('#' + id)).appendTo($row);

		if (topic.forum_name) {
			$('<span>').addClass('postsmerging-topic-forum').attr('title', topic.forum_name).text(topic.forum_name).appendTo($row);
		}

		$('<button>')
			.attr({
				type: 'button',
				'class': 'postsmerging-topic-remove',
				title: format(this.lang.remove, id),
				'aria-label': format(this.lang.remove, id)
			})
			.html('&times;')
			.appendTo($row);

		this.insertRow($row, id);

		this.$input.val('');
		this.closeSuggestions();
		this.showFeedback('', false);
		this.sync();
		this.scrollToRow($row);
	};

	TopicPicker.prototype.insertRow = function($row, id) {
		var $next = null;

		this.$list.find('.postsmerging-topic-row').each(function() {
			if (parseInt($(this).attr('data-topic-id'), 10) > id) {
				$next = $(this);
				return false;
			}
		});

		if ($next) {
			$row.insertBefore($next);
			return;
		}

		var $anchor = this.$list.find('.postsmerging-topics-nomatch');

		if ($anchor.length) {
			$row.insertBefore($anchor);
		} else {
			this.$list.append($row);
		}
	};

	TopicPicker.prototype.scrollToRow = function($row) {
		if ($row[0] && $row[0].scrollIntoView) {
			$row[0].scrollIntoView(false);
		}
	};

	TopicPicker.prototype.applyFilter = function() {
		var query = trim(String(this.$input.val()).toLowerCase());
		var visible = 0;

		this.$list.find('.postsmerging-topic-row').each(function() {
			var $row = $(this);
			var topicId = String($row.attr('data-topic-id') || '');
			var title = $row.find('.postsmerging-topic-title').text().toLowerCase();
			var match = !query || topicId.indexOf(query) !== -1 || title.indexOf(query) !== -1;

			$row.toggle(match);

			if (match) {
				visible++;
			}
		});

		this.$list.find('.postsmerging-topics-nomatch').prop('hidden', !(query && visible === 0));
	};

	TopicPicker.prototype.updateState = function() {
		var total = this.$list.find('.postsmerging-topic-row').length;

		this.$count.text(format(this.lang.count, total));
		this.$body.prop('hidden', total === 0);
		this.$empty.prop('hidden', total > 0);
		this.$clear.prop('hidden', total < 2);
		this.$clearInput.prop('hidden', String(this.$input.val()).length === 0);
	};

	TopicPicker.prototype.showFeedback = function(message, isError) {
		this.$feedback
			.text(message || '')
			.toggleClass('postsmerging-topic-error', !!isError)
			.prop('hidden', !message);
	};

	TopicPicker.prototype.sync = function() {
		var ids = [];

		this.$list.find('.postsmerging-topic-row').each(function() {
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
		this.updateState();
		this.applyFilter();
	};

	$(function() {
		$('.postsmerging-topics').each(function() {
			new TopicPicker($(this));
		});
	});
})(jQuery);
