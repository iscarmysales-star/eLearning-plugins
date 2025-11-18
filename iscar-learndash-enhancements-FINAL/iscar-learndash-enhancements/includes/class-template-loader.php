<?php
/**
 * Template Loader Class
 * Handles loading custom LearnDash templates from child theme
 */

class ISCAR_LD_Template_Loader {
    
    private static $instance = null;
    
    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        // Override LearnDash templates
        add_filter( 'template_include', array( $this, 'course_template_loader' ), 99 );
        add_filter( 'template_include', array( $this, 'lesson_template_loader' ), 99 );
        add_filter( 'template_include', array( $this, 'topic_template_loader' ), 99 );
        
        // Bypass intermediate lesson list pages
        add_action( 'template_redirect', array( $this, 'bypass_lesson_list' ), 5 );
    }
    
    /**
     * Load custom course template
     */
    public function course_template_loader( $template ) {
        if ( is_singular( 'sfwd-courses' ) ) {
            $custom_template = locate_template( array(
                'learndash/ld30/single-sfwd-courses.php',
                'single-sfwd-courses.php'
            ));
            
            if ( $custom_template ) {
                return $custom_template;
            }
        }
        return $template;
    }
    
    /**
     * Load custom lesson template with sidebar
     */
    public function lesson_template_loader( $template ) {
        if ( is_singular( 'sfwd-lessons' ) ) {
            $custom_template = locate_template( array(
                'learndash/ld30/single-sfwd-lessons.php',
                'single-sfwd-lessons.php'
            ));
            
            if ( $custom_template ) {
                return $custom_template;
            }
        }
        return $template;
    }
    
    /**
     * Load custom topic template with sidebar
     */
    public function topic_template_loader( $template ) {
        if ( is_singular( 'sfwd-topic' ) ) {
            $custom_template = locate_template( array(
                'learndash/ld30/single-sfwd-topic.php',
                'single-sfwd-topic.php'
            ));
            
            if ( $custom_template ) {
                return $custom_template;
            }
        }
        return $template;
    }
    
    /**
     * Bypass intermediate lesson list pages
     * Redirect directly to course page instead
     */
    public function bypass_lesson_list() {
        global $post;
        
        // Check if we're on a lessons archive or lesson list
        if ( is_post_type_archive( 'sfwd-lessons' ) || is_tax( 'ld_lesson_category' ) ) {
            $course_id = isset( $_GET['course_id'] ) ? intval( $_GET['course_id'] ) : 0;
            
            if ( $course_id ) {
                // Redirect to course page instead
                wp_safe_redirect( get_permalink( $course_id ) );
                exit;
            }
        }
    }
}
