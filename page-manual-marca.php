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
  'Cores principais' => [
    'Amarelo solar'   => '#ffc62e',
    'Azul acessível'  => '#0077c9',
    'Rosa inclusivo'  => '#f363f7',
    'Laranja digital' => '#ff7029',
  ],
  'Cores de apoio' => [
    'Branco' => '#fcfcfc',
    'Preto'  => '#000000',
    'Cinza'  => '#9e9e9e',
  ],
];

$formas = [
  'square' => ['Quadrado', 'solidez e estrutura', 'A base sobre a qual o conhecimento e a acessibilidade se constroem.'],
  'equal'  => ['Igual', 'igualdade e equidade', 'A crença de que o acesso deve ser o mesmo para todos.'],
  'circle' => ['Círculo', 'movimento contínuo', 'O ciclo de aprendizado e adaptação que guia o avanço da acessibilidade.'],
  'arrow'  => ['Seta', 'evolução e direção', 'O impulso de ir além, rumo a um futuro mais inclusivo.'],
];
$logo_id = get_theme_mod('custom_logo');

$indice = [
  'marca-logo'       => 'Logotipo',
  'marca-formas'     => 'Formas',
  'marca-cores'      => 'Cores',
  'marca-tipografia' => 'Tipografia',
  'marca-icones'     => 'Ícones',
  'marca-texto'      => 'Voz e texto',
  'marca-foto'       => 'Fotografia',
];

get_header();
?>
<style>
  .manual-indice { position: sticky; top: 1.5rem; }
  body.admin-bar .manual-indice { top: calc(32px + 1.5rem); }
  .manual-indice h2 { margin-bottom: .5rem; }
  .manual-indice ul, .manual-indice li { margin-left: 0 !important; padding-left: 0 !important; }
  [id^="marca-"] { scroll-margin-top: 4rem; }
  @media (max-width: 991.98px) { .manual-indice { position: static; } }
</style>
<main id="main-content" class="site-main">
  <div class="container section-container">
    <header class="section-header mb-5">
      <h1 class="section-title"><?php the_title(); ?></h1>
      <p class="section-description">Como usar a marca Eachline em materiais e produtos digitais.</p>
    </header>

    <div class="row g-4">
      <aside class="col-lg-3 order-lg-2">
        <nav class="manual-indice border rounded p-3" aria-labelledby="indice-titulo">
          <h2 id="indice-titulo" class="h5">Nesta página</h2>
          <ul class="list-unstyled mb-0">
            <?php foreach ($indice as $id => $nome) : ?>
              <li><a class="d-block py-1" href="#<?php echo esc_attr($id); ?>"><?php echo esc_html($nome); ?></a></li>
            <?php endforeach; ?>
          </ul>
        </nav>
      </aside>

      <div class="col-lg-9 order-lg-1">
    <section class="mb-5" aria-labelledby="marca-logo">
      <h2 id="marca-logo">Logotipo</h2>
      <?php if ($logo_id) : ?>
        <div class="border rounded p-5 text-center mb-3">
          <?php echo wp_get_attachment_image($logo_id, 'medium_large', false, ['class' => 'img-fluid', 'alt' => 'Logotipo Eachline']); ?>
        </div>
        <p><a href="<?php echo esc_url(wp_get_attachment_url($logo_id)); ?>" download>Baixar o logotipo (PNG)</a></p>
      <?php endif; ?>
      <p>A versão horizontal é a preferencial. Há também a versão vertical, com "each" sobre "line", e a internacional, com a assinatura "digital accessibility".</p>
      <h3>Área de reserva</h3>
      <p>Deixe um respiro "x" em todos os lados. Na versão horizontal, "x" é a altura do quadrado rosa. Na vertical, é a altura da letra "a".</p>
      <h3>Redução mínima</h3>
      <ul>
        <li>Horizontal: 190 px de largura em tela, 26 mm impresso.</li>
        <li>Vertical: 76 px de altura em tela, 13 mm impresso.</li>
      </ul>
      <h3>Sobre fundos</h3>
      <p>Em fundos coloridos, use a versão monocromática (positiva ou negativa) com contraste suficiente. Sobre fotos, garanta que a marca continue legível.</p>
      <h3>Não faça</h3>
      <ul>
        <li>Não altere proporções, posições nem as cores do logotipo.</li>
        <li>Não distorça, não incline e não aplique sombra ou efeitos.</li>
        <li>Não use a marca sobre fundo sem contraste.</li>
      </ul>
      <h3>Junto de outras marcas</h3>
      <p>A Eachline fica à esquerda, e a marca parceira não passa da altura dela.</p>
    </section>

    <section class="mb-5" aria-labelledby="marca-formas">
      <h2 id="marca-formas">Formas</h2>
      <ul class="list-unstyled row g-3">
        <?php foreach ($formas as $arquivo => [$nome, $ideia, $texto]) : ?>
          <li class="col-12 col-sm-6">
            <div class="border rounded p-4 text-center h-100">
              <img src="<?php echo esc_url(get_template_directory_uri() . "/img/icons/icon-{$arquivo}.svg"); ?>" alt="" width="64" height="64">
              <h3 class="h5 mt-3"><?php echo esc_html($nome . ': ' . $ideia); ?></h3>
              <p class="mb-0"><?php echo esc_html($texto); ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
      <p>As formas podem ser recoloridas com a paleta, ajustadas, combinadas e sobrepostas, desde que a composição continue clara.</p>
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
      <h3>Gilroy</h3>
      <p>Tipografia principal, para títulos e destaques. Pesos: medium, semibold e bold.</p>
      <h3>Atkinson Hyperlegible</h3>
      <p><a href="https://www.brailleinstitute.org/freefont/">Tipografia de apoio</a>, para títulos, subtítulos, textos e botões. Criada pelo Braille Institute para pessoas com baixa visão. Pesos: regular e bold.</p>
      <p class="display-6">Aa Bb Cc 0123456789 Il1 O0</p>
    </section>

    <section class="mb-5" aria-labelledby="marca-icones">
      <h2 id="marca-icones">Ícones</h2>
      <p>Formas geométricas simples, preenchimento sólido, traço uniforme e cantos levemente arredondados. Com cor, use a paleta e mantenha contraste mínimo de 4,5:1.</p>
    </section>

    <section class="mb-5" aria-labelledby="marca-texto">
      <h2 id="marca-texto">Voz e texto</h2>
      <p>O tom é humano, engajado e educativo.</p>
      <ul>
        <li>"A eachline", no feminino, e em minúsculas, mesmo no início da frase.</li>
        <li>Frases curtas, em ordem direta, indo ao assunto.</li>
        <li>Termos neutros e sem expressões capacitistas.</li>
        <li>Explique termos técnicos.</li>
        <li>Evite memes, ditados, diminutivos e ponto e vírgula.</li>
      </ul>
    </section>

    <section aria-labelledby="marca-foto">
      <h2 id="marca-foto">Fotografia</h2>
      <ul>
        <li>Pessoas reais, diversas, em situações do cotidiano.</li>
        <li>Luz natural e tons quentes, sem filtros pesados.</li>
        <li>Sem poses ensaiadas e sem estética de banco de imagens.</li>
        <li>Não use fotos de crianças e adolescentes.</li>
        <li>Toda imagem tem texto alternativo.</li>
      </ul>
    </section>
      </div>
    </div>
  </div>
</main>
<?php
get_footer();
