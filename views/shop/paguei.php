<?php
/**
 * O que se vê depois de dizer «já paguei».
 *
 * Diz sempre a mesma coisa, acerte-se ou não na referência — ver
 * App\Controllers\PagamentoController. Uma página que respondesse «essa
 * encomenda não existe» deixava contar as encomendas da casa de fora.
 *
 * @var string $referencia
 */
$pageTitle  = 'Obrigado · ' . setting('site.name', 'Covil Ancestral');
$pageRobots = 'noindex, nofollow';
?>
<section class="secção feito">
  <div class="miolo feito__miolo">

    <span class="feito__lua" aria-hidden="true">
      <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.4">
        <path d="M40 10a24 24 0 1 0 14 29A26 26 0 0 1 40 10Z"/>
      </svg>
    </span>

    <?php if ($referencia !== ''): ?>
      <span class="feito__sobrescrita">
        <?= e(__('shop.thanks.order', ['reference' => $referencia])) ?>
      </span>
    <?php endif; ?>

    <h1 class="feito__título"><?= e(__('loja.paid.title')) ?></h1>

    <p class="feito__dito"><?= e(__('loja.paid.lead')) ?></p>

    <p class="feito__dito feito__dito--tenue"><?= e(__('loja.paid.note')) ?></p>

    <p class="texto__pé">
      <a class="botão botão--ouro" href="<?= e(locale_url('/loja')) ?>">
        <span><?= e(__('loja.paid.back')) ?></span>
        <span aria-hidden="true">&rarr;</span>
      </a>
    </p>
  </div>
</section>
