<?php
/**
 * Tela "Aparência > Opções da Eachline": liga e desliga seções,
 * guarda o endereço do Mailchimp e a quantidade de logotipos.
 *
 * @package Eachline
 */

if (!defined('ABSPATH')) exit;

/** Valores padrão: reproduzem o que o site mostra hoje. */
function eachline_option_defaults()
{
  return [
    'show_press'    => 0,
    'show_jobs'     => 0,
    'show_team'     => 0,
    'mailchimp_url' => 'https://eachline.us14.list-manage.com/subscribe/post?u=d51d140f62043abf424bdc80b&id=48f3ba52f1',
    'links_limit'   => 6,
  ];
}

function eachline_option($key)
{
  $options = wp_parse_args((array) get_option('eachline_options', []), eachline_option_defaults());
  return $options[$key] ?? null;
}

/** Aceita só o endereço de formulário do Mailchimp, com "u" e "id". */
function eachline_sanitize_options($input)
{
  $defaults = eachline_option_defaults();
  $url      = esc_url_raw(trim($input['mailchimp_url'] ?? ''), ['https']);
  parse_str((string) wp_parse_url($url, PHP_URL_QUERY), $query);
  $host = (string) wp_parse_url($url, PHP_URL_HOST);

  if (!str_ends_with($host, '.list-manage.com') || empty($query['u']) || empty($query['id']) || str_contains($url, 'SEU')) {
    add_settings_error('eachline_options', 'mailchimp', 'O endereço do Mailchimp não é válido. O anterior foi mantido.');
    $url = eachline_option('mailchimp_url');
  }

  return [
    'show_press'    => empty($input['show_press']) ? 0 : 1,
    'show_jobs'     => empty($input['show_jobs']) ? 0 : 1,
    'show_team'     => empty($input['show_team']) ? 0 : 1,
    'mailchimp_url' => $url,
    'links_limit'   => min(24, max(1, absint($input['links_limit'] ?? $defaults['links_limit']))),
  ];
}

add_action('admin_init', function () {
  register_setting('eachline_options_group', 'eachline_options', [
    'sanitize_callback' => 'eachline_sanitize_options',
  ]);
});

add_action('admin_menu', function () {
  add_theme_page('Opções da Eachline', 'Opções da Eachline', 'manage_options', 'eachline-opcoes', 'eachline_options_page');
});

function eachline_options_page()
{
  if (!current_user_can('manage_options')) return;

  $secoes = [
    'show_press' => ['Imprensa e eventos', 'Bloco no rodapé com os links das categorias "imprensa" e "eventos".'],
    'show_jobs'  => ['Trabalhe conosco', 'Chamada no rodapé para a categoria "trabalhe-conosco".'],
    'show_team'  => ['Liderança', 'Na página Sobre, mostra os usuários marcados com "Exibir no site".'],
  ];
  ?>
  <div class="wrap">
    <h1>Opções da Eachline</h1>
    <?php settings_errors('eachline_options'); ?>
    <form method="post" action="options.php">
      <?php settings_fields('eachline_options_group'); ?>
      <table class="form-table" role="presentation">
        <?php foreach ($secoes as $key => [$label, $help]) : ?>
          <tr>
            <th scope="row"><?php echo esc_html($label); ?></th>
            <td>
              <label>
                <input type="checkbox" name="eachline_options[<?php echo esc_attr($key); ?>]" value="1" <?php checked(eachline_option($key), 1); ?>>
                Mostrar no site
              </label>
              <p class="description"><?php echo esc_html($help); ?></p>
            </td>
          </tr>
        <?php endforeach; ?>
        <tr>
          <th scope="row"><label for="mailchimp_url">Endereço do Mailchimp</label></th>
          <td>
            <input type="url" class="large-text" id="mailchimp_url" name="eachline_options[mailchimp_url]" value="<?php echo esc_attr(eachline_option('mailchimp_url')); ?>">
            <p class="description">O valor de "action" do formulário incorporado, no Mailchimp.</p>
          </td>
        </tr>
        <tr>
          <th scope="row"><label for="links_limit">Logotipos por seção</label></th>
          <td>
            <input type="number" min="1" max="24" class="small-text" id="links_limit" name="eachline_options[links_limit]" value="<?php echo esc_attr(eachline_option('links_limit')); ?>">
            <p class="description">Quantos parceiros e clientes aparecem.</p>
          </td>
        </tr>
      </table>
      <?php submit_button(); ?>
    </form>
  </div>
  <?php
}
