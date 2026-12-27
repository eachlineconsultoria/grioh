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

/** Cartão de exemplo: "Use" ou "Não use", sempre com texto, não só cor. */
function eachline_manual_exemplo($logo_id, $ok, $legenda, $fundo = '#ffffff', $estilo = '')
{
  ?>
  <div class="col-6 col-md-4" role="listitem">
    <figure class="manual-exemplo h-100 mb-0 border <?php echo $ok ? 'border-success' : 'border-danger'; ?> rounded">
      <div class="manual-palco" style="background:<?php echo esc_attr($fundo); ?>">
        <?php echo wp_get_attachment_image($logo_id, 'medium', false, ['alt' => '', 'style' => $estilo]); ?>
      </div>
      <figcaption class="p-2">
        <strong><?php echo $ok ? '✓ Use' : '✕ Não use'; ?>:</strong> <?php echo esc_html($legenda); ?>
      </figcaption>
    </figure>
  </div>
  <?php
}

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
  .manual-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; }
  .manual-icones { display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 1rem; }
  .manual-quadro { height: 180px; overflow: hidden; }
  .manual-foto .manual-quadro img { width: 100%; height: 100%; object-fit: cover; }
  [id^="marca-"] { scroll-margin-top: 4rem; }
  .manual-exemplo { overflow: hidden; }
  .manual-palco { display: flex; align-items: center; justify-content: center; height: 160px; padding: 1.5rem; }
  .manual-palco img { max-width: 80%; height: auto; }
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
          <div role="list">
            <?php foreach ($indice as $id => $nome) : ?>
              <div role="listitem"><a class="d-block py-1" href="#<?php echo esc_attr($id); ?>"><?php echo esc_html($nome); ?></a></div>
            <?php endforeach; ?>
          </div>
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
      <div class="manual-grid" role="list">
        <div class="border rounded p-3" role="listitem">Horizontal: 190 px de largura em tela, 26 mm impresso.</div>
        <div class="border rounded p-3" role="listitem">Vertical: 76 px de altura em tela, 13 mm impresso.</div>
      </div>
      <h3>Sobre fundos</h3>
      <p>Em fundos coloridos, use a versão monocromática (positiva ou negativa) com contraste suficiente. Sobre fotos, garanta que a marca continue legível.</p>
      <?php if ($logo_id) : ?>
        <h3>Exemplos</h3>
        <div class="row g-3 mb-4" role="list">
          <?php
          eachline_manual_exemplo($logo_id, true, 'colorido sobre branco', '#ffffff');
          eachline_manual_exemplo($logo_id, true, 'branco sobre preto', '#000000', 'filter:brightness(0) invert(1)');
          eachline_manual_exemplo($logo_id, true, 'preto sobre amarelo', '#ffc62e', 'filter:brightness(0)');
          eachline_manual_exemplo($logo_id, false, 'distorcido', '#ffffff', 'transform:scale(.7,1.4)');
          eachline_manual_exemplo($logo_id, false, 'inclinado', '#ffffff', 'transform:rotate(-15deg)');
          eachline_manual_exemplo($logo_id, false, 'com sombra', '#ffffff', 'filter:drop-shadow(8px 8px 4px rgba(0,0,0,.6))');
          eachline_manual_exemplo($logo_id, false, 'cores trocadas', '#ffffff', 'filter:invert(1) hue-rotate(60deg) brightness(.8) sepia(.6)');
          eachline_manual_exemplo($logo_id, false, 'colorido sobre fundo colorido', '#0077c9');
          eachline_manual_exemplo($logo_id, false, 'sem contraste', '#1d1d1b', 'opacity:.6');
          ?>
        </div>
      <?php endif; ?>
      <h3>Junto de outras marcas</h3>
      <p>A Eachline fica à esquerda, e a marca parceira não passa da altura dela.</p>
    </section>

    <section class="mb-5" aria-labelledby="marca-formas">
      <h2 id="marca-formas">Formas</h2>
      <div class="row g-3" role="list">
        <?php foreach ($formas as $arquivo => [$nome, $ideia, $texto]) : ?>
          <div class="col-12 col-sm-6" role="listitem">
            <div class="border rounded p-4 text-center h-100">
              <img src="<?php echo esc_url(get_template_directory_uri() . "/img/icons/icon-{$arquivo}.svg"); ?>" alt="" width="64" height="64">
              <h3 class="h5 mt-3"><?php echo esc_html($nome . ': ' . $ideia); ?></h3>
              <p class="mb-0"><?php echo esc_html($texto); ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <p>As formas podem ser recoloridas com a paleta, ajustadas, combinadas e sobrepostas, desde que a composição continue clara.</p>
    </section>

    <section class="mb-5" aria-labelledby="marca-cores">
      <h2 id="marca-cores">Cores</h2>
      <p>O número indica o contraste do texto sobre a cor. Para texto comum, o mínimo da WCAG (nível AA) é 4,5:1.</p>
      <?php foreach ($cores as $grupo => $lista) : ?>
        <h3><?php echo esc_html($grupo); ?></h3>
        <div class="row g-3 mb-4" role="list">
          <?php foreach ($lista as $nome => $hex) :
            $branco = eachline_contrast_ratio($hex, '#ffffff');
            $preto = eachline_contrast_ratio($hex, '#111111');
            $texto = $branco >= $preto ? '#ffffff' : '#111111';
          ?>
            <div class="col-6 col-md" role="listitem">
              <div class="border rounded p-3 h-100" style="background:<?php echo esc_attr($hex); ?>;color:<?php echo esc_attr($texto); ?>">
                <strong class="d-block"><?php echo esc_html($nome); ?></strong>
                <span class="d-block" style="text-transform:none !important"><?php echo esc_html($hex); ?></span>
                <span class="d-block">texto <?php echo $texto === '#ffffff' ? 'branco' : 'escuro'; ?>: <?php echo esc_html(number_format_i18n(max($branco, $preto), 1)); ?>:1</span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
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
      <div class="manual-icones mb-3">
        <?php foreach (['house' => 'início', 'heart' => 'favorito', 'bell' => 'aviso', 'calendar' => 'agenda', 'magnifying-glass' => 'busca', 'user' => 'pessoa', 'thumbs-up' => 'gostei', 'bookmark' => 'salvo', 'gear' => 'ajustes', 'check' => 'concluído'] as $icone => $nome) : ?>
          <div class="border rounded p-3 text-center">
            <i class="fa-solid fa-<?php echo esc_attr($icone); ?> fa-2x" aria-hidden="true"></i>
            <span class="d-block mt-2"><?php echo esc_html($nome); ?></span>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="manual-grid">
        <?php
        foreach ([
          [true, 'preenchimento sólido', 'fa-solid', '#000000', ''],
          [true, 'cor da paleta com contraste', 'fa-solid', '#0077c9', ''],
          [true, 'branco sobre fundo escuro', 'fa-solid', '#ffffff', 'background:#000000'],
          [false, 'só contorno', 'fa-regular', '#000000', ''],
          [false, 'sem contraste', 'fa-solid', '#ffc62e', ''],
          [false, 'distorcido ou com sombra', 'fa-solid', '#000000', 'transform:scaleX(1.8);text-shadow:6px 6px 4px rgba(0,0,0,.5)'],
        ] as [$ok, $legenda, $familia, $cor, $extra]) :
          $fundo = str_starts_with($extra, 'background') ? $extra : '';
          $efeito = $fundo ? '' : $extra;
        ?>
          <figure class="manual-exemplo mb-0 border <?php echo $ok ? 'border-success' : 'border-danger'; ?> rounded">
            <div class="manual-palco" style="<?php echo esc_attr($fundo); ?>">
              <i class="<?php echo esc_attr($familia); ?> fa-bell fa-4x" aria-hidden="true" style="<?php echo esc_attr("color:{$cor};{$efeito}"); ?>"></i>
            </div>
            <figcaption class="p-2">
              <strong><?php echo $ok ? '✓ Use' : '✕ Não use'; ?>:</strong> <?php echo esc_html($legenda); ?>
            </figcaption>
          </figure>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="mb-5" aria-labelledby="marca-texto">
      <h2 id="marca-texto">Voz e texto</h2>
      <p>O tom é humano, engajado e educativo.</p>
      <div class="manual-grid" role="list">
        <div class="border rounded p-3" role="listitem">"A eachline", no feminino, e em minúsculas, mesmo no início da frase.</div>
        <div class="border rounded p-3" role="listitem">Frases curtas, em ordem direta, indo ao assunto.</div>
        <div class="border rounded p-3" role="listitem">Termos neutros e sem expressões capacitistas.</div>
        <div class="border rounded p-3" role="listitem">Explique termos técnicos.</div>
        <div class="border rounded p-3" role="listitem">Evite memes, ditados, diminutivos e ponto e vírgula.</div>
      </div>
    </section>

    <section aria-labelledby="marca-foto">
      <h2 id="marca-foto">Fotografia</h2>
      <div class="manual-grid mb-3" role="list">
        <div class="border rounded p-3" role="listitem">Pessoas reais, diversas, em situações do cotidiano.</div>
        <div class="border rounded p-3" role="listitem">Luz natural e tons quentes, sem filtros pesados.</div>
        <div class="border rounded p-3" role="listitem">Sem poses ensaiadas e sem estética de banco de imagens.</div>
        <div class="border rounded p-3" role="listitem">Não use fotos de crianças e adolescentes.</div>
        <div class="border rounded p-3" role="listitem">Toda imagem tem texto alternativo.</div>
      </div>
      <?php
      $padrao = [
        'usar' => [
          ['foto-celular', 'luz natural e foco em quem usa a tecnologia', '', 'Pessoa em cadeira de rodas usando um celular'],
          ['foto-grupo', 'pessoas diversas em situação real', '', 'Grupo diverso trabalhando junto em uma biblioteca, com um cão-guia'],
          ['foto-trabalho', 'ambiente acolhedor e tons quentes', '', 'Homem em cadeira de rodas trabalhando em um notebook em casa'],
        ],
        'evitar' => [
          ['foto-grupo', 'filtros pesados e cores exageradas', 'filter:saturate(3.5) contrast(1.7) hue-rotate(-25deg)', 'Foto de grupo com cores artificiais'],
          ['foto-trabalho', 'imagem distorcida', 'width:45%;object-fit:fill;display:block;margin:0 auto', 'Foto achatada na horizontal'],
          ['foto-celular', 'sem nitidez ou escura', 'filter:blur(4px) brightness(.45)', 'Foto desfocada e escura'],
        ],
      ];
      foreach (['usar' => true, 'evitar' => false] as $tipo => $ok) :
        $itens = [];
        for ($i = 1; $i <= 3; $i++) {
          $foto = (int) get_post_meta(get_the_ID(), "foto_{$tipo}_{$i}", true);
          if ($foto) {
            $itens[] = [wp_get_attachment_image($foto, 'medium_large'), wp_get_attachment_caption($foto)];
          }
        }
        if (!$itens) {
          foreach ($padrao[$tipo] as [$arquivo, $legenda, $estilo, $alt]) {
            $src = get_template_directory_uri() . "/img/manual/{$arquivo}.jpg";
            $itens[] = [sprintf('<img src="%s" alt="%s" style="%s" loading="lazy">', esc_url($src), esc_attr($alt), esc_attr($estilo)), $legenda];
          }
        }
      ?>
        <div class="manual-grid mb-3">
          <?php foreach ($itens as [$imagem, $legenda]) : ?>
            <figure class="manual-exemplo manual-foto mb-0 border <?php echo $ok ? 'border-success' : 'border-danger'; ?> rounded">
              <div class="manual-quadro"><?php echo $imagem; // já escapado na montagem; wp_kses_post removeria o filtro do exemplo ?></div>
              <figcaption class="p-2">
                <strong><?php echo $ok ? '✓ Use' : '✕ Não use'; ?>:</strong> <?php echo esc_html($legenda); ?>
              </figcaption>
            </figure>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </section>
      </div>
    </div>
  </div>
</main>
<?php
get_footer();
