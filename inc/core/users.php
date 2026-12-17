<?php

defined('ABSPATH') || exit;

/**
 * Capacidad propia del plugin para cargar reportes.
 */
const KINOKO_CAP_REPORTES = 'kinoko_crear_reportes';

/**
 * Capacidad propia del plugin para cargar solicitudes de compra.
 */
const KINOKO_CAP_SOLICITUDES = 'kinoko_crear_solicitudes';

/**
 * ¿El usuario actual puede cargar reportes desde el front-end?
 *
 * Se usa tanto en el shortcode del formulario como en los handlers AJAX,
 * para que el formulario y el endpoint no puedan divergir.
 *
 * @return bool
 */
function kinoko_usuario_puede_reportar() {
    return is_user_logged_in() && current_user_can(KINOKO_CAP_REPORTES);
}

/**
 * ¿El usuario actual puede cargar solicitudes de compra desde el front-end?
 *
 * @return bool
 */
function kinoko_usuario_puede_solicitar() {
    return is_user_logged_in() && current_user_can(KINOKO_CAP_SOLICITUDES);
}

/**
 * Agregar selector de Ubicaciones en la edición de Perfil de Usuario
 */
function kinoko_user_ubicaciones_profile_fields($user) {
    $ubicaciones = get_posts([
        'post_type'      => 'kinoko_ubicaciones',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
    ]);

    // Obtenemos un array con las IDs de las ubicaciones asignadas a este usuario
    $assigned_ubicaciones = get_user_meta($user->ID, '_kinoko_user_ubicaciones', true);
    if (!is_array($assigned_ubicaciones)) {
        $assigned_ubicaciones = [];
    }
    ?>
    <h3>Ubicaciones Asignadas (Kinoko)</h3>
    <table class="form-table">
        <tr>
            <th><label>Ubicaciones</label></th>
            <td>
                <?php foreach ($ubicaciones as $ubicacion) : ?>
                    <label style="display:block; margin-bottom:4px;">
                        <input type="checkbox" name="kinoko_user_ubicaciones[]" value="<?php echo esc_attr($ubicacion->ID); ?>" <?php checked(in_array($ubicacion->ID, $assigned_ubicaciones)); ?>>
                        <?php echo esc_html($ubicacion->post_title); ?>
                    </label>
                <?php endforeach; ?>
            </td>
        </tr>
    </table>

    <?php wp_nonce_field('kinoko_user_ubicaciones_nonce', 'kinoko_user_ubicaciones_nonce'); ?>
    <?php
}
add_action('show_user_profile', 'kinoko_user_ubicaciones_profile_fields');
add_action('edit_user_profile', 'kinoko_user_ubicaciones_profile_fields');

/**
 * Guardar las Ubicaciones del Usuario
 */
function kinoko_save_user_ubicaciones_profile_fields($user_id) {
    if (!current_user_can('edit_user', $user_id)) {
        return false;
    }

    // Verificar nonce de seguridad.
    if (!isset($_POST['kinoko_user_ubicaciones_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['kinoko_user_ubicaciones_nonce'])), 'kinoko_user_ubicaciones_nonce')) {
        return false;
    }

    if (isset($_POST['kinoko_user_ubicaciones']) && is_array($_POST['kinoko_user_ubicaciones'])) {
        $ubicaciones_ids = array_map('intval', wp_unslash($_POST['kinoko_user_ubicaciones']));
        update_user_meta($user_id, '_kinoko_user_ubicaciones', $ubicaciones_ids);
    } else {
        delete_user_meta($user_id, '_kinoko_user_ubicaciones');
    }
}
add_action('personal_options_update', 'kinoko_save_user_ubicaciones_profile_fields');
add_action('edit_user_profile_update', 'kinoko_save_user_ubicaciones_profile_fields');