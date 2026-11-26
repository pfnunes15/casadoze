<?php
declare(strict_types=1);

namespace App\Controllers;

use Admedia\Core\App;
use Admedia\Core\Controller;
use Admedia\Core\Request;
use Admedia\Core\Response;
use Admedia\Shop\Models\Order;

/**
 * «Já paguei» — o que quem transferiu vem cá dizer.
 *
 * Uma transferência não avisa ninguém. O dinheiro cai na conta e fica lá até
 * alguém abrir o extracto; entretanto quem pagou não sabe se a casa já viu, e
 * a casa não sabe que há dinheiro para procurar. Isto resolve metade disso: a
 * pessoa diz que pagou e a encomenda sobe ao cimo do painel.
 *
 * **Dizer não é pagar.** Isto escreve `declared_at` e mais nada — não mexe no
 * estado, não desconta stock, não marca nada como pago. Quem marca é quem vê o
 * dinheiro na conta, no backoffice. A diferença não é burocracia: sem ela,
 * qualquer pessoa que descobrisse uma referência mandava despachar mercadoria
 * sem ter pago. A referência é curta e sequencial — CA-2026-0002 — e adivinhar
 * a seguinte não é feito nenhum.
 *
 * Por isso também não diz nada sobre encomendas que não encontra: responder
 * «essa referência não existe» é deixar alguém contar quantas encomendas a casa
 * teve este ano. Quem acerta e quem erra lê a mesma frase.
 */
final class PagamentoController extends Controller
{
    public function declarar(Request $req): Response
    {
        $referencia = trim($req->string('ref'));
        $encomenda  = $referencia !== '' ? Order::findByReference($referencia) : null;

        /* Só uma que ainda espera. Uma encomenda já paga, cancelada ou enviada
           não tem nada a declarar, e carregar outra vez no link do email —
           coisa que acontece — não lhe mexe no `declared_at`. */
        if ($encomenda !== null
            && (string)$encomenda['status'] === 'pending'
            && empty($encomenda['declared_at'])
        ) {
            App::instance()->db()->update(
                'orders',
                ['declared_at' => date('Y-m-d H:i:s')],
                'id = :id',
                ['id' => (int)$encomenda['id']]
            );
        }

        return $this->render('shop/paguei', [
            // A referência tal como foi escrita, para a página a poder repetir.
            // Nunca a encomenda: esta página responde o mesmo a quem acerta e
            // a quem inventa.
            'referencia' => mb_substr($referencia, 0, 24),
        ]);
    }
}
