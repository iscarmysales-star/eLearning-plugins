<?php
/**
 * Progress Tracker Class
 * Handles course progress calculations and tracking
 */

class ISCAR_LD_Progress_Tracker {
    
    private static $instance = null;
    
    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        // Add custom hooks for progress updates
        add_action( 'learndash_lesson_completed', array( $this, 'on_lesson_completed' ), 10, 2 );
        add_action( 'learndash_topic_completed', array( $this, 'on_topic_completed' ), 10, 2 );
    }
    
    /**
     * Triggered when a lesson is completed
     */
    public function on_lesson_completed( $lesson_data ) {
        $user_id = isset( $lesson_data['user'] ) ? $lesson_data['user']->ID : 0;
        $lesson_id = isset( $lesson_data['lesson'] ) ? $lesson_data['lesson']->ID : 0;
        $course_id = isset( $lesson_data['course'] ) ? $lesson_data['course']->ID : 0;
        
        if ( $user_id && $course_id ) {
            $this->check_course_completion( $user_id, $course_id );
        }
    }
    
    /**
     * Triggered when a topic is completed
     */
    public function on_topic_completed( $topic_data ) {
        $user_id = isset( $topic_data['user'] ) ? $topic_data['user']->ID : 0;
        $topic_id = isset( $topic_data['topic'] ) ? $topic_data['topic']->ID : 0;
        $course_id = isset( $topic_data['course'] ) ? $topic_data['course']->ID : 0;
        
        if ( $user_id && $course_id ) {
            $this->check_course_completion( $user_id, $course_id );
        }
    }
    
    /**
     * Check if course is now complete
     */
    private function check_course_completion( $user_id, $course_id ) {
        $progress = learndash_course_progress( array(
            'user_id' => $user_id,
            'course_id' => $course_id,
            'array' => true
        ));
        
        if ( isset( $progress['percentage'] ) && intval( $progress['percentage'] ) === 100 ) {
            // Course completed!
            do_action( 'iscar_course_completed', $user_id, $course_id );
            
            // Send completion email (optional)
            $this->send_completion_email( $user_id, $course_id );
        }
    }
    
    /**
     * Send course completion email
     */
    private function send_completion_email( $user_id, $course_id ) {
        $user = get_userdata( $user_id );
        $course_title = get_the_title( $course_id );
        
        if ( ! $user ) {
            return;
        }
        
        $to = $user->user_email;
        $subject = sprintf( __( 'Congratulations! You completed %s', 'iscar-learndash' ), $course_title );
        
        $message = sprintf(
            __( 'Congratulations %s! You have successfully completed the %s course. Your certificate is now available for download.', 'iscar-learndash' ),
            $user->display_name,
            $course_title
        );
        
        $certificate_link = learndash_get_course_certificate_link( $course_id, $user_id );
        if ( $certificate_link ) {
            $message .= "\n\n" . sprintf( __( 'Download your certificate: %s', 'iscar-learndash' ), $certificate_link );
        }
        
        wp_mail( $to, $subject, $message );
    }
    
    /**
     * Get user progress for a course
     */
    public static function get_user_progress( $user_id, $course_id ) {
        return learndash_course_progress( array(
            'user_id' => $user_id,
            'course_id' => $course_id,
            'array' => true
        ));
    }
}
