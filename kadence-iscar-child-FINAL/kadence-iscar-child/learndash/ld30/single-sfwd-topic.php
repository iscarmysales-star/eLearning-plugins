<?php
/**
 * Template for displaying a single LearnDash Lesson/Topic with Sidebar
 * 
 * @package Kadence_ISCAR_Child
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Get lesson/topic and course data
$post_id = get_the_ID();
$post_type = get_post_type();

// Determine if this is a lesson or topic
$is_topic = ( $post_type === 'sfwd-topic' );

// Get course ID
$course_id = learndash_get_course_id( $post_id );
$user_id = get_current_user_id();

// Safety check
if ( ! $course_id ) {
    // Fallback to standard template
    get_header();
    ?>
    <div class="content-area">
        <main class="site-main">
            <?php
            while ( have_posts() ) {
                the_post();
                the_content();
            }
            ?>
        </main>
    </div>
    <?php
    get_footer();
    return;
}

// Get progress
$progress = 0;
$is_enrolled = false;

if ( $user_id ) {
    $is_enrolled = sfwd_lms_has_access( $course_id, $user_id );
    
    if ( $is_enrolled ) {
        $progress_data = learndash_course_progress( array(
            'user_id' => $user_id,
            'course_id' => $course_id,
            'array' => true
        ));
        $progress = isset( $progress_data['percentage'] ) ? intval( $progress_data['percentage'] ) : 0;
    }
}

$is_complete = ( $progress == 100 );

// Get navigation
$prev_link = '';
$next_link = '';

if ( $is_topic ) {
    $prev_link = learndash_previous_post_link( null, true, $post_id );
    $next_link = learndash_next_post_link( null, true, $post_id );
} else {
    $prev_link = learndash_previous_post_link( null, true, $post_id );
    $next_link = learndash_next_post_link( null, true, $post_id );
}

// Check if completed
$is_post_complete = false;
if ( $is_enrolled ) {
    if ( $is_topic ) {
        $is_post_complete = learndash_is_topic_complete( $user_id, $post_id );
    } else {
        $is_post_complete = learndash_is_lesson_complete( $user_id, $post_id );
    }
}

// Get lesson ID if this is a topic
$lesson_id = $is_topic ? learndash_get_lesson_id( $post_id ) : $post_id;
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<div class="lesson-layout">
    <!-- Left Sidebar - Course Navigation -->
    <aside class="course-sidebar">
        <!-- Course Header -->
        <div class="sidebar-header">
            <div class="course-title-sidebar">
                📚 <a href="<?php echo esc_url( get_permalink( $course_id ) ); ?>" style="color: white; text-decoration: none;">
                    <?php echo get_the_title( $course_id ); ?>
                </a>
            </div>
            <div class="course-progress-sidebar">
                <div class="progress-text">
                    <span>Course Progress</span>
                    <span><strong><?php echo $progress; ?>%</strong></span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?php echo $progress; ?>%;"></div>
                </div>
            </div>
        </div>

        <!-- Certificate Section -->
        <div class="certificate-section">
            <div class="certificate-locked">
                <div class="icon"><?php echo $is_complete ? '🎓' : '🔒'; ?></div>
                <div class="text">
                    <?php if ( $is_complete ) : ?>
                        <strong>Certificate Ready!</strong>
                        Click to download your certificate
                    <?php else : ?>
                        <strong>Complete Course to Unlock (<?php echo $progress; ?>%)</strong>
                        Certificate available at 100% completion
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Course Modules & Topics -->
        <nav class="modules-nav">
            <?php
            $course_lessons = learndash_get_course_lessons_list( $course_id );
            if ( ! empty( $course_lessons ) ) :
                foreach ( $course_lessons as $lesson_data ) :
                    $l_id = $lesson_data['post']->ID;
                    $l_title = $lesson_data['post']->post_title;
                    $l_url = get_permalink( $l_id );
                    $topics = learndash_get_topic_list( $l_id, $course_id );
                    $is_current_lesson = ( $l_id == $lesson_id );
                    $is_l_complete = false;
                    if ( $is_enrolled ) {
                        $is_l_complete = learndash_is_lesson_complete( $user_id, $l_id );
                    }
                    ?>
                    <div class="module-section">
                        <div class="module-header-sidebar <?php echo $is_current_lesson ? 'active' : ''; ?>" onclick="toggleModule(this)">
                            <div class="module-title-area">
                                <div>
                                    <div class="module-name"><?php echo esc_html( $l_title ); ?></div>
                                    <div class="module-meta"><?php echo count( $topics ); ?> <?php echo count( $topics ) == 1 ? 'topic' : 'topics'; ?></div>
                                </div>
                            </div>
                            <span class="expand-arrow">▼</span>
                        </div>
                        <div class="topics-list <?php echo $is_current_lesson ? 'expanded' : ''; ?>">
                            <?php if ( ! empty( $topics ) ) : ?>
                                <?php foreach ( $topics as $topic ) : 
                                    $t_id = $topic->ID;
                                    $t_url = get_permalink( $t_id );
                                    $is_current_topic = ( $t_id == $post_id );
                                    $is_t_complete = false;
                                    if ( $is_enrolled ) {
                                        $is_t_complete = learndash_is_topic_complete( $user_id, $t_id );
                                    }
                                    ?>
                                    <div class="topic-item <?php echo $is_current_topic ? 'active' : ''; ?>" data-topic-url="<?php echo esc_url( $t_url ); ?>">
                                        <span class="topic-status <?php echo $is_t_complete ? 'completed' : ( $is_current_topic ? 'current' : '' ); ?>">
                                            <?php echo $is_t_complete ? '✓' : ( $is_current_topic ? '▶' : '◷' ); ?>
                                        </span>
                                        <span class="topic-name"><?php echo esc_html( $topic->post_title ); ?></span>
                                    </div>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <div class="topic-item <?php echo $is_current_lesson ? 'active' : ''; ?>" data-topic-url="<?php echo esc_url( $l_url ); ?>">
                                    <span class="topic-status <?php echo $is_l_complete ? 'completed' : ( $is_current_lesson ? 'current' : '' ); ?>">
                                        <?php echo $is_l_complete ? '✓' : ( $is_current_lesson ? '▶' : '◷' ); ?>
                                    </span>
                                    <span class="topic-name"><?php echo esc_html( $l_title ); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </nav>
    </aside>

    <!-- Main Content Area -->
    <main class="lesson-content">
        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <div class="breadcrumb-items">
                <a href="<?php echo get_post_type_archive_link( 'sfwd-courses' ); ?>">Courses</a>
                <span class="breadcrumb-separator">›</span>
                <a href="<?php echo get_permalink( $course_id ); ?>"><?php echo get_the_title( $course_id ); ?></a>
                <span class="breadcrumb-separator">›</span>
                <span><?php the_title(); ?></span>
            </div>
        </div>

        <!-- Lesson Header -->
        <div class="lesson-header">
            <h1 class="lesson-title"><?php the_title(); ?></h1>
            <div class="lesson-meta">
                <div class="meta-item">
                    <span class="icon">📚</span>
                    <span><?php echo get_the_title( $lesson_id ); ?></span>
                </div>
                <?php
                $post_duration = get_post_meta( $post_id, $is_topic ? '_topic_duration' : '_lesson_duration', true );
                if ( $post_duration ) :
                ?>
                <div class="meta-item">
                    <span class="icon">⏱️</span>
                    <span><?php echo esc_html( $post_duration ); ?></span>
                </div>
                <?php endif; ?>
                
                <?php if ( $is_post_complete ) : ?>
                <span class="status-badge">
                    <span>✓</span>
                    Completed
                </span>
                <?php endif; ?>
            </div>
        </div>

        <!-- Lesson Content -->
        <div class="lesson-body">
            <?php 
            while ( have_posts() ) {
                the_post();
                the_content();
            }
            ?>
        </div>

        <!-- Lesson Footer Navigation -->
        <div class="lesson-footer">
            <?php if ( $is_enrolled && ! $is_post_complete ) : ?>
            <button class="mark-complete-btn" onclick="markComplete(<?php echo $post_id; ?>, <?php echo $course_id; ?>)">
                <span>✓</span>
                <span>Mark as Complete</span>
            </button>
            <?php endif; ?>
            
            <div class="nav-buttons">
                <?php if ( ! empty( $prev_link ) ) : ?>
                <?php echo $prev_link; ?>
                <?php endif; ?>
                
                <?php if ( ! empty( $next_link ) ) : ?>
                <?php echo $next_link; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<?php wp_footer(); ?>
</body>
</html>
