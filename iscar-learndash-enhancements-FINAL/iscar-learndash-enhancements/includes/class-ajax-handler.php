<?php
/**
 * AJAX Handler Class
 */

class ISCAR_LD_Ajax_Handler {
    
    private static $instance = null;
    
    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        // Register AJAX handlers
        add_action( 'wp_ajax_iscar_mark_complete', array( $this, 'mark_lesson_complete' ) );
        add_action( 'wp_ajax_iscar_get_progress', array( $this, 'get_course_progress' ) );
    }
    
    /**
     * Mark lesson as complete via AJAX
     */
    public function mark_lesson_complete() {
        check_ajax_referer( 'iscar_learndash_nonce', 'nonce' );
        
        $lesson_id = isset( $_POST['lesson_id'] ) ? intval( $_POST['lesson_id'] ) : 0;
        $course_id = isset( $_POST['course_id'] ) ? intval( $_POST['course_id'] ) : 0;
        $user_id = get_current_user_id();
        
        if ( ! $lesson_id || ! $course_id || ! $user_id ) {
            wp_send_json_error( array( 'message' => __( 'Invalid parameters', 'iscar-learndash' ) ) );
        }
        
        // Mark as complete
        $result = learndash_process_mark_complete( $user_id, $lesson_id, false, $course_id );
        
        if ( $result ) {
            // Get updated progress
            $progress = learndash_course_progress( array(
                'user_id' => $user_id,
                'course_id' => $course_id,
                'array' => true
            ));
            
            wp_send_json_success( array(
                'message' => __( 'Lesson marked as complete!', 'iscar-learndash' ),
                'progress' => isset( $progress['percentage'] ) ? $progress['percentage'] : 0
            ));
        } else {
            wp_send_json_error( array( 'message' => __( 'Failed to mark lesson as complete', 'iscar-learndash' ) ) );
        }
    }
    
    /**
     * Get course progress via AJAX
     */
    public function get_course_progress() {
        check_ajax_referer( 'iscar_learndash_nonce', 'nonce' );
        
        $course_id = isset( $_POST['course_id'] ) ? intval( $_POST['course_id'] ) : 0;
        $user_id = get_current_user_id();
        
        if ( ! $course_id || ! $user_id ) {
            wp_send_json_error( array( 'message' => __( 'Invalid parameters', 'iscar-learndash' ) ) );
        }
        
        $progress = learndash_course_progress( array(
            'user_id' => $user_id,
            'course_id' => $course_id,
            'array' => true
        ));
        
        wp_send_json_success( array(
            'progress' => isset( $progress['percentage'] ) ? $progress['percentage'] : 0,
            'completed' => isset( $progress['completed'] ) ? $progress['completed'] : 0,
            'total' => isset( $progress['total'] ) ? $progress['total'] : 0
        ));
    }
}
