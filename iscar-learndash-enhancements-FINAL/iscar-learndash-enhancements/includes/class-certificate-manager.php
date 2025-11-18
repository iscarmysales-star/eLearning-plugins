<?php
/**
 * Certificate Manager Class
 */

class ISCAR_LD_Certificate_Manager {
    
    private static $instance = null;
    
    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        // Add certificate download button to course pages
        add_action( 'iscar_course_completed', array( $this, 'on_course_completed' ), 10, 2 );
    }
    
    /**
     * Handle course completion
     */
    public function on_course_completed( $user_id, $course_id ) {
        // Log completion
        $this->log_completion( $user_id, $course_id );
    }
    
    /**
     * Log course completion
     */
    private function log_completion( $user_id, $course_id ) {
        $completion_date = current_time( 'mysql' );
        add_user_meta( $user_id, '_course_completed_' . $course_id, $completion_date, true );
    }
    
    /**
     * Check if user can download certificate
     */
    public static function can_download_certificate( $user_id, $course_id ) {
        if ( ! sfwd_lms_has_access( $course_id, $user_id ) ) {
            return false;
        }
        
        $progress = learndash_course_progress( array(
            'user_id' => $user_id,
            'course_id' => $course_id,
            'array' => true
        ));
        
        return ( isset( $progress['percentage'] ) && intval( $progress['percentage'] ) === 100 );
    }
}
