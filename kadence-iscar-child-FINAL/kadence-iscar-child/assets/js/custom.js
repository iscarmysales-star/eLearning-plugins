/**
 * ISCAR LearnDash Custom JavaScript
 */

(function($) {
    'use strict';

    // Toggle module expand/collapse
    window.toggleModule = function(header) {
        const $header = $(header);
        const $card = $header.closest('.module-card, .module-section');
        const $lessons = $card.find('.module-lessons, .topics-list');
        
        $header.toggleClass('active');
        $lessons.toggleClass('expanded');
    };

    // Expand/Collapse All Modules
    window.expandAll = function() {
        const $allLessons = $('.module-lessons');
        const $allHeaders = $('.module-header');
        const $btn = $('.expand-all-btn span:last-child');
        
        const isAnyExpanded = $allLessons.hasClass('expanded');
        
        if (isAnyExpanded) {
            $allLessons.removeClass('expanded');
            $allHeaders.removeClass('active');
            $btn.text('Expand All');
        } else {
            $allLessons.addClass('expanded');
            $allHeaders.addClass('active');
            $btn.text('Collapse All');
        }
    };

    // Mark lesson as complete (handled by plugin)
    window.markComplete = function(lessonId, courseId) {
        const button = $('.mark-complete-btn');
        
        // Disable button during processing
        button.prop('disabled', true).css('opacity', '0.6');
        
        // Trigger custom event that plugin will handle
        $(document).trigger('iscar_mark_complete', [lessonId, courseId]);
    };

    // Document ready
    $(document).ready(function() {
        
        // Topic items in sidebar
        $('.topic-item').on('click', function() {
            const $this = $(this);
            
            // Don't navigate if locked
            if ($this.find('.topic-status').hasClass('locked')) {
                return false;
            }
            
            const topicUrl = $this.data('topic-url');
            if (topicUrl) {
                window.location.href = topicUrl;
            }
        });

        // Smooth scroll for content anchors
        $('a[href^="#"]').on('click', function(e) {
            const target = $(this.getAttribute('href'));
            if (target.length) {
                e.preventDefault();
                $('html, body').stop().animate({
                    scrollTop: target.offset().top - 100
                }, 500);
            }
        });

        // Auto-expand current module in sidebar
        $('.topic-item.active').each(function() {
            $(this).closest('.module-section')
                .find('.module-header-sidebar')
                .addClass('active')
                .end()
                .find('.topics-list')
                .addClass('expanded');
        });
    });

})(jQuery);
