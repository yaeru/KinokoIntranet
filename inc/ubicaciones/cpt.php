<?php

defined('ABSPATH') || exit;

function kinoko_register_cpt_ubicaciones() {
// CPT: kinoko_ubicaciones
    register_post_type('kinoko_ubicaciones', [
        'labels' => [
            'name'          => 'Ubicaciones',
            'singular_name' => 'Ubicación',
            'add_new_item'  => 'Añadir nueva ubicación',
        ],
        'public'       => true,
        'show_ui'      => true,
    //'show_in_menu' => 'edit.php?post_type=kinoko_reportes', // Agrupado bajo el menú principal
    'menu_icon'    => 'dashicons-location',
    'supports'     => ['title', 'editor'], // Editor por si quieres notas de la ubicación
]);
}
add_action('init', 'kinoko_register_cpt_ubicaciones');