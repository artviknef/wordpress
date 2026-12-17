<?php

// 1. Базовые настройки темы
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');       // Динамический <title>
    add_theme_support('post-thumbnails'); // Миниатюры записей (если будут отзывы/кейсы в CPT)
    
    // Регистрация меню (раскомментируй, если меню в шапке редактируется из админки)
    // register_nav_menus(['header_menu' => 'Меню в шапке']);
});

// 2. Подключение только твоих стилей и скриптов (с автосбросом кэша через filemtime)
add_action('wp_enqueue_scripts', function () {
    $theme_uri = get_template_directory_uri();
    $theme_dir = get_template_directory();

    // Внешние библиотеки CSS (пример: Swiper)
    //wp_enqueue_style('swiper-css', $theme_uri . '/assets/libs/swiper/swiper-bundle.min.css', [], '11.0');
    //wp_enqueue_style('fancybox-css', $theme_uri . '/assets/libs/fancybox/fancybox.css', [], '5.0');

    // Твой главный сжатый CSS
    // Переименовать в $css_path = '/assets/css/main.min.css';
    $css_path = '/assets/css/main.css';
    if (file_exists($theme_dir . $css_path)) {
        wp_enqueue_style(
            'main-style',
            $theme_uri . $css_path,
            //['swiper-css', 'fancybox-css'], Строгий порядок: сначала либы, потом твой код
            filemtime($theme_dir . $css_path)
        );
    }

    // Внешние библиотеки JS (пример: Swiper)
    // wp_enqueue_script('swiper-js', $theme_uri . '/assets/libs/swiper/swiper-bundle.min.js', [], '11.0', true);

    // Твой главный JS (грузится в футере)
    $js_path = '/assets/js/main.js';
    if (file_exists($theme_dir . $js_path)) {
        wp_enqueue_script('main-js', $theme_uri . $js_path, [], filemtime($theme_dir . $js_path), true);
    }
});

// 3. Отключение стандартного мусора WordPress для скорости и чистоты <head>
add_action('wp_enqueue_scripts', function () {
    wp_dequeue_style('wp-block-library');          // Стили стандартного редактора блоков (Gutenberg)
    wp_dequeue_style('wp-block-library-theme');    // Дополнительные стили блоков
    wp_dequeue_style('global-styles');             // Инлайн-переменные цветов WordPress (duotone и т.д.)
    wp_dequeue_style('classic-theme-styles');      // Лишние стили классических тем
}, 100);

// Вырезаем скрипты Emoji, лишние мета-теги и RSS-ссылки из <head>
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('wp_head', 'wp_generator');                 // Скрываем версию WordPress (безопасность)
remove_action('wp_head', 'wlwmanifest_link');             // Ссылка для устаревшего Windows Live Writer
remove_action('wp_head', 'rsd_link');                     // Ссылка для удаленной публикации
remove_action('wp_head', 'wp_shortlink_wp_head');         // Короткая ссылка вида ?p=123
remove_action('wp_head', 'rest_output_link_wp_head');     // Ссылка на REST API в <head>
remove_action('wp_head', 'wp_oembed_add_discovery_links'); // Встраивание чужих постов (oEmbed)

// Полное удаление global-styles-inline-css и SVG-фильтров Gutenberg из <head>
remove_action('wp_enqueue_scripts', 'wp_enqueue_global_styles');
remove_action('wp_footer', 'wp_enqueue_global_styles', 1);
remove_action('wp_body_open', 'wp_global_styles_render_svg_filters');

