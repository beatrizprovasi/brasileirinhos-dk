<?php
/**
 * ------------------------------------------
 * 1. CUSTOM POST TYPE
 * ------------------------------------------
 */

function bdk_register_testimonials_cpt() {

    register_post_type('bdk_testimonial', array(
        'labels' => array(
            'name' => 'Depoimentos',
            'singular_name' => 'Depoimento'
        ),
        'public' => false,
        'show_ui' => true,
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_icon' => 'dashicons-testimonial',
    ));

}
add_action('init', 'bdk_register_testimonials_cpt');


/**
 * ------------------------------------------
 * 2. FORM SUBMISSION
 * ------------------------------------------
 */

function bdk_handle_testimonial_submission() {

    if (
        isset($_POST['bdk_submit_testimonial'])
        && wp_verify_nonce($_POST['bdk_testimonial_nonce'], 'bdk_submit_testimonial')
    ) {

        $name = sanitize_text_field($_POST['bdk_name']);
        $message = sanitize_textarea_field($_POST['bdk_message']);

        if (empty($name) || empty($message)) {
            return;
        }

        $post_id = wp_insert_post(array(
            'post_type'   => 'bdk_testimonial',
            'post_status' => 'pending',
            'post_title'  => $name,
            'post_content'=> $message,
        ));

        if (!empty($_FILES['bdk_photo']['name'])) {

            require_once(ABSPATH . 'wp-admin/includes/file.php');
            require_once(ABSPATH . 'wp-admin/includes/image.php');
            require_once(ABSPATH . 'wp-admin/includes/media.php');

            $attachment_id = media_handle_upload('bdk_photo', $post_id);

            if (!is_wp_error($attachment_id)) {
                set_post_thumbnail($post_id, $attachment_id);
            }
        }

        wp_redirect(add_query_arg('testimonial_submitted', '1', get_permalink()));
        exit;
    }
}
add_action('init', 'bdk_handle_testimonial_submission');


/**
 * ------------------------------------------
 * 3. SHORTCODE
 * ------------------------------------------
 */

function bdk_testimonials_shortcode() {

    ob_start();
    ?>

    <div class="bdk-testimonials-wrapper">

        <?php if (isset($_GET['testimonial_submitted'])) : ?>
            <div class="bdk-success-message">
                Obrigada! Seu depoimento foi enviado para aprovação.
            </div>
        <?php endif; ?>

        <!-- SLIDER WRAPPER -->
        <div class="bdk-testimonials-slider">

            <button class="bdk-prev">‹</button>

            <div class="bdk-testimonials-track">

                <?php

                $testimonials = new WP_Query(array(
                    'post_type' => 'bdk_testimonial',
                    'post_status' => 'publish',
                    'posts_per_page' => -1,
                    'orderby' => 'date',
                    'order' => 'DESC'
                ));

                if ($testimonials->have_posts()) :

                    while ($testimonials->have_posts()) :
                        $testimonials->the_post();
                        ?>

                        <div class="bdk-testimonial-card">

                            <div class="bdk-testimonial-photo">
                                <?php the_post_thumbnail('medium'); ?>
                            </div>

                            <div class="bdk-testimonial-content">

                                <span class="bdk-quote">“</span>

                                <div class="bdk-testimonial-message">
                                    <?php the_content(); ?>
                                </div>

                                <h3 class="bdk-testimonial-name">
                                    <?php the_title(); ?>
                                </h3>

                            </div>

                        </div>

                    <?php
                    endwhile;

                    wp_reset_postdata();

                endif;

                ?>

            </div>

            <button class="bdk-next">›</button>

        </div>

        <!-- FORM -->
        <form class="bdk-testimonial-form" method="post" enctype="multipart/form-data">

            <?php wp_nonce_field('bdk_submit_testimonial', 'bdk_testimonial_nonce'); ?>

            <div class="bdk-field-group">
                <h3 class="bdk-form-title">
                    Deixe seu depoimento sobre a associação
                </h3>
                <label>Nome <span class="bdk-required">*</span></label>
                <input type="text" name="bdk_name" required>
            </div>

            <div class="bdk-field-group">
                <label>Depoimento <span class="bdk-required">*</span></label>

                <textarea
                    name="bdk_message"
                    rows="5"
                    maxlength="240"
                    required
                ></textarea>

                <div class="bdk-char-counter">
                    0 caracteres de 240
                </div>

            </div>

            <div class="bdk-field-group">
                <label>Foto (opcional)</label>
                <input type="file" name="bdk_photo" accept="image/*">
            </div>

            <button type="submit" name="bdk_submit_testimonial" class="bdk-submit-btn">
                Enviar Depoimento
            </button>

        </form>

    </div>

    <style>

        .bdk-testimonials-wrapper {
            width: 100%;
        }

        /* SLIDER */
        .bdk-testimonials-slider {
            position: relative;
            display: flex;
            align-items: center;
        }

        .bdk-testimonials-track {
            display: flex;
            width: 100%;
            gap: 80px;
        }

        .bdk-testimonial-card {
            min-width: 100%;
            background: #F4BF2A;
            color: #2C2C2C;
            padding-left: 60px;
            padding-right: 60px;
            padding-bottom: 20px;
            padding-top: 40px;
            display: grid;
            grid-template-columns: 1fr 6fr 1fr;
            gap: 40px;
            align-items: flex-start;
        }

        .bdk-prev,
        .bdk-next {
            background: #FEFBE6;
            border: none;
            cursor: pointer;
            font-size: 28px;
            padding: 10px;
            z-index: 10;
        }

        .bdk-prev { position: absolute; left: 0; }
        .bdk-next { position: absolute; right: 0; }

        .bdk-testimonial-photo img {
            width: 100%;
            height: auto;
            object-fit: cover;
            border: solid 5px;
            border-color: #FEFBE6;
            border-radius: 5px;
        }

        .bdk-testimonial-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .bdk-quote {
            font-size: 60px;
            line-height: 1;
        }

        /* FORM */
        .bdk-testimonial-form {
            background: #286F33;
            padding: 40px;
            border-bottom-left-radius: 5px;
            border-bottom-right-radius: 5px;
        }
        .bdk-field-group {
            padding: 20px;
            margin-bottom: 20px;
        }
        .bdk-form-title {
            color: #FEFBE6 !important;
            padding-bottom: 20px;
        }
        .bdk-testimonial-form label {
            display: block;
            margin-bottom: 8px;
            color: #FEFBE6;
            font-family: Roboto, sans-serif;
            font-size: 18px;
            font-weight: 400;
        }
        .bdk-testimonial-form input[type="text"],
        .bdk-testimonial-form input[type="file"],
        .bdk-testimonial-form textarea {
            width: 100%;
            padding: 14px;
            border-radius: 5px;
            border-color: #FEFBE6;
            font-family: Roboto, sans-serif;
            font-size: 14px;
            font-weight: 400;
            color: #FEFBE6;
            box-sizing: border-box;
        }
        .bdk-testimonial-form textarea {
            resize: vertical;
        }
        .bdk-char-counter {
            text-align: left;
            margin-top: 6px;
            font-size: 13px;
            color: #FEFBE6;
            font-family: Roboto, sans-serif;
        }
        .bdk-submit-btn {
            background: #FEFBE6 !important;
            color: #004A80 !important;
            border: none;
            border-radius: 5px;
            padding: 16px 28px;
            cursor: pointer;
            transition: transform .25s ease;
            margin-left: 20px;
        }

        .bdk-submit-btn:hover {
            transform: scale(1.05);
        }

        /* TABLET */
        @media (min-width: 768px) and (max-width: 1024px) {

            .bdk-testimonial-form {
                padding: 40px;
            }

            .bdk-field-group {
                margin: 40px;
                padding: 0;
            }

            .bdk-testimonial-form label {
                font-size: 16px;
            }
        }
        /** * MOBILE */
        @media (max-width: 767px) {

            .bdk-testimonial-form {
                padding: 20px;
            }
            .bdk-field-group {
                margin: 20px;
                padding: 0;
            }
            .bdk-testimonial-form label {
                font-size: 14px;
            }
            .bdk-testimonial-card {
                padding: 40px;
                grid-template-columns: 1fr;
                gap: 20px;
                align-items: flex-start;
            }
            .bdk-testimonial-photo img {
                width: 50%;
                height: auto;
            }
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            let index = 0;

            const track = document.querySelector('.bdk-testimonials-track');
            const cards = document.querySelectorAll('.bdk-testimonial-card');

            const prev = document.querySelector('.bdk-prev');
            const next = document.querySelector('.bdk-next');

            function update() {
                track.style.transform = `translateX(calc(-${index * 100}% - ${index * 80}px))`;
            }

            next.addEventListener('click', () => {
                index = (index + 1) % cards.length;
                update();
            });

            prev.addEventListener('click', () => {
                index = (index - 1 + cards.length) % cards.length;
                update();
            });
            const textarea = document.querySelector('textarea[name="bdk_message"]');
            const counter = document.querySelector('.bdk-char-counter');

            textarea.addEventListener('input', function () {
                counter.textContent = `${textarea.value.length} caracteres de 240`;
            });

        });
    </script>

    <?php
    return ob_get_clean();
}

add_shortcode('testimonials_section', 'bdk_testimonials_shortcode');
