<?php
declare(strict_types=1);

/**
 * Tudo o que é do site e não é uma página.
 *
 * O logótipo, a morada, o telefone, as redes, o rodapé, as chaves do Stripe — as
 * coisas que um visitante encontra em todas as páginas e que todos os projectos
 * têm, cada um com valores diferentes. Antes disto estavam escritas dentro de
 * views/partials/header.php e footer.php, o que queria dizer que um segundo
 * projecto não podia reaproveitar nenhum dos dois sem os editar.
 *
 * Declaradas como o config/blocks.php e desenhadas pelos mesmos campos, por isso
 * uma definição ganha um selector de imagem ou uma linha de ajuda por o dizer
 * aqui.
 *
 * ---------------------------------------------------------------------------
 *   'label'   o título do grupo no backoffice
 *   'help'    uma linha por baixo dele
 *   'fields'  chave => campo, pela ordem em que o formulário os mostra
 *
 * A chave é o que guarda o valor, e o que uma vista pede: `setting('site.logo')`.
 * Com prefixo por área, para a lista continuar legível à medida que cresce.
 *
 * **`'global' => true` quer dizer «igual em todas as línguas».** Uma chave do
 * Stripe não se traduz, e uma morada não muda por se estar a ler em francês;
 * já a frase do rodapé muda. Sem isto, mudar a chave do Stripe em português
 * deixava a loja inglesa sem chave nenhuma.
 */

/**
 * As línguas que o CMS conhece, prontas a aparecer como opções. O catálogo está
 * em config/locales.php do pacote — acrescentar uma lá faz com que apareça aqui.
 */
$idiomas = [];
foreach (\Admedia\Core\Locales::catalogue() as $code => $lang) {
    $idiomas[$code] = $lang['label'] . ' (' . $lang['short'] . ')';
}

return [

    'identity' => [
        'label'  => 'Identidade',
        'help'   => 'O nome e a marca da Casa. Usados no cabeçalho, no rodapé e no backoffice.',
        'fields' => [
            'site.name' => [
                'type'  => 'text',
                'label' => 'Nome do site',
                'help'  => 'Usado quando não há logótipo, e como texto alternativo dele.',
                'placeholder' => 'Covil Ancestral',
            ],
            'site.tagline' => [
                'type'  => 'text',
                'label' => 'Descrição curta',
                'help'  => 'Uma linha a dizer o que a Casa é. Aparece nos resultados de pesquisa '
                         . 'das páginas que não têm descrição própria.',
                'placeholder' => 'Velas, óleos, cristais e ervas preparados à mão, e leituras de tarot',
            ],
            'site.logo' => [
                'type'   => 'image',
                'alt'    => false,   // o que ele diz é o nome do site, acima
                'global' => true,
                'label'  => 'Logótipo',
                'help'   => 'Aparece no cabeçalho do site e no topo do backoffice. '
                          . 'PNG ou SVG com fundo transparente funciona melhor — '
                          . 'o cabeçalho é escuro e passa por cima da fotografia.',
            ],
        ],
    ],

    'languages' => [
        'label'  => 'Idiomas',
        'help'   => 'Em que línguas o site é servido. Cada língua tem as suas páginas, os seus '
                  . 'menus e os seus textos — escritos em Páginas, depois de a língua estar '
                  . 'ligada aqui.',
        'fields' => [
            'i18n.locales' => [
                'type'    => 'checkboxes',
                'global'  => true,
                'choices' => $idiomas,
                'label'   => 'Idiomas do site',
                'help'    => 'Com mais do que um, aparece no cabeçalho um selector de língua, e '
                           . 'cada uma passa a ter o seu endereço: o idioma principal fica em '
                           . '/loja e os outros em /en/loja.',
            ],
            'i18n.default' => [
                'type'    => 'select',
                'global'  => true,
                'choices' => $idiomas,
                'label'   => 'Idioma principal',
                'help'    => 'O que é servido a quem chega sem escolher — e o único sem prefixo '
                           . 'no endereço. É também a língua de onde os textos ainda não '
                           . 'traduzidos são aproveitados.',
            ],
        ],
    ],

    'contact' => [
        'label'  => 'Contactos',
        'help'   => 'Onde é a Casa e como se fala com ela. Aparece no rodapé de todas as páginas '
                  . 'e nos e-mails de marcação e de encomenda.',
        'fields' => [
            'contact.address' => [
                'type'   => 'textarea',
                'rows'   => 4,
                'global' => true,
                'label'  => 'Morada',
                'help'   => 'Uma linha por cada linha da morada. Enter parte-a onde quiser — '
                          . 'é por onde ela parte no rodapé e no e-mail de quem marca '
                          . 'presencialmente.',
            ],
            'contact.email' => [
                'type'   => 'text',
                'global' => true,
                'label'  => 'E-mail',
                'help'   => 'O endereço que aparece no rodapé, e para onde vão os pedidos de '
                          . 'contacto quando não houver outro escrito na Loja.',
            ],
            'contact.phone' => [
                'type'   => 'text',
                'global' => true,
                'label'  => 'Telefone',
                'help'   => 'Escrito como se lê, com espaços. O site tira os espaços sozinho '
                          . 'para o número poder ser marcado de um telefone.',
            ],
            'contact.hours' => [
                'type'  => 'textarea',
                'rows'  => 3,
                'label' => 'Horário',
                /* Não é `global`: «Terças e quintas, 21h–23h» tem de poder ser
                   lido em inglês por quem está a ler o site em inglês. */
                'help'  => 'Quando é que a Casa atende. Uma linha por bloco de dias. '
                         . 'Não é o horário das consultas — esse sai das vagas, em '
                         . 'Consultas > Horário.',
            ],
        ],
    ],

    'social' => [
        'label'  => 'Social',
        'help'   => 'Os endereços dos perfis da Casa. Uma rede sem endereço não aparece no '
                  . 'rodapé — é assim que se tira uma de lá, sem precisar de ninguém.',
        'fields' => [
            'social.instagram' => ['type' => 'url', 'global' => true, 'label' => 'Instagram'],
            'social.facebook'  => ['type' => 'url', 'global' => true, 'label' => 'Facebook'],
            'social.youtube'   => [
                'type'   => 'url',
                'global' => true,
                'label'  => 'YouTube',
                'help'   => 'O canal do Grimório. É também o endereço do botão da secção das '
                          . 'sessões gratuitas.',
            ],
            'social.whatsapp'  => [
                'type'   => 'url',
                'global' => true,
                'label'  => 'WhatsApp',
                'help'   => 'O endereço completo, começado por https://wa.me/ e o número. '
                          . 'Não o número sozinho.',
            ],
        ],
    ],

    // -----------------------------------------------------------------------
    // A loja.
    //
    // Só as chaves e as taxas. Os produtos, as categorias e os portes são
    // tabelas e vivem em Loja, no backoffice — não são campos.
    // -----------------------------------------------------------------------
    'shop' => [
        'label'  => 'Loja',
        'help'   => 'Como se recebe o dinheiro, e o IVA. São duas formas de pagamento e a '
                  . 'casa escolhe as que quer: cartão, pelo Stripe, e transferência '
                  . 'bancária. Basta preencher uma — a que ficar sem dados não é oferecida a '
                  . 'ninguém. Com as duas vazias a loja mostra os produtos e não deixa '
                  . 'finalizar a compra, que é o que se quer enquanto ela está a ser '
                  . 'preparada.',
        'fields' => [
            'shop.pagamentos' => [
                'type'  => 'subheading',
                'label' => 'Pagamento com cartão',
                'help'  => 'As chaves do Stripe. Vazias, o cartão não é oferecido a ninguém.',
            ],
            'shop.stripe_publishable' => [
                'type'   => 'text',
                'global' => true,
                'label'  => 'Chave publicável',
                'help'   => 'Começa por pk_. É a que o navegador vê, e não é segredo. '
                          . 'Está no Stripe em Programadores → Chaves de API.',
                'placeholder' => 'pk_live_...',
            ],
            'shop.stripe_secret' => [
                'type'   => 'text',
                'global' => true,
                'label'  => 'Chave secreta',
                'help'   => 'Começa por sk_. Esta nunca sai do servidor — não a envie por '
                          . 'e-mail nem a cole em sítio nenhum além deste campo.',
                'placeholder' => 'sk_live_...',
            ],
            'shop.stripe_webhook_secret' => [
                'type'   => 'text',
                'global' => true,
                'label'  => 'Segredo do webhook',
                'help'   => 'Começa por whsec_. No Stripe, em Programadores → Webhooks, crie um '
                          . 'destino para o endereço do site seguido de /pagamento/stripe/aviso '
                          . 'e escolha o evento checkout.session.completed. Sem isto as '
                          . 'encomendas nunca passam a pagas, porque é o que prova que o '
                          . 'pagamento é real — quem volta ao site pode ter fechado a janela '
                          . 'antes de pagar.',
                'placeholder' => 'whsec_...',
            ],

            // ---------------------------------------------------------------
            // A transferência bancária, para a conta Wise.
            //
            // O Wise não cobra cartões nem avisa o site de nada: o que tem é
            // uma conta com IBAN. Por isso esta forma de pagamento **não se
            // confirma sozinha** — a encomenda fica à espera e alguém da casa
            // marca-a como paga quando vir o dinheiro no extracto.
            //
            // Chega preencher o titular e o IBAN para passar a ser oferecida.
            // ---------------------------------------------------------------
            'shop.transferencia' => [
                'type'  => 'subheading',
                'label' => 'Pagamento por transferência',
                'help'  => 'A conta onde o dinheiro cai. Não se confirma sozinha: a encomenda fica '
                         . 'à espera e alguém da casa marca-a como paga quando vir o extracto.',
            ],
            'shop.wise_holder' => [
                'type'   => 'text',
                'global' => true,
                'label'  => 'Titular da conta',
                'help'   => 'O nome exacto que está na conta Wise. É o que o cliente escreve '
                          . 'no destinatário da transferência, e um nome diferente do da conta '
                          . 'faz o banco devolver o dinheiro. Preenchido isto e o IBAN, a '
                          . 'transferência passa a aparecer no checkout.',
                'placeholder' => 'Covil Ancestral, Unipessoal Lda.',
            ],
            'shop.wise_iban' => [
                'type'   => 'text',
                'global' => true,
                'label'  => 'IBAN',
                'help'   => 'O IBAN da conta Wise, na moeda em que a loja vende. Com ou sem '
                          . 'espaços, tanto faz — o site arruma-os. No Wise está em Gerir → '
                          . 'dados da conta.',
                'placeholder' => 'BE00 0000 0000 0000',
            ],
            'shop.wise_bic' => [
                'type'   => 'text',
                'global' => true,
                'label'  => 'BIC/SWIFT',
                'help'   => 'Opcional. Dentro da zona euro ninguém precisa dele; serve a quem '
                          . 'transfere de fora.',
                'placeholder' => 'TRWIBEB1XXX',
            ],
            'shop.wise_label' => [
                'type'   => 'text',
                'global' => true,
                'label'  => 'Como se chama no checkout',
                'help'   => 'O que o cliente lê ao escolher como paga. Vazio fica '
                          . '«Transferência bancária».',
                'placeholder' => 'Transferência bancária',
            ],
            'shop.wise_days' => [
                'type'   => 'text',
                'global' => true,
                'label'  => 'Dias de espera',
                'help'   => 'Quantos dias a casa guarda a encomenda à espera do dinheiro. É só '
                          . 'o que se diz ao cliente — o stock fica reservado durante esse '
                          . 'tempo. Vazio são 5.',
                'placeholder' => '5',
            ],

            'shop.impostos' => [
                'type'  => 'subheading',
                'label' => 'Impostos',
                'help'  => 'Onde a casa está e que IVA cobra. Decide-se uma vez.',
            ],
            'shop.country' => [
                'type'   => 'text',
                'global' => true,
                'label'  => 'País da loja',
                'help'   => 'Duas letras: PT. Serve para saber o que é uma venda para fora — '
                          . 'uma empresa portuguesa a vender a outra portuguesa cobra IVA.',
                'placeholder' => 'PT',
            ],
            
            'shop.reverse_charge' => [
                'type'   => 'select',
                'global' => true,
                'label'  => 'Autoliquidação do IVA (UE)',
                'help'   => 'Uma empresa de outro país da UE com número de IVA liquida o imposto '
                          . 'do lado dela, e esta loja não o cobra. Ligue só se vende a empresas: '
                          . 'numa loja ao público isto é deixar de cobrar imposto que continua a '
                          . 'dever. O número fica guardado na encomenda e NÃO é verificado no '
                          . 'VIES — confirmá-lo é de quem vende, como a lei pede.',
                'choices' => ['' => 'Não — cobrar sempre IVA', '1' => 'Sim — aceitar número de IVA da UE'],
            ],

            'shop.prices_show' => [
                'type'   => 'select',
                'global' => true,
                'label'  => 'Como mostrar o preço',
                'help'   => 'O preço que escreve num produto inclui sempre o IVA — é o que a '
                          . 'lei obriga a mostrar a um consumidor, e é o que é cobrado. O que '
                          . 'isto muda é só o que se lê ao lado dele. «Com IVA incluído» é o '
                          . 'normal numa loja ao público; «sem IVA, à parte» mostra o valor '
                          . 'sem imposto e o imposto a seguir, que é o que faz sentido a quem '
                          . 'vende sobretudo a empresas.',
                'choices' => [
                    'gross'  => 'Só o preço, com IVA incluído',
                    'both'   => 'O preço e, por baixo, quanto disso é IVA',
                    'net'    => 'O valor sem IVA, e o IVA à parte',
                ],
            ],

            'shop.vat_rate' => [
                'type'   => 'text',
                'global' => true,
                'label'  => 'IVA por omissão',
                'help'   => 'A taxa que se aplica a quase tudo o que vende, em percentagem: 23 '
                          . 'no continente, 22 na Madeira, 16 nos Açores. Um produto com taxa '
                          . 'diferente escreve a sua na ficha dele. Os preços que escreve nos '
                          . 'produtos já incluem IVA — é o que o comprador paga —, e esta taxa '
                          . 'serve para o decompor na encomenda e na factura. Vazio não cobra '
                          . 'IVA nenhum.',
                'placeholder' => '23',
            ],
            /* A frase por baixo de «A Loja», na montra. Fica aqui e não numa
               chave de tradução porque é texto da Casa e não da interface: quem
               o escreve é quem vende, e muda-o quando a loja muda. Vazio
               esconde o parágrafo, que é melhor do que um lugar-comum. */
            'shop.textos' => [
                'type'  => 'subheading',
                'label' => 'O que o cliente lê',
                'help'  => 'As frases da loja e o endereço para onde vão as encomendas.',
            ],
            'shop.intro' => [
                'type'  => 'textarea',
                'label' => 'Frase de entrada da loja',
                'help'  => 'Por baixo do título «A Loja». Uma ou duas linhas sobre o que a '
                         . 'Casa vende e como o prepara.',
            ],
            /* A linha do meio da barra dourada do topo da loja. As outras
               duas saem do que a loja já sabe — os portes grátis e a embalagem
               discreta —, e esta é a que muda com a época: «Colecção de Samhain
               até 31 de Outubro». Vazia, a barra mostra só as outras duas. */
            'shop.announce' => [
                'type'  => 'text',
                'label' => 'Aviso da barra do topo',
                'help'  => 'Uma linha curta, em maiúsculas na barra dourada da loja. Para o que '
                         . 'muda com a época. Deixe vazio para não a mostrar.',
            ],
            /* O rodapé de cada ficha de produto. A Casa vende artigos de uso
               ritual, e a lei de defesa do consumidor não gosta de promessas
               de resultado — a frase que enquadra isso escreve-se uma vez e
               aparece em todas as peças, em vez de ir copiada à mão para
               dentro de cada descrição e depois só meia dúzia delas ser
               corrigida quando a frase mudar. */
            'shop.aviso_produto' => [
                'type'  => 'textarea',
                'label' => 'Nota legal no fim de cada ficha',
                'help'  => 'Em letra pequena por baixo de cada produto. Para dizer que os '
                         . 'artigos são de uso ritual e que as propriedades descritas são as '
                         . 'da tradição. Deixe vazio para não a mostrar.',
            ],
            'shop.email' => [
                'type'   => 'text',
                'global' => true,
                'label'  => 'E-mail para avisos de encomenda',
                'help'   => 'Para onde vai o aviso de cada encomenda paga. Vazio usa o e-mail '
                          . 'de contacto da Casa.',
            ],
        ],
    ],

    'shipping' => [
        'label'  => 'Portes de envio',
        'help'   => 'As zonas e os escalões de preço estão em Loja > Portes, porque são uma '
                  . 'tabela e não um campo. Aqui fica só o que vale para a loja inteira.',
        'fields' => [
            'shipping.free_from' => [
                'type'   => 'text',
                'global' => true,
                'label'  => 'Envio grátis a partir de',
                'help'   => 'O valor da encomenda, sem portes, a partir do qual o envio não é '
                          . 'cobrado. Deixe vazio para cobrar sempre.',
                'placeholder' => '50,00',
            ],
            'shipping.discreet' => [
                'type'  => 'text',
                'label' => 'A promessa da embalagem',
                'help'  => 'A linha que a loja mostra sobre como a encomenda vai embalada. '
                         . 'Numa casa destas é o que mais se pergunta.',
                'placeholder' => 'Sem referência ao conteúdo no exterior',
            ],
        ],
    ],

    // -----------------------------------------------------------------------
    // As consultas.
    //
    // O que é da Casa e não de cada consulta: onde se vai estar quando é online,
    // e com que antecedência se pode desmarcar. O que é de cada consulta — a
    // duração, o preço, o horário — está em Consultas.
    // -----------------------------------------------------------------------
    'readings' => [
        'label'  => 'Consultas',
        'help'   => 'O que vale para todas as consultas. A duração, o preço e o horário de cada '
                  . 'uma estão em Consultas.',
        'fields' => [
            'readings.online_note' => [
                'type'  => 'textarea',
                'rows'  => 3,
                'label' => 'O que dizer de uma consulta online',
                'help'  => 'Vai no e-mail de quem marcou online. Diga como a sessão acontece e '
                         . 'quando é que a ligação chega — não cole aqui a ligação, que é '
                         . 'diferente em cada sessão.',
            ],
            /* A frase por baixo de «Consultas», na página da lista. Texto da
               Casa e não da interface: quem o escreve é quem dá as consultas.
               Vazia esconde o parágrafo. */
            'readings.intro' => [
                'type'  => 'textarea',
                'label' => 'Frase de entrada das consultas',
                'help'  => 'Por baixo do título «Consultas». Uma ou duas linhas sobre o que a '
                         . 'Casa faz à mesa.',
            ],
            'readings.cancel_hours' => [
                'type'   => 'number',
                'min'    => 0,
                'max'    => 168,
                'global' => true,
                'label'  => 'Horas antes para poder desmarcar',
                'help'   => 'Com quanta antecedência é que quem marcou ainda pode desmarcar pelo '
                          . 'site. Passado esse prazo, o botão deixa de aparecer e fica o '
                          . 'telefone — que é o que a Casa quer quando a mesa já está preparada.',
            ],
            'readings.talk_url' => [
                'type'  => 'url',
                'label' => 'Onde levar o «Falar com o Covil»',
                'help'  => 'O botão das consultas que não têm agenda — os trabalhos espirituais. '
                         . 'Costuma ser a âncora do formulário de contacto, #contacto, ou o '
                         . 'WhatsApp. Vazio não desenha botão nenhum nessas consultas.',
            ],
        ],
    ],

    'legal' => [
        'label'  => 'Legal',
        'help'   => 'As páginas que a lei pede. Escrevem-se em Páginas como qualquer outra; o que '
                  . 'fica aqui é onde o rodapé as vai buscar.',
        'fields' => [
            'legal.privacy_url' => [
                'type'   => 'url',
                'label'  => 'Política de privacidade',
                'help'   => 'Vazio não põe a ligação no rodapé — e um site que guarda nomes, '
                          . 'telefones e o que traz cada pessoa a uma consulta precisa de a ter.',
            ],
            'legal.terms_url' => [
                'type'  => 'url',
                'label' => 'Termos e condições',
            ],
            'legal.company' => [
                'type'   => 'text',
                'global' => true,
                'label'  => 'Nome fiscal e NIF',
                'help'   => 'Como a empresa se chama nas facturas. Sai nos e-mails de encomenda.',
            ],
        ],
    ],
];
