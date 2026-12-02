<?php
/**
 * As instruções de pagamento, para quem paga por transferência.
 *
 * **Este email é a instrução e não a confirmação.** Com um cartão, o email sai
 * depois de o dinheiro ter mudado de mãos e serve de recibo; aqui sai no
 * momento da encomenda e leva o que é preciso para pagar — para onde, quanto e
 * com que referência. Sem ele, esses dados só existiam no ecrã de
 * agradecimento, uma vez, e quem fechasse o separador ficava sem eles.
 *
 * Na língua em que a encomenda foi feita e não na do servidor: a coluna
 * `locale` foi guardada no checkout exactamente para isto.
 *
 * @var array                             $order
 * @var array                             $items
 * @var \Admedia\Shop\Payment\Gateway     $gateway
 * @var string                            $siteName
 */

$t = static fn(string $key, array $replace = []): string =>
    \Admedia\Core\Lang::get($key, $replace, (string)($order['locale'] ?? ''));

$row = 'padding:3px 18px 3px 0;color:#767676;vertical-align:top;';
$val = 'padding:3px 0;vertical-align:top;';

$primeiro = trim((string)$order['name']) !== ''
    ? explode(' ', trim((string)$order['name']))[0]
    : '';

/* Os dados da conta vêm da porta de pagamento e não deste ficheiro: é ela que
   sabe onde o dinheiro cai, e uma segunda cópia aqui era uma segunda coisa
   para manter de acordo. */
$wise     = \Admedia\Shop\Payment\WiseGateway::class;
$titular  = $wise::titular();
$iban     = $wise::ibanLegivel();
$bic      = $wise::bic();
$dias     = $wise::diasDeEspera();

/* O link do Wise, quando a casa já o criou e o colou na encomenda. É a
   alternativa à transferência: paga-se por ali, com cartão. Vazio na maior
   parte das encomendas, e então este email fala só do IBAN. */
$link = trim((string)($order['pay_link'] ?? ''));
?>
<p style="margin:0 0 18px;">
  <?= $primeiro !== ''
        ? e($t('shop.email.thanks_named', ['name' => $primeiro]))
        : e($t('shop.email.thanks')) ?>
</p>

<p style="margin:0 0 20px;">
  <?= e($t('shop.email.awaiting_lead', ['reference' => (string)$order['reference']])) ?>
</p>

<?php if ($link !== ''): ?>
  <?php /* Com link, é o link que vai à frente: é o caminho mais curto, e quem
           preferir transferir tem o IBAN logo abaixo. */ ?>
  <p style="margin:0 0 22px;">
    <a href="<?= e($link) ?>"
       style="display:inline-block;padding:13px 26px;background:#1c1720;color:#f3ece0;
              text-decoration:none;font-weight:600;border-radius:4px;">
      <?= e($t('shop.email.awaiting_pay_now')) ?>
    </a>
  </p>
  <p style="margin:0 0 24px;color:#767676;font-size:14px;">
    <?= e($t('shop.email.awaiting_or_transfer')) ?>
  </p>
<?php endif; ?>

<?php /* O endereço por onde se acompanha. Numa loja onde se compra sem
         conta, este link é a única maneira de voltar a ver a encomenda — ver
         Order::findByToken. O token vai no endereço: a referência é
         sequencial e abriria a encomenda do vizinho. */ ?>
<?php $acompanhar = trim((string)($order['track_token'] ?? '')); ?>
<?php if ($acompanhar !== ''): ?>
  <p style="margin:0 0 22px;">
    <a href="<?= e(url(\Admedia\Shop\Shop::to('track', ['token' => $acompanhar]))) ?>"
       style="color:inherit;"><?= e($t('shop.track.follow')) ?></a>
  </p>
<?php endif; ?>

<table cellpadding="0" cellspacing="0"
       style="font-size:15px;line-height:1.55;margin-bottom:22px;
              border:1px solid #e0d9cc;border-radius:4px;padding:4px 16px;">
  <tr>
    <td style="<?= $row ?>"><?= e($t('loja.transfer.holder')) ?></td>
    <td style="<?= $val ?>"><?= e($titular) ?></td>
  </tr>
  <tr>
    <td style="<?= $row ?>"><?= e($t('loja.transfer.iban')) ?></td>
    <td style="<?= $val ?>font-family:monospace;"><?= e($iban) ?></td>
  </tr>
  <?php if ($bic !== ''): ?>
  <tr>
    <td style="<?= $row ?>"><?= e($t('loja.transfer.bic')) ?></td>
    <td style="<?= $val ?>font-family:monospace;"><?= e($bic) ?></td>
  </tr>
  <?php endif; ?>
  <tr>
    <td style="<?= $row ?>"><?= e($t('loja.transfer.amount')) ?></td>
    <td style="<?= $val ?>"><strong><?= e(money((int)$order['total_cents'])) ?></strong></td>
  </tr>
  <tr>
    <td style="<?= $row ?>"><?= e($t('loja.transfer.reference')) ?></td>
    <td style="<?= $val ?>font-family:monospace;"><strong><?= e((string)$order['reference']) ?></strong></td>
  </tr>
</table>

<p style="margin:0 0 24px;">
  <?= e($t('loja.transfer.note', ['dias' => (string)$dias])) ?>
</p>

<?php /* O que foi comprado, para o email servir de registo e não só de
         instrução: quem o abre daqui a uma semana quer saber o que encomendou,
         não só para onde transferir. */ ?>
<table cellpadding="0" cellspacing="0" style="font-size:15px;line-height:1.55;margin-bottom:22px;">
  <?php foreach ($items as $item): ?>
    <tr>
      <td style="<?= $row ?>"><?= (int)$item['quantity'] ?> &times;</td>
      <td style="<?= $val ?>"><?= e((string)$item['name']) ?></td>
      <td style="<?= $val ?>padding-left:18px;text-align:right;"><?= e(money((int)$item['line_cents'])) ?></td>
    </tr>
  <?php endforeach; ?>
</table>

<?php /* Onde se diz que já se pagou. Não é o que torna a encomenda paga — é o
         que avisa a casa de que vale a pena olhar para o extracto. */ ?>
<p style="margin:0;">
  <?= e($t('shop.email.awaiting_declare')) ?>
  <a href="<?= e(url('/encomenda/paguei?ref=' . rawurlencode((string)$order['reference']))) ?>">
    <?= e($t('shop.email.awaiting_declare_link')) ?>
  </a>
</p>
