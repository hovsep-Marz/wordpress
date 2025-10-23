<?php
/**
 * Logo Slider Component
 *
 * Can be used as a WordPress shortcode or included in templates
 * Shortcode: [logo_slider]
 */

// Register the shortcode
function marz_logo_slider_shortcode($atts) {
    // Parse attributes
    $atts = shortcode_atts(array(
        'animation_speed' => '30',
        'show_title' => 'yes',
        'title_text' => 'Featured In',
    ), $atts);

    // Get the directory URL for images
    $logos_dir = get_stylesheet_directory_uri() . '/logos/';

    // If using in plugin, use:
    // $logos_dir = plugin_dir_url(__FILE__);

    $logos = array(
        'ALLURE-logo.png' => 'Allure',
        'BUSINESS-INSIDER-logo.png' => 'Business Insider',
        'BUSTLE-logo.png' => 'Bustle',
        'FUTURISIM-logo.png' => 'Futurism',
        'HUFF-POST-logo.png' => 'Huffington Post',
        'LG-TIMES-logo.png' => 'LA Times',
        'NBC-logo.png' => 'NBC',
        'THE-ATLANTIC-logo.png' => 'The Atlantic',
        'TODAY-logo.png' => 'Today',
        'US-NEWS-logo.png' => 'US News',
        'USA-TODAY-logo.png' => 'USA Today',
        'YAHOO-logo.png' => 'Yahoo',
    );

    ob_start();
    ?>

    <style>
        .marz-logo-slider * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .marz-logo-slider {
            width: 100%;
            padding: 60px 0;
            overflow: hidden;
            position: relative;
            background: #f8f9fa;
        }

        .marz-logo-slider-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 40px;
            color: #333;
        }

        .marz-slider-container {
            width: 100%;
            overflow: hidden;
            position: relative;
        }

        .marz-slider-container::before,
        .marz-slider-container::after {
            content: '';
            position: absolute;
            top: 0;
            width: 150px;
            height: 100%;
            z-index: 2;
            pointer-events: none;
        }

        .marz-slider-container::before {
            left: 0;
            background: linear-gradient(to right, rgba(248, 249, 250, 1), transparent);
        }

        .marz-slider-container::after {
            right: 0;
            background: linear-gradient(to left, rgba(248, 249, 250, 1), transparent);
        }

        .marz-slider-track {
            display: flex;
            width: max-content;
            animation: marz-scroll <?php echo esc_attr($atts['animation_speed']); ?>s linear infinite;
        }

        .marz-slider-track:hover {
            animation-play-state: paused;
        }

        .marz-logo-item {
            flex-shrink: 0;
            width: 200px;
            height: 120px;
            margin: 0 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .marz-logo-item:hover {
            transform: translateY(-8px) scale(1.05);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .marz-logo-item img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            filter: grayscale(100%);
            opacity: 0.7;
            transition: filter 0.3s ease, opacity 0.3s ease;
        }

        .marz-logo-item:hover img {
            filter: grayscale(0%);
            opacity: 1;
        }

        @keyframes marz-scroll {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }

        @media (max-width: 768px) {
            .marz-logo-slider-title {
                font-size: 1.8rem;
                margin-bottom: 30px;
            }

            .marz-logo-item {
                width: 150px;
                height: 100px;
                margin: 0 20px;
            }

            .marz-slider-container::before,
            .marz-slider-container::after {
                width: 80px;
            }
        }
    </style>

    <div class="marz-logo-slider">
        <?php if ($atts['show_title'] === 'yes') : ?>
            <h2 class="marz-logo-slider-title"><?php echo esc_html($atts['title_text']); ?></h2>
        <?php endif; ?>

        <div class="marz-slider-container">
            <div class="marz-slider-track">
                <?php
                // Render logos twice for infinite loop
                for ($i = 0; $i < 2; $i++) :
                    foreach ($logos as $filename => $alt_text) :
                ?>
                    <div class="marz-logo-item">
                        <img src="<?php echo esc_url($logos_dir . $filename); ?>"
                             alt="<?php echo esc_attr($alt_text); ?>"
                             loading="lazy">
                    </div>
                <?php
                    endforeach;
                endfor;
                ?>
            </div>
        </div>
    </div>

    <?php
    return ob_get_clean();
}

// Register shortcode if in WordPress environment
if (function_exists('add_shortcode')) {
    add_shortcode('logo_slider', 'marz_logo_slider_shortcode');
}

// Alternative: Direct template function
function marz_display_logo_slider($args = array()) {
    $defaults = array(
        'animation_speed' => '30',
        'show_title' => 'yes',
        'title_text' => 'Featured In',
    );

    $args = wp_parse_args($args, $defaults);

    echo marz_logo_slider_shortcode($args);
}
?>
