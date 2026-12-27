<section id="newsletter"
  class="container section-container newsletter d-flex flex-column align-items-center justify-content-center"
  role="region"
  aria-labelledby="newsletter-title">

  <header class="section-header d-flex flex-column align-items-center justify-content-center">
    <h2 id="newsletter-title" class="section-title">Newsletter</h2>
    <p class="m-0">
      Receba no seu email as novidades sobre a <strong>Eachline</strong>, acessibilidade e produtos digitais.
    </p>
  </header>

  <?php
  // O endereço é definido em Aparência > Opções da Eachline.
  $mailchimp_action = eachline_option('mailchimp_url');
  parse_str((string) wp_parse_url($mailchimp_action, PHP_URL_QUERY), $mc);
  $mc_u  = $mc['u'] ?? '';
  $mc_id = $mc['id'] ?? '';
  ?>

  <form
    action="<?php echo esc_url($mailchimp_action); ?>"
    method="post"
    class="col-12 col-md-6 newsletter-form"
    target="_blank"
    novalidate>

    <input type="hidden" name="u" value="<?php echo esc_attr($mc_u); ?>">
    <input type="hidden" name="id" value="<?php echo esc_attr($mc_id); ?>">
    <div class="row gx-2">

      <label for="emailNewsletter" class="visually-hidden">Email</label>

      <div class="col-7">
        <input
          class="rounded newsletter-input w-100"
          type="email"
          id="emailNewsletter"
          name="EMAIL"
          placeholder="Insira seu email"
          required
          aria-required="true">
      </div>

      <div class="col-5">
        <button class="button button-secondary rounded w-100 h-100" type="submit">
          Assinar
          <i class="ms-2 fa-solid fa-arrow-right" aria-hidden="true"></i>
        </button>

        <?php if ($mailchimp_action === eachline_option_defaults()['mailchimp_url']) : // token do formulário original ?>
        <input type="hidden" name="ht" value="b40589a59e763acbffd85b5a320f658093be839e:MTc2MzQ3MDIwMC40MjY3">
        <?php endif; ?>
        <input type="hidden" name="mc_signupsource" value="hosted">
      </div>

    </div>

    <!-- MAILCHIMP: campo anti-bot (Honeypot) -->
    <!-- 🔥 Copiar exatamente como o Mailchimp fornecer -->
    <div style="position: absolute; left: -5000px;" aria-hidden="true">
      <input type="text" name="<?php echo esc_attr("b_{$mc_u}_{$mc_id}"); ?>" tabindex="-1" value="">
    </div>

  </form>

  <p class="newsletter-info mt-2 text-center">
    Ao clicar em "Assinar", você confirma que concorda com nossos
    <?php if (get_privacy_policy_url()) : ?>
      <a href="<?php echo esc_url(get_privacy_policy_url()); ?>">Política de Privacidade</a>.
    <?php else : ?>
      Termos e Condições.
    <?php endif; ?>
  </p>

</section>