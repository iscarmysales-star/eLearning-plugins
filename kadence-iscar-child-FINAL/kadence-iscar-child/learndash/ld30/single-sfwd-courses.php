<?php
/**
 * Template for displaying a single LearnDash Course
 * 
 * This template will be used for: /courses/course-name/
 * 
 * @package Kadence_ISCAR_Child
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

// Get course ID
$course_id = get_the_ID();
$user_id = get_current_user_id();

// Get enrollment status
$is_enrolled = false;
$is_logged_in = is_user_logged_in();

if ( $is_logged_in ) {
    $is_enrolled = sfwd_lms_has_access( $course_id, $user_id );
}

// Get course progress
$progress = 0;
$progress_data = array();
$completed_lessons = 0;
$total_lessons = 0;

if ( $is_enrolled ) {
    $progress_data = learndash_course_progress( array(
        'user_id' => $user_id,
        'course_id' => $course_id,
        'array' => true
    ));
    $progress = isset( $progress_data['percentage'] ) ? intval( $progress_data['percentage'] ) : 0;
    $completed_lessons = isset( $progress_data['completed'] ) ? intval( $progress_data['completed'] ) : 0;
    $total_lessons = isset( $progress_data['total'] ) ? intval( $progress_data['total'] ) : 0;
} else {
    // Count total lessons/topics for non-enrolled users
    $course_lessons = learndash_get_course_lessons_list( $course_id );
    if ( ! empty( $course_lessons ) ) {
        foreach ( $course_lessons as $lesson ) {
            $total_lessons++;
            $topics = learndash_get_topic_list( $lesson['post']->ID, $course_id );
            if ( ! empty( $topics ) ) {
                $total_lessons += count( $topics );
            }
        }
    }
}

// Calculate remaining
$remaining_lessons = max( 0, $total_lessons - $completed_lessons );

$is_complete = ( $progress == 100 );

// Get certificate link
$certificate_link = '';
if ( $is_complete ) {
    $certificate_link = learndash_get_course_certificate_link( $course_id, $user_id );
}
?>

<div class="iscar-learndash-wrapper">
    
    <!-- Course Header -->
    <div class="course-header">
        <div class="header-content">
            <h1 class="course-title"><?php the_title(); ?></h1>
            
            <?php if ( $is_enrolled ) : ?>
                <div class="status-badge enrolled">
                    <span>✓</span> You're Enrolled
                </div>
            <?php endif; ?>
            
            <div class="course-description">
                <?php echo wp_kses_post( get_the_excerpt() ); ?>
            </div>
            
            <div class="course-stats">
                <div class="stat-item">
                    <span>📚</span>
                    <span><?php echo count( learndash_get_course_steps( $course_id ) ); ?> Modules</span>
                </div>
                <div class="stat-item">
                    <span>📝</span>
                    <span><?php echo $total_lessons; ?> Lessons</span>
                </div>
                <div class="stat-item">
                    <span>❓</span>
                    <span><?php echo count( learndash_get_course_quiz_list( $course_id ) ); ?> Quizzes</span>
                </div>
                <?php
                // Get course duration (if set in custom field)
                $duration = get_post_meta( $course_id, '_course_duration', true );
                if ( $duration ) :
                ?>
                <div class="stat-item">
                    <span>⏱️</span>
                    <span><?php echo esc_html( $duration ); ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if ( $is_enrolled ) : ?>
    <!-- Certificate & Progress Section -->
    <div class="progress-section">
        <div class="progress-card">
            <div style="flex: 1; min-width: 300px;">
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
                    <div style="font-size: 48px;"><?php echo $is_complete ? '🎉' : '🏆'; ?></div>
                    <div>
                        <h3 style="font-size: 24px; color: <?php echo $is_complete ? '#48bb78' : '#223463'; ?>; margin-bottom: 5px; font-weight: 700;">
                            <?php echo $is_complete ? 'Congratulations! Course Completed' : 'Complete & Earn Your Certificate'; ?>
                        </h3>
                        <p style="font-size: 16px; color: #6B7280; margin: 0;">
                            <?php echo $is_complete ? 'Your professional certificate is ready to download' : 'Finish all lessons to unlock your professional certificate'; ?>
                        </p>
                    </div>
                </div>
                
                <!-- Progress Bar -->
                <div style="margin-bottom: 15px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                        <span style="font-size: 14px; color: #6B7280;">Course Progress</span>
                        <span style="font-size: 18px; font-weight: 700; color: #223463;"><?php echo $progress; ?>%</span>
                    </div>
                    <div style="width: 100%; height: 12px; background: #E5E7EB; border-radius: 20px; overflow: hidden;">
                        <div class="progress-bar-fill <?php echo $is_complete ? 'complete' : ''; ?>" style="width: <?php echo $progress; ?>%;"></div>
                    </div>
                </div>

                <div style="font-size: 14px; color: #6B7280;">
                    <strong>Last activity:</strong> <?php echo esc_html( learndash_user_group_enrolled_to_course_from( $user_id, $course_id, get_current_blog_id(), 'F j, Y g:i a' ) ); ?>
                </div>

                <!-- Certificate Download Button -->
                <?php if ( $is_complete && $certificate_link ) : ?>
                    <a href="<?php echo esc_url( $certificate_link ); ?>" class="certificate-button" target="_blank" rel="noopener">
                        <span class="certificate-icon">🎓</span>
                        <div class="certificate-text">
                            <span class="certificate-label">🎉 Congratulations!</span>
                            <span class="certificate-title">Download Your Certificate</span>
                        </div>
                    </a>
                <?php else : ?>
                    <button class="certificate-button disabled" disabled title="Complete all lessons to unlock certificate">
                        <span class="certificate-icon">🎓</span>
                        <div class="certificate-text">
                            <span class="certificate-label">Available at 100%</span>
                            <span class="certificate-title">Download Certificate</span>
                        </div>
                    </button>
                <?php endif; ?>
            </div>

            <div style="display: flex; flex-direction: column; gap: 15px;">
                <?php if ( $is_complete ) : ?>
                    <div style="background: #d4edda; padding: 20px; border-radius: 8px; border-left: 4px solid #48bb78;">
                        <div style="font-size: 14px; color: #155724; margin-bottom: 5px;">🎉 Course Completed!</div>
                        <div style="font-size: 18px; font-weight: 700; color: #155724;">Ready to Download</div>
                    </div>
                <?php else : ?>
                    <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; border-left: 4px solid #FFE000;">
                        <div style="font-size: 14px; color: #6B7280; margin-bottom: 5px;">Lessons Completed</div>
                        <div style="font-size: 28px; font-weight: 700; color: #223463;"><?php echo $completed_lessons; ?> / <?php echo $total_lessons; ?></div>
                    </div>
                    <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; border-left: 4px solid #223463;">
                        <div style="font-size: 14px; color: #6B7280; margin-bottom: 5px;">Remaining</div>
                        <div style="font-size: 28px; font-weight: 700; color: #223463;"><?php echo $remaining_lessons; ?> lesson<?php echo $remaining_lessons != 1 ? 's' : ''; ?></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Course Content -->
        <div class="content-section">
            <div class="content-header">
                <h2 class="content-title">Course Content</h2>
                <button class="expand-all-btn" onclick="expandAll()">
                    <span>▼</span>
                    <span>Expand All</span>
                </button>
            </div>

            <div class="modules-list">
                <?php
                // Get course lessons
                $course_lessons_per_page = learndash_get_course_lessons_per_page( $course_id );
                $lessons = learndash_get_course_lessons_list( $course_id, $user_id, array( 'num' => $course_lessons_per_page ) );
                
                if ( ! empty( $lessons ) ) :
                    $module_number = 1;
                    
                    foreach ( $lessons as $lesson ) :
                        $lesson_id = $lesson['post']->ID;
                        $lesson_title = $lesson['post']->post_title;
                        $lesson_url = get_permalink( $lesson_id );
                        
                        // Check if lesson is completed
                        $is_lesson_complete = false;
                        if ( $is_enrolled ) {
                            $is_lesson_complete = learndash_is_lesson_complete( $user_id, $lesson_id, $course_id );
                        }
                        
                        // Get topics for this lesson
                        $lesson_topics = learndash_get_topic_list( $lesson_id, $course_id );
                        $topic_count = is_array( $lesson_topics ) ? count( $lesson_topics ) : 0;
                        
                        // Determine if lesson has topics or is standalone
                        $has_topics = ! empty( $lesson_topics );
                        ?>
                        
                        <div class="module-card">
                            <div class="module-header <?php echo ( $module_number == 1 ) ? 'active' : ''; ?>" onclick="toggleModule(this)">
                                <div class="module-title-area">
                                    <div class="module-number"><?php echo $module_number; ?></div>
                                    <div class="module-info">
                                        <h4><?php echo esc_html( $lesson_title ); ?></h4>
                                        <p><?php echo $has_topics ? $topic_count . ' ' . ( $topic_count == 1 ? 'Topic' : 'Topics' ) : '1 Lesson'; ?></p>
                                    </div>
                                </div>
                                <span class="expand-icon">▼</span>
                            </div>
                            
                            <div class="module-lessons <?php echo ( $module_number == 1 ) ? 'expanded' : ''; ?>">
                                <?php if ( $has_topics ) : ?>
                                    <?php foreach ( $lesson_topics as $topic ) : 
                                        $topic_id = $topic->ID;
                                        $topic_url = get_permalink( $topic_id );
                                        $is_topic_complete = false;
                                        if ( $is_enrolled ) {
                                            $is_topic_complete = learndash_is_topic_complete( $user_id, $topic_id, $course_id );
                                        }
                                        
                                        // Get topic duration (if set)
                                        $topic_duration = get_post_meta( $topic_id, '_topic_duration', true );
                                        if ( ! $topic_duration ) {
                                            $topic_duration = '10 min'; // Default
                                        }
                                        
                                        // Determine if user can access
                                        $can_access = $is_enrolled || ! $is_logged_in;
                                        ?>
                                        <div class="lesson-item <?php echo $can_access ? 'clickable' : ''; ?>" 
                                             <?php if ( $can_access ) : ?>
                                             onclick="window.location.href='<?php echo esc_url( $topic_url ); ?>'"
                                             <?php endif; ?>
                                             style="cursor: <?php echo $can_access ? 'pointer' : 'not-allowed'; ?>;">
                                            <div class="lesson-info">
                                                <span class="lesson-icon">
                                                    <?php 
                                                    if ( $is_topic_complete ) {
                                                        echo '✓';
                                                    } elseif ( $is_enrolled ) {
                                                        echo '▶';
                                                    } else {
                                                        echo '🔒';
                                                    }
                                                    ?>
                                                </span>
                                                <span class="lesson-name"><?php echo esc_html( $topic->post_title ); ?></span>
                                            </div>
                                            <span class="lesson-duration"><?php echo esc_html( $topic_duration ); ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <!-- If no topics, show the lesson itself as clickable -->
                                    <?php
                                    $lesson_duration = get_post_meta( $lesson_id, '_lesson_duration', true );
                                    if ( ! $lesson_duration ) {
                                        $lesson_duration = '10 min';
                                    }
                                    $can_access = $is_enrolled || ! $is_logged_in;
                                    ?>
                                    <div class="lesson-item <?php echo $can_access ? 'clickable' : ''; ?>" 
                                         <?php if ( $can_access ) : ?>
                                         onclick="window.location.href='<?php echo esc_url( $lesson_url ); ?>'"
                                         <?php endif; ?>
                                         style="cursor: <?php echo $can_access ? 'pointer' : 'not-allowed'; ?>;">
                                        <div class="lesson-info">
                                            <span class="lesson-icon">
                                                <?php 
                                                if ( $is_lesson_complete ) {
                                                    echo '✓';
                                                } elseif ( $is_enrolled ) {
                                                    echo '▶';
                                                } else {
                                                    echo '🔒';
                                                }
                                                ?>
                                            </span>
                                            <span class="lesson-name"><?php echo esc_html( $lesson_title ); ?></span>
                                        </div>
                                        <span class="lesson-duration"><?php echo esc_html( $lesson_duration ); ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <?php
                        $module_number++;
                    endforeach;
                else :
                    ?>
                    <p><?php esc_html_e( 'No lessons found for this course.', 'kadence-iscar-child' ); ?></p>
                    <?php
                endif;
                ?>
            </div>
        </div>

        <!-- Sidebar -->
        <aside class="sidebar">
            <!-- Course Features -->
            <div class="sidebar-card">
                <h3>Course Features</h3>
                <ul class="feature-list">
                    <?php
                    // Get course level
                    $course_level = get_post_meta( $course_id, '_course_level', true );
                    if ( ! $course_level ) {
                        $course_level = 'Beginner';
                    }
                    ?>
                    <li>
                        <span class="feature-label">
                            <span>📊</span>
                            <span>Skill Level</span>
                        </span>
                        <span class="feature-value"><?php echo esc_html( $course_level ); ?></span>
                    </li>
                    <li>
                        <span class="feature-label">
                            <span>👥</span>
                            <span>Students</span>
                        </span>
                        <span class="feature-value"><?php echo intval( learndash_course_enrolled_users_count( $course_id ) ); ?></span>
                    </li>
                    <li>
                        <span class="feature-label">
                            <span>🌍</span>
                            <span>Language</span>
                        </span>
                        <span class="feature-value">English</span>
                    </li>
                    <li>
                        <span class="feature-label">
                            <span>🎓</span>
                            <span>Certificate</span>
                        </span>
                        <span class="feature-value">Yes</span>
                    </li>
                    <li>
                        <span class="feature-label">
                            <span>⏰</span>
                            <span>Access</span>
                        </span>
                        <span class="feature-value">Lifetime</span>
                    </li>
                </ul>
            </div>
        </aside>
    </div>

</div>

<?php get_footer(); ?>
