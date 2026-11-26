<?php
/**
 * As palavras deste site, em português.
 *
 * Só o que é da Covil Ancestral. Tudo o que o CMS já diz — a loja, o cesto, os
 * e-mails de encomenda — vem do catálogo do pacote, e uma linha escrita aqui com
 * a mesma chave passa-lhe à frente. Ver Admedia\Core\Lang.
 *
 * **O que está aqui e o que está na base de dados.** Aqui fica a moldura: os
 * botões, as etiquetas dos campos, as mensagens de erro — o que é igual em todas
 * as páginas e não é escrito pela casa. O conteúdo — os títulos, os textos, os
 * nomes das consultas e dos produtos — está na base de dados, uma linha por
 * idioma, e edita-se no backoffice. Um nome de produto escrito aqui era um nome
 * de produto que a casa não podia mudar sem um programador.
 *
 * Uma frase que falte aparece no ecrã como a própria chave, `marcacao.pick`, que
 * se vê e se corrige — em vez de um botão sem texto que ninguém repara que está
 * vazio.
 */

return [

    // ---------------------------------------------------------------------
    // A moldura do site.
    // ---------------------------------------------------------------------
    'site.skip'       => 'Saltar para o conteúdo',
    'site.menu'       => 'Menu',
    'site.menu_main'  => 'Menu principal',
    'site.menu_open'  => 'Abrir o menu',
    'site.menu_close' => 'Fechar o menu',
    'site.book'       => 'Marcar consulta',
    'site.lang'       => 'Idioma',
    'site.cart'       => 'Cesto',
    'site.scroll'     => 'Desce',
    'site.signin'     => 'Entrar na minha conta',
    'site.account'    => 'A minha conta',

    'footer.where'     => 'Onde',
    'footer.contact'   => 'Falar com a Casa',
    'footer.hours'     => 'Horário',
    'footer.follow'    => 'Segue a Casa',
    'footer.shop'      => 'A loja',
    'footer.readings'  => 'As consultas',
    'footer.privacy'   => 'Privacidade',
    'footer.terms'     => 'Termos e condições',
    'footer.cookies'   => 'Política de cookies',
    'footer.ral'       => 'Resolução alternativa de litígios',
    'footer.complaints' => 'Livro de Reclamações Eletrónico',
    'footer.rights'    => 'Todos os direitos reservados',

    // ---------------------------------------------------------------------
    // O boletim da lua, no rodapé.
    // ---------------------------------------------------------------------
    'footer.nl_title' => 'A lua do mês no teu email',
    'footer.nl_text'  => 'No início de cada mês enviamos o calendário lunar, os rituais '
                       . 'sugeridos e as novidades da loja.',
    'footer.nl_place' => 'O teu email',
    'footer.nl_send'  => 'Subscrever',
    'footer.nl_ok'    => 'Obrigado. Até à próxima lua.',
    'footer.nl_gift'  => 'Ao subscrever, recebes o Guia do ritual de lua cheia em PDF.',
    'footer.house'    => 'A Casa',
    'footer.help'     => 'Ajuda',

    // ---------------------------------------------------------------------
    // Agora na Casa: o próximo sabbat e o calendário lunar.
    //
    // As oito fases pela ordem do ciclo, da lua nova à minguante. A ordem conta:
    // é por ela que App\Services\Lua escolhe o nome, pelo número da fatia.
    // ---------------------------------------------------------------------
    'agora.next'   => 'Próximo sabbat',
    'agora.left'   => 'faltam :n dias',
    'agora.left_1' => 'falta 1 dia',
    'agora.today'  => 'É hoje',
    'agora.kit'    => 'Kit de :sabbat',
    'agora.lunar'  => 'Calendário lunar',
    'agora.now'    => 'Hoje',

    // A ponte entre a loja e as consultas.
    'ponte.left'  => 'Loja · produtos com envio',
    'ponte.right' => 'Consultas · serviços com marcação',

    // O Grimório: as sessões gratuitas.
    'grimorio.related' => 'Usado nesta sessão',
    'grimorio.thumb'   => '[Miniatura do vídeo]',

    // ---------------------------------------------------------------------
    // A mesa de tarot.
    //
    // Os vinte e dois Arcanos Maiores, e o que cada um diz ao direito e ao
    // contrário. Numa linha só por campo, separados por barra: são três
    // frases a traduzir em vez de sessenta e seis.
    // ---------------------------------------------------------------------
    'tarot.title'   => 'Tiragem de 3 cartas',
    'tarot.start'   => 'Baralhar e tirar as cartas',
    'tarot.skip'    => 'Saltar animação',
    'tarot.focus'   => 'Concentra-te na tua pergunta…',
    'tarot.cut'     => 'A cortar o baralho…',
    'tarot.pick'    => 'Escolhe 3 cartas',
    'tarot.reveal'  => 'Toca nas cartas para as revelar',
    'tarot.again'   => 'Nova tiragem',
    'tarot.full'    => 'Marcar leitura completa',
    'tarot.inv'     => 'Invertida',
    'tarot.note'    => 'Tiragem simbólica e gratuita com os 22 Arcanos Maiores.',
    'tarot.pos'     => 'Passado|Presente|Futuro',
    'tarot.names'   => 'O Louco|O Mago|A Sacerdotisa|A Imperatriz|O Imperador|O Hierofante|Os Enamorados|O Carro|A Força|O Eremita|A Roda da Fortuna|A Justiça|O Enforcado|A Morte|A Temperança|O Diabo|A Torre|A Estrela|A Lua|O Sol|O Julgamento|O Mundo',
    'tarot.up'      => 'Novos começos, espontaneidade|Vontade, iniciativa|Intuição, mistério|Abundância, criatividade|Estrutura, estabilidade|Tradição, ensinamento|União, escolhas do coração|Determinação, avanço|Coragem, compaixão|Introspeção, procura interior|Mudança, ciclos|Equilíbrio, verdade|Pausa, nova perspetiva|Transformação, fim de ciclo|Harmonia, paciência|Desejo, apegos|Rutura, revelação súbita|Esperança, renovação|Ilusão, intuição profunda|Alegria, sucesso|Despertar, chamado|Realização, conclusão',
    'tarot.rev'     => 'Imprudência, hesitação|Manipulação, energia dispersa|Segredos, intuição bloqueada|Bloqueio criativo, dependência|Rigidez, controlo excessivo|Rebeldia, questionar regras|Desequilíbrio, indecisão|Falta de rumo, dispersão|Insegurança, impaciência|Isolamento, solidão|Resistência à mudança, atrasos|Injustiça, fugir à responsabilidade|Estagnação, sacrifício inútil|Medo da mudança, apego|Excesso, desequilíbrio|Libertação, quebrar correntes|Evitar a mudança, crise adiada|Desânimo, falta de fé|Clareza a surgir, medos a dissipar|Entusiasmo contido, atrasos|Dúvida, autocrítica|Ciclo por fechar',

    // ---------------------------------------------------------------------
    // A previsão dos signos.
    // ---------------------------------------------------------------------
    'signos.eyebrow'   => 'Previsão dos signos',
    'signos.title'     => 'A tua semana nos astros',
    'signos.note'      => 'Atualizada todas as semanas.',
    'signos.from'      => 'De',
    'signos.to'        => 'a',
    'signos.element'   => 'Elemento',
    'signos.ruler'     => 'Regente',
    'signos.share'     => 'Partilhar o meu signo',
    'signos.names'     => 'Áries|Touro|Gémeos|Caranguejo|Leão|Virgem|Balança|Escorpião|Sagitário|Capricórnio|Aquário|Peixes',
    'signos.planets'   => 'Marte|Vénus|Mercúrio|Lua|Sol|Mercúrio|Vénus|Plutão|Júpiter|Saturno|Urano|Neptuno',
    'signos.elements'  => 'Fogo|Terra|Ar|Água',
    'signos.colors'    => 'Dourado|Verde musgo|Lilás|Azul profundo',
    'signos.meters'    => 'Amor|Trabalho|Energia',
    'signos.lucky'     => 'Número|Dia forte|Cor',

    /* A previsão de cada signo. Uma por signo e igual todas as semanas — o
       que muda com a semana são os medidores e os números, e esses são
       calculados. Está escrita só em português, como na maquete: as outras
       línguas caem para aqui até alguém as traduzir. */
    'signos.text.0' => 'Semana de decisões rápidas e mudanças inesperadas. Evite agir no impulso e tenha atenção às palavras.',
    'signos.text.1' => 'A energia favorece estabilidade, dinheiro e crescimento pessoal. Bom momento para reorganizar prioridades.',
    'signos.text.2' => 'Conversas importantes poderão trazer respostas e mudanças positivas. A comunicação será a sua força.',
    'signos.text.3' => 'Semana sensível emocionalmente. Afaste-se de ambientes negativos e cuide mais da sua paz interior.',
    'signos.text.4' => 'O brilho pessoal estará muito forte. Aproveite para mostrar o seu valor e abrir novos caminhos.',
    'signos.text.5' => 'A semana pede menos controlo e mais descanso mental. Nem tudo precisa de solução imediata.',
    'signos.text.6' => 'Energia favorável para amor, reconciliações e equilíbrio emocional. Escute mais o coração.',
    'signos.text.7' => 'Transformações profundas aproximam-se. O que já não pertence ao seu destino começará a afastar-se.',
    'signos.text.8' => 'Semana positiva para trabalho, novos contactos e oportunidades inesperadas.',
    'signos.text.9' => 'Disciplina e foco serão recompensados. O esforço começa finalmente a trazer resultados.',
    'signos.text.10' => 'A mente estará acelerada. Procure momentos de silêncio e proteção espiritual.',
    'signos.text.11' => 'A espiritualidade estará muito ativa. Sonhos, sinais e intuições terão mensagens importantes.',
    'lua.0' => 'Lua nova',
    'lua.1' => 'Crescente',
    'lua.2' => 'Quarto crescente',
    'lua.3' => 'Crescente gibosa',
    'lua.4' => 'Lua cheia',
    'lua.5' => 'Minguante gibosa',
    'lua.6' => 'Quarto minguante',
    'lua.7' => 'Minguante',


    // ---------------------------------------------------------------------
    // Comprar por intenção.
    //
    // Duas linhas para uma coisa só porque em português uma peça não são duas
    // peças, e «1 peças» num cartão é o género de erro que se vê de longe.
    // ---------------------------------------------------------------------
    'intencao.piece'  => ':n peça',
    'intencao.pieces' => ':n peças',
    'intencao.title'  => 'Para :intencao',

    // A loja: duas frases do pacote que a Casa diz mais curtas.
    // O botão da montra é «+ Adicionar» e não «Adicionar ao carrinho» —
    // ao lado do sinal de mais, o resto da frase é ruído.
    'shop.product.add'      => 'Adicionar',
    'shop.product.sold_out' => 'Esgotado',
    // ---------------------------------------------------------------------
    // Quem está por trás.
    // ---------------------------------------------------------------------
    'about.does'   => 'O que faço',
    'about.doesnt' => 'O que não faço',

    // ---------------------------------------------------------------------
    // As consultas, do lado de fora.
    // ---------------------------------------------------------------------
    'consultas.title'       => 'Consultas',
    'consultas.on_request'  => 'Sob consulta',
    'consultas.with'       => 'Com quem é',
    'consultas.format'      => 'Formato',
    'consultas.duration'    => 'Duração',
    'consultas.duration.note' => 'Começa à hora marcada e termina à hora prevista.',
    'consultas.by_talk'     => 'Sem hora marcada',
    'consultas.by_talk.body' => 'Este trabalho é preparado depois de uma conversa, e por isso não tem horas para escolher. Fala com a Casa e combina-se a partir daí.',
    'consultas.no_slots.body' => 'A agenda está cheia nas próximas semanas. Fala com a Casa — às vezes abre uma hora.',
    'consultas.n_slots'     => ':n horas livres',
    'consultas.last_one'    => 'última',
    'consultas.prev_month'  => 'Mês anterior',
    'consultas.next_month'  => 'Mês seguinte',
    'consultas.today'       => 'Hoje',
    'consultas.before'      => 'Antes da consulta',
    'consultas.prepare'     => 'Como te preparar',
    'consultas.prepare.1'      => 'Traz uma pergunta',
    'consultas.prepare.1.body' => 'Uma pergunta concreta dá uma leitura mais clara. Podes escrevê-la já ao marcar.',
    'consultas.prepare.2'      => 'Um sítio calmo',
    'consultas.prepare.2.body' => 'Online, escolhe um lugar sem interrupções, com boa ligação e auscultadores.',
    'consultas.prepare.3'      => 'Chega cinco minutos antes',
    'consultas.prepare.3.body' => 'A consulta começa à hora marcada e termina à hora prevista.',
    'consultas.others'      => 'Outras consultas',
    'error.404.eyebrow' => 'Lua nova · página não encontrada',
    'error.404.heading' => 'Esta página perdeu-se no escuro',
    'error.404.text'    => 'A ligação pode estar velha, ou a peça já não estar na loja. Segue por um destes caminhos.',
    'grimorio.title'     => 'Grimório',
    'grimorio.eyebrow'   => 'Sessões gratuitas no YouTube',
    'grimorio.intro'     => 'Rituais passo a passo, leituras ao vivo e o que a Casa aprendeu a fazer com ervas, velas e cartas. De graça, e sem contrapartida.',
    'grimorio.channel'   => 'Ver o canal',
    'grimorio.theme'     => 'Tema',
    'grimorio.used'      => 'Com',
    'grimorio.used_in'   => 'O que foi usado',
    'grimorio.chapters'  => 'Capítulos',
    'grimorio.play'      => 'Ver a sessão',
    'grimorio.loads_youtube' => 'Ao carregar, a sessão é carregada do YouTube.',
    'grimorio.coming'    => 'Esta sessão ainda não tem vídeo.',
    'grimorio.others'    => 'Outras sessões',
    'grimorio.empty'     => 'Nenhuma sessão com este tema',
    'sala.title'        => 'A Sala',
    'sala.eyebrow'      => 'Quem cuida do caminho no Covil',
    'sala.intro'        => 'Quem cuida do caminho espiritual no Covil Ancestral. Cada pessoa tem os seus oráculos e a sua forma de ler.',
    'sala.one'          => ':n pessoa',
    'sala.many'         => ':n pessoas',
    'sala.profile'      => 'Perfil',
    'sala.years'        => ':n anos à mesa',
    'sala.at_table'     => 'À mesa',
    'sala.deck'         => 'Baralho',
    'sala.sign'         => 'Signo',
    'sala.reads'        => 'Leituras que dá',
    'sala.reads_one'    => ':n leitura',
    'sala.reads_many'   => ':n leituras',
    'sala.others'       => 'Outras pessoas da Sala',
    'sala.empty'        => 'Ninguém com esta combinação',
    'sala.filter.spec'  => 'Especialidade',
    'sala.filter.fmt'   => 'Formato',
    'sala.filter.lang'  => 'Língua',
    'sala.booking_note' => 'A agenda é de cada leitura e não de cada pessoa: escolhes a leitura e a hora, e a Casa diz-te com quem é.',
    'sala.rule.1'        => 'A mesma raiz',
    'sala.rule.1.body'   => 'Quem está na Sala aprendeu no Covil, e trabalha com os mesmos fundamentos.',
    'sala.rule.2'        => 'As mesmas regras',
    'sala.rule.2.body'   => 'Preço fechado, sem promessas de resultado, e desmarcação livre até à antecedência indicada nos Termos.',
    'sala.rule.3'        => 'Muda quando quiseres',
    'sala.rule.3.body'   => 'Podes voltar à mesma pessoa ou experimentar outra leitura.',
    'contacto.where'      => 'Onde',
    'contacto.hours'      => 'Horário',
    'contacto.subject'    => 'Sobre o quê',
    'contacto.message'    => 'A tua mensagem',
    'contacto.consent'    => 'Autorizo a Casa a guardar estes dados para me responder.',
    'contacto.send'       => 'Enviar',
    'contacto.sent'       => 'Está enviado',
    'contacto.sent.body'  => 'A Casa responde assim que puder. Se for urgente, telefona.',
    'contacto.slow_down'  => 'Demasiadas mensagens seguidas. Tenta daqui a pouco.',
    'contacto.err.message' => 'Diz-nos o que precisas.',
    'consultas.to_shop'    => 'Ver a loja',
    'consultas.next_slot'  => 'Próxima vaga · :when',
    'consultas.no_slots'   => 'Sem vagas nas próximas semanas',
    'consultas.book'        => 'Marcar',
    'consultas.talk'        => 'Falar com o Covil',
    'consultas.agenda'      => 'Ver agenda',
    'consultas.mode.ambos'      => 'Online ou presencial',
    'consultas.mode.presencial' => 'Presencial',
    'consultas.mode.online'     => 'Online',

    /* Dito em todos os sítios onde se marca, e não só numa página de termos. É
       uma exigência de quem vende serviços desta natureza, e é também o que
       separa a Casa de quem promete o que não pode prometer. */
    'consultas.disclaimer' => 'As leituras são orientação espiritual e não '
                           . 'substituem aconselhamento médico, psicológico, '
                           . 'jurídico ou financeiro.',

    'consultas.none'        => 'Não há horas marcáveis nos próximos dias. '
                             . 'Fale com a Casa e combinamos.',
    'consultas.pick_day'    => 'Escolhe o dia',
    'consultas.pick_time'   => 'Escolhe a hora',
    'consultas.free_one'    => '1 lugar',
    'consultas.free_many'   => ':count lugares',

    // ---------------------------------------------------------------------
    // O formulário de marcação.
    // ---------------------------------------------------------------------
    'marcacao.title'    => 'Marcar',
    'marcacao.name'     => 'Como te chamas',
    'marcacao.email'    => 'E-mail',
    'marcacao.phone'    => 'Telefone',
    'marcacao.people'   => 'Quantas pessoas',
    'marcacao.mode'     => 'Onde',
    'marcacao.note'     => 'O que te traz',
    'marcacao.note_help' => 'Não é obrigatório. Ajuda a preparar a consulta.',
    'marcacao.consent'  => 'Autorizo a Casa a guardar estes dados para tratar da marcação.',
    'marcacao.submit'   => 'Confirmar marcação',
    'marcacao.phone_optional' => 'opcional',

    'marcacao.thanks'   => 'Obrigado — a tua marcação ficou registada.',
    'marcacao.pick'     => 'Escolhe a consulta e a hora.',
    'marcacao.missing'  => 'Falta alguma coisa — vê os campos assinalados.',
    'marcacao.taken'    => 'Essa hora deixou de estar livre enquanto preenchias. '
                         . 'Escolhe outra — as que ainda têm lugar estão na lista.',
    'marcacao.busy'     => 'A agenda está ocupada neste instante. Tenta outra vez.',
    'marcacao.too_many_same_email' => 'Já há várias marcações com este e-mail nas '
                                    . 'últimas horas. Fala com a Casa para marcar mais.',
    'marcacao.slow_down' => 'Demasiados pedidos seguidos. Tenta daqui a :wait.',

    'marcacao.err.name'       => 'Diz-nos como te chamas.',
    'marcacao.err.name_long'  => 'Esse nome é comprido de mais.',
    'marcacao.err.email'      => 'Precisamos de um e-mail para te mandar a confirmação.',
    'marcacao.err.email_bad'  => 'Isso não parece um endereço de e-mail.',
    'marcacao.err.phone_long' => 'Esse número é comprido de mais.',
    'marcacao.err.mode'       => 'Diz se é presencial ou online.',
    'marcacao.err.people'     => 'Diz quantas pessoas vêm.',
    'marcacao.err.only_left'  => 'Nessa hora só resta(m) :count lugar(es).',
    'marcacao.err.call_us'    => 'Para mais de :max pessoas, fala com a Casa.',
    'marcacao.err.note_long'  => 'Esse texto é comprido de mais.',
    'marcacao.err.consent'    => 'Precisamos da tua autorização para guardar os dados.',

    // ---------------------------------------------------------------------
    // A marcação feita.
    // ---------------------------------------------------------------------
    'marcacao.done.title'   => 'Está marcado',
    'marcacao.done.code'    => 'O teu código',
    'marcacao.done.code_help' => 'Guarda-o. É o que dizes se telefonares.',
    'marcacao.done.when'    => 'Quando',
    'marcacao.done.what'    => 'O quê',
    'marcacao.done.where'   => 'Onde',
    'marcacao.done.cancel'  => 'Desmarcar',
    'marcacao.done.cancel_confirm' => 'Desmarcar esta consulta?',
    'marcacao.done.past'    => 'Esta consulta já aconteceu.',
    'marcacao.done.cancelled' => 'Esta marcação está desmarcada.',
    'marcacao.done.online_note' => 'A ligação para a sessão vai no e-mail, '
                                 . 'pouco antes da hora.',

    'marcacao.not_found'        => 'Essa marcação não existe.',
    'marcacao.already_happened' => 'Essa consulta já aconteceu.',
    'marcacao.cancelled'        => 'Marcação desmarcada. A hora voltou a ficar livre.',
    'marcacao.was_cancelled'    => 'Esta marcação já estava desmarcada.',

    // ---------------------------------------------------------------------
    // A loja, do lado de fora. Ver views/shop/.
    //
    // «Peças» e não «produtos» no cartão da intenção, e «produtos» aqui na
    // contagem dos resultados: uma é a prateleira da Casa, a outra é o que o
    // filtro devolveu. A maquete escreve as duas assim.
    // ---------------------------------------------------------------------
    'loja.title'          => 'A Loja',
    'loja.breadcrumb'      => 'Onde está',
    'loja.looking_for'     => 'Procuro',
    'loja.filter'          => 'Filtrar',
    'loja.clear'           => 'Limpar filtros',
    'loja.choose'          => 'Escolher',
    'loja.result'          => ':n produto',
    'loja.results'         => ':n produtos',
    'loja.filter.category' => 'Categoria',
    'loja.filter.intent'   => 'Intenção',
    'loja.filter.moon'     => 'Fase lunar',
    'loja.filter.stock'    => 'Disponibilidade',
    'loja.filter.in_stock' => 'Em stock',
    'loja.sort'            => 'Ordenar',
    'loja.sort.catalogue'  => 'Ordem da Casa',
    'loja.sort.new'        => 'Novidades',
    'loja.sort.cheap'      => 'Preço: mais baixo',
    'loja.sort.dear'       => 'Preço: mais alto',
    'loja.badge.new'       => 'Novo',
    'loja.badge.few'       => 'Últimas',
    'loja.from'            => 'desde :price',
    'loja.vat_included'    => 'IVA incluído',
    'loja.moon_for'        => 'Fase lunar recomendada',
    'loja.moon_light'      => ':n% de luz',
    'loja.variant'         => 'Escolhe',
    'loja.less'           => 'Menos',
    'loja.more'           => 'Mais',
    'loja.quantity'        => 'Quantidade',
    'loja.add'             => 'Juntar ao cesto',
    'loja.stock.yes'       => 'Em stock, sai em 24 h',
    'loja.stock.few'       => 'Últimas :n na prateleira',
    'loja.sold_out.more'   => 'Esgotado · a Casa está a preparar mais',
    'loja.sold_out.body'   => 'Esta peça é preparada à mão e no tempo da lua, por isso não volta num dia. Fala com a Casa se precisas dela para uma data certa.',
    'loja.discreet'        => 'Embalagem discreta',
    'loja.cart.title'        => 'O teu cesto',
    'loja.cart.empty'        => 'O cesto está vazio',
    'loja.cart.empty.body'   => 'Começa pela intenção: proteção, amor, prosperidade, limpeza ou sono. A loja mostra-te o que a Casa prepara para cada uma.',
    'loja.cart.to_shop'      => 'Ir à loja',
    'loja.cart.keep_looking' => 'Continuar a ver a loja',
    'loja.cart.summary'      => 'Resumo',
    'loja.cart.total'        => 'Total',
    'loja.cart.checkout'     => 'Finalizar compra',
    'loja.cart.free_left'    => 'Faltam :price para portes grátis',
    'loja.cart.free_yes'     => 'Tens portes grátis',
    'loja.cart.ship_estimate'=> 'estimado para :zone',
    'loja.cart.ship_next'    => 'no passo seguinte',
    'loja.cart.returns'      => 'Devoluções em 14 dias',
    'loja.cart.cannot_sell'  => 'A loja ainda não aceita pagamentos. Fala com a Casa para encomendar o que está no cesto.',
    'loja.step.contact'      => 'Contacto',
    'loja.step.contact.why'  => 'Para onde vai a confirmação da encomenda e o aviso de que seguiu.',
    'loja.step.shipping'     => 'Envio',
    'loja.step.shipping.address' => 'A morada de entrega é pedida na página segura de quem recebe o pagamento, no passo seguinte.',
    'loja.step.payment'      => 'Pagamento',
    'loja.step.payment.hosted' => 'Numa página segura, fora deste site',
    'loja.step.payment.transfer' => 'Paga por transferência, e a encomenda segue quando o dinheiro chegar',
    'loja.transfer.lead' => 'A tua encomenda está guardada. Falta só a transferência — os dados estão aqui em baixo.',
    'shop.email.awaiting_subject' => 'A tua encomenda :reference — falta transferir',
    'shop.email.awaiting_lead' => 'Guardámos a tua encomenda :reference. Falta só a transferência — os dados estão aqui.',
    'shop.email.awaiting_pay_now' => 'Pagar agora',
    'shop.email.awaiting_or_transfer' => 'Ou, se preferires, transfere directamente para a conta abaixo.',
    'shop.email.awaiting_declare' => 'Assim que transferires, avisa-nos:',
    'shop.email.awaiting_declare_link' => 'já paguei',
    'loja.paid.title' => 'Obrigado — vamos conferir',
    'loja.paid.lead' => 'Ficámos a saber que transferiste. Assim que o dinheiro aparecer na conta, a encomenda segue e recebes aviso.',
    'loja.paid.note' => 'Se transferiste há pouco, pode demorar um dia útil a chegar. Não é preciso avisar outra vez.',
    'loja.paid.back' => 'Voltar à loja',
    'loja.transfer.title' => 'Falta transferir',
    'loja.transfer.holder' => 'Para',
    'loja.transfer.iban' => 'IBAN',
    'loja.transfer.bic' => 'BIC/SWIFT',
    'loja.transfer.amount' => 'Valor',
    'loja.transfer.reference' => 'Referência',
    'loja.transfer.note' => 'Escreve a referência na descrição da transferência — é por ela que damos com o teu pagamento. A encomenda fica reservada :dias dias e segue assim que o dinheiro chegar.',
    'loja.step.terms'        => 'Li e aceito os Termos e condições e a Política de devoluções',
    'loja.step.place'        => 'Pagar',
    'loja.step.ral'          => 'Livro de Reclamações Eletrónico · Resolução alternativa de litígios: [Entidade RAL]',
    'loja.step.your_order'   => 'A tua encomenda',
    'loja.step.change'       => 'Mudar',
    'loja.done.title'        => 'Obrigado. A Casa já recebeu o teu pedido.',
    'loja.done.next'         => 'O que acontece agora',
    'loja.done.step1'        => 'Recebida',
    'loja.done.step1.body'   => 'O pedido entrou na Casa.',
    'loja.done.step2'        => 'Preparada e consagrada',
    'loja.done.step2.body'   => 'Cada peça é preparada à mão antes de sair.',
    'loja.done.step3'        => 'Enviada',
    'loja.done.step3.body'   => 'Recebes aviso por email quando seguir.',
    'loja.done.step4'        => 'Entregue',
    'loja.done.step4.body'   => 'Em embalagem discreta.',
    'loja.done.delivery'     => 'Entrega',
    'loja.done.back'         => 'Voltar à loja',
    'loja.drawer.next'       => 'Envio e códigos de desconto no passo seguinte.',
    'loja.drawer.see'        => 'Ver o cesto',
    'loja.announce.free'     => 'Portes grátis acima de :price no Continente',
    'loja.kit.eyebrow'     => 'Completar o ritual',
    'loja.kit.title'       => 'O que a Casa usa com esta peça',
    'loja.kit.add'         => 'Juntar o conjunto',
    'loja.kit.one'         => ':n peça escolhida',
    'loja.kit.many'        => ':n peças escolhidas',
    'loja.kit.added'       => 'Juntámos :n peças ao cesto.',
    'loja.kit.left_out'    => 'Ficou de fora, porque se escolhe por tamanho na ficha: :names',
    'loja.empty'           => 'Nada com esta combinação',
    'loja.empty.body'      => 'Tira um dos filtros ou procura por outra palavra. Se procuras algo que não está na loja, a Casa pode prepará-lo por encomenda.',
];
