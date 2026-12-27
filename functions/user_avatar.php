<?php
/**
 * Foto do perfil escolhida na biblioteca de mídia, no lugar do Gravatar.
 * Sem foto escolhida, o WordPress continua usando o Gravatar.
 *
 * @package Eachline
 */

if (!defined('ABSPATH')) exit;

add_action('after_setup_theme', function () {
  add_image_size('eachline-avatar', 400, 400, true);
});

/** Campo no perfil do usuário. */
function eachline_avatar_field($user)
{
  if (!current_user_can('upload_files')) return;

  $id  = (int) get_user_meta($user->ID, 'eachline_avatar_id', true);
  $url = $id ? wp_get_attachment_image_url($id, 'thumbnail') : '';
  wp_nonce_field('eachline_avatar', 'eachline_avatar_nonce');
  ?>
  <h2><?php esc_html_e('Foto do perfil', 'eachline'); ?></h2>
  <table class="form-table">
    <tr>
      <th><?php esc_html_e('Foto no site', 'eachline'); ?></th>
      <td>
        <img id="eachline-avatar-preview" src="<?php echo esc_url($url); ?>" alt="" width="96" height="96"
          style="object-fit:cover;border-radius:50%;margin-bottom:8px;<?php echo $url ? 'display:block' : 'display:none'; ?>">
        <input type="hidden" name="eachline_avatar_id" id="eachline-avatar-id" value="<?php echo esc_attr($id ?: ''); ?>">
        <button type="button" class="button" id="eachline-avatar-pick">Escolher foto</button>
        <button type="button" class="button" id="eachline-avatar-remove">Usar o Gravatar</button>
        <p class="description">Use uma imagem quadrada. Clique em "Atualizar perfil" para salvar.</p>
      </td>
    </tr>
  </table>
  <?php
}
add_action('show_user_profile', 'eachline_avatar_field');
add_action('edit_user_profile', 'eachline_avatar_field');

/** Janela da biblioteca de mídia nas telas de perfil. */
function eachline_avatar_scripts($hook)
{
  if (!in_array($hook, ['profile.php', 'user-edit.php'], true) || !current_user_can('upload_files')) return;

  wp_enqueue_media();
  wp_add_inline_script('media-editor', <<<'JS'
jQuery(function ($) {
  var frame;
  $('#eachline-avatar-pick').on('click', function () {
    frame = frame || wp.media({ title: 'Foto do perfil', library: { type: 'image' }, multiple: false });
    frame.off('select').on('select', function () {
      var img = frame.state().get('selection').first().toJSON();
      $('#eachline-avatar-id').val(img.id);
      $('#eachline-avatar-preview').attr('src', (img.sizes && img.sizes.thumbnail || img).url).show();
    });
    frame.open();
  });
  $('#eachline-avatar-remove').on('click', function () {
    $('#eachline-avatar-id').val('');
    $('#eachline-avatar-preview').hide();
  });
});
JS
  );
}
add_action('admin_enqueue_scripts', 'eachline_avatar_scripts');

/** Salva a escolha. */
function eachline_avatar_save($user_id)
{
  if (!current_user_can('edit_user', $user_id) || !current_user_can('upload_files')) return;
  if (!isset($_POST['eachline_avatar_nonce']) || !wp_verify_nonce($_POST['eachline_avatar_nonce'], 'eachline_avatar')) return;

  $id = absint($_POST['eachline_avatar_id'] ?? 0);

  if ($id && wp_attachment_is_image($id)) {
    // Gera o recorte quadrado para imagens enviadas antes deste recurso.
    require_once ABSPATH . 'wp-admin/includes/image.php';
    wp_update_image_subsizes($id);
    update_user_meta($user_id, 'eachline_avatar_id', $id);
  } else {
    delete_user_meta($user_id, 'eachline_avatar_id');
  }
}
add_action('personal_options_update', 'eachline_avatar_save');
add_action('edit_user_profile_update', 'eachline_avatar_save');

/** Troca o Gravatar pela foto escolhida em todo o site. */
function eachline_avatar_data($args, $id_or_email)
{
  // A tela "Discussão" pede os avatares padrão, sem usuário.
  if (!empty($args['force_default'])) return $args;

  $user = false;
  if (is_numeric($id_or_email)) {
    $user = get_user_by('id', (int) $id_or_email);
  } elseif ($id_or_email instanceof WP_User) {
    $user = $id_or_email;
  } elseif ($id_or_email instanceof WP_Post) {
    $user = get_user_by('id', (int) $id_or_email->post_author);
  } elseif ($id_or_email instanceof WP_Comment) {
    $user = $id_or_email->user_id ? get_user_by('id', (int) $id_or_email->user_id) : false;
  } elseif (is_string($id_or_email)) {
    $user = get_user_by('email', $id_or_email);
  }
  if (!$user) return $args;

  $id = (int) get_user_meta($user->ID, 'eachline_avatar_id', true);
  if (!$id) return $args;

  $url = wp_get_attachment_image_url($id, $args['size'] > 150 ? 'eachline-avatar' : 'thumbnail');
  if ($url) {
    $args['url']          = $url;
    $args['found_avatar'] = true;
  }
  return $args;
}
add_filter('pre_get_avatar_data', 'eachline_avatar_data', 10, 2);
