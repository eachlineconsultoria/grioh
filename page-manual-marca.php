<?php
/**
 * Template Name: Manual da Marca
 *
 * Logotipo, cores, formas e tipografia da Eachline, lidos do próprio tema.
 *
 * @package Eachline
 */

if (!defined('ABSPATH')) exit;

/** Razão de contraste (WCAG) entre duas cores em hexadecimal. */
function eachline_contrast_ratio($a, $b)
{
  $lum = function ($hex) {
    $c = array_map(function ($v) {
      $v = hexdec($v) / 255;
      return $v <= 0.03928 ? $v / 12.92 : pow(($v + 0.055) / 1.055, 2.4);
    }, str_split(ltrim($hex, '#'), 2));
    return 0.2126 * $c[0] + 0.7152 * $c[1] + 0.0722 * $c[2];
  };
  $x = $lum($a);
  $y = $lum($b);
  return (max($x, $y) + 0.05) / (min($x, $y) + 0.05);
}

$cores = [
  'Cores das formas' => [
    'Quadrado'  => '#f363f7',
    'Igual'     => '#0077c9',
    'Círculo'   => '#ff7029',
    'Seta'      => '#ffc62e',
  ],
  'Cores da interface' => [
    'Primária'   => '#b4009e',
    'Secundária' => '#4668c5',
    'Escura'     => '#111111',
    'Clara'      => '#dddddd',
    'Branca'     => '#ffffff',
  ],
];

$formas = ['square' => 'Quadrado', 'equal' => 'Igual', 'circle' => 'Círculo', 'arrow' => 'Seta'];
$logo_id = get_theme_mod('custom_logo');

get_header();
?>
<main id="main-content" class="site-main">
  <div class="container section-container">
    <header class="section-header mb-5">
      <h1 class="section-title"><?php the_title(); ?></h1>
      <p class="section-description">Como usar a marca Eachline em materiais e produtos digitais.</p>
    </header>

    <section class="mb-5" aria-labelledby="marca-logo">
      <h2 id="marca-logo">Logotipo</h2>
      <?php if ($logo_id) : ?>
        <div class="border rounded p-5 text-center mb-3">
          <?php echo wp_get_attachment_image($logo_id, 'medium_large', false, ['class' => 'img-fluid', 'alt' => 'Logotipo Eachline']); ?>
        </div>
        <p><a href="<?php echo esc_url(wp_get_attachment_url($logo_id)); ?>" download>Baixar o logotipo (PNG)</a></p>
      <?php endif; ?>
      <ul>
        <li>Use sobre fundo branco ou claro, com bom contraste.</li>
        <li>Não distorça, não gire e não troque as cores.</li>
        <li>Deixe em volta um respiro de pelo menos a altura de uma das formas.</li>
      </ul>
    </section>

    <section class="mb-5" aria-labelledby="marca-formas">
      <h2 id="marca-formas">Formas</h2>
      <ul class="list-unstyled row g-3">
        <?php foreach ($formas as $arquivo => $nome) : ?>
          <li class="col-6 col-md-3">
            <div class="border rounded p-4 text-center h-100">
              <img src="<?php echo esc_url(get_template_directory_uri() . "/img/icons/icon-{$arquivo}.svg"); ?>" alt="" width="64" height="64">
              <p class="mb-0 mt-2"><?php echo esc_html($nome); ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>

    <section class="mb-5" aria-labelledby="marca-cores">
      <h2 id="marca-cores">Cores</h2>
      <p>O número indica o contraste do texto sobre a cor. Para texto comum, o mínimo da WCAG (nível AA) é 4,5:1.</p>
      <?php foreach ($cores as $grupo => $lista) : ?>
        <h3><?php echo esc_html($grupo); ?></h3>
        <ul class="list-unstyled row g-3 mb-4">
          <?php foreach ($lista as $nome => $hex) :
            $branco = eachline_contrast_ratio($hex, '#ffffff');
            $preto = eachline_contrast_ratio($hex, '#111111');
            $texto = $branco >= $preto ? '#ffffff' : '#111111';
          ?>
            <li class="col-6 col-md">
              <div class="border rounded p-3 h-100" style="background:<?php echo esc_attr($hex); ?>;color:<?php echo esc_attr($texto); ?>">
                <strong class="d-block"><?php echo esc_html($nome); ?></strong>
                <span class="d-block" style="text-transform:none !important"><?php echo esc_html($hex); ?></span>
                <span class="d-block">texto <?php echo $texto === '#ffffff' ? 'branco' : 'escuro'; ?>: <?php echo esc_html(number_format_i18n(max($branco, $preto), 1)); ?>:1</span>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endforeach; ?>
    </section>

    <section class="mb-5" aria-labelledby="marca-tipografia">
      <h2 id="marca-tipografia">Tipografia</h2>
      <p><a href="https://www.brailleinstitute.org/freefont/">Atkinson Hyperlegible</a>, criada pelo Braille Institute para facilitar a leitura por pessoas com baixa visão. Pesos usados: 400 e 700.</p>
      <p class="display-6">Aa Bb Cc 0123456789 Il1 O0</p>
    </section>

    <section aria-labelledby="marca-texto">
      <h2 id="marca-texto">Texto</h2>
      <ul>
        <li>No site, os textos aparecem em letras minúsculas.</li>
        <li>Escreva de forma direta e simples.</li>
        <li>Descreva as imagens com texto alternativo.</li>
      </ul>
    </section>
  </div>
</main>
<?php
get_footer();
