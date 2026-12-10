-- ---------------------------------------------------------------------------
-- A colecção de banhos místicos do Covil da Bruxa Débora.
--
-- Dez preparações de 100 ml, prateleira própria, 20 € cada uma — o mesmo
-- preço dos sprays — e à venda desde já: o preço veio com a lista, por isso
-- não há a espera que a 0032 teve de fazer.
--
-- **Dois nomes repetem-se na casa**: já existe um spray Descarrego e um spray
-- Abre-Caminhos, e o slug é único. Os dez levam por isso o prefixo `banho-`,
-- e não só os dois que chocavam: meia linha com prefixo e meia sem é a que
-- obriga a decorar qual é qual. O nome na montra não muda; muda o endereço.
--
-- **O stock fica a zero de propósito**, como nos sprays e na Linha Animal:
-- ninguém disse quantos frascos há. A zero aparecem como esgotadas, que é
-- melhor do que vender o que não existe. A contagem escreve-se em
-- Loja > Produtos.
--
-- **Os textos são os que a Débora escreveu e mais nada.** Os sprays levam uma
-- lista de intenções espirituais e uma frase de poder no fim; estes não vieram
-- com nenhuma das duas, e escrevê-las aqui era pôr na boca da casa palavras
-- que a casa não disse. A ficha fica mais curta do que a de um spray até ela
-- as dar.
--
-- O modo de utilização é igual nos dez e vai na descrição, que é onde está no
-- rótulo. A quantidade e a utilização vão nos atributos, que é onde a ficha já
-- os sabe desenhar, na tabela ao fundo.
-- ---------------------------------------------------------------------------

INSERT INTO product_categories (locale, parent_id, slug, name, description, sort_order, is_published)
SELECT 'pt', NULL, 'banhos-misticos', 'Banhos Místicos',
       'Dez banhos de 100 ml, cada um para uma intenção: da purificação à proteção, da prosperidade ao amor, do corte de demandas à abertura de caminhos. Para usar sobre o corpo, depois do banho de higiene habitual.',
       6, 1
WHERE NOT EXISTS (
    SELECT 1 FROM (SELECT slug FROM product_categories) c WHERE c.slug = 'banhos-misticos'
);

INSERT INTO products
    (locale, slug, name, summary, description, price_cents, vat_rate, stock, weight_g, sort_order, is_published, image, image_alt)
SELECT * FROM (
    SELECT 'pt' AS locale,
           'banho-comigo-ninguem-pode' AS slug,
           'Comigo Ninguém Pode' AS name,
           'Proteção e força espiritual' AS summary,
           '<p>Há momentos em que precisamos de vestir a nossa força e recordar à nossa alma o poder que carrega.</p><p>O Banho Místico Comigo Ninguém Pode é dedicado à proteção espiritual, à firmeza pessoal e ao fortalecimento da nossa energia perante influências negativas, invejas e ambientes carregados.</p><p>Representado pelo escudo e pelo leão dourado, simboliza a coragem, a soberania e a força de quem se mantém de pé perante as adversidades da vida.</p><p>Um banho para quem deseja caminhar com segurança, firmeza e respeito pelo seu próprio poder espiritual.</p><h3>Modo de utilização</h3><p>Após o banho de higiene habitual, deita lentamente o banho místico já preparado sobre o corpo, do pescoço para baixo.</p>' AS description,
           2000 AS price_cents,
           NULL AS vat_rate,
           0 AS stock,
           0 AS weight_g,
           30 AS sort_order,
           1 AS is_published,
           '/assets/img/banho-comigo-ninguem-pode.jpg' AS image,
           'Banho Místico Comigo Ninguém Pode, 100 ml, do Covil da Bruxa Débora' AS image_alt
    UNION ALL SELECT 'pt',
           'banho-tira-peso',
           'Tira-Peso',
           'Libertação de cargas negativas',
           '<p>Nem todo o peso que carregamos nos pertence. Por vezes, trazemos connosco as preocupações, as palavras e as energias dos lugares por onde passamos.</p><p>O Banho Místico Tira-Peso é dedicado à libertação das cargas energéticas acumuladas no quotidiano, especialmente após momentos de tensão, conflitos ou contacto com ambientes espiritualmente densos.</p><p>A pena dourada e turquesa representa a leveza da alma, a liberdade e o regresso à serenidade interior.</p><p>Um cuidado espiritual para aqueles dias em que sentes que precisas de deixar ir aquilo que já carregaste durante demasiado tempo.</p><h3>Modo de utilização</h3><p>Após o banho de higiene habitual, deita lentamente o banho místico já preparado sobre o corpo, do pescoço para baixo.</p>',
           2000,
           NULL,
           0,
           0,
           31,
           1,
           '/assets/img/banho-tira-peso.jpg',
           'Banho Místico Tira-Peso, 100 ml, do Covil da Bruxa Débora'
    UNION ALL SELECT 'pt',
           'banho-da-fortuna',
           'Banho da Fortuna',
           'Dinheiro e abundância',
           '<p>Que a fartura encontre morada na tua vida e que os frutos do teu trabalho sejam sempre abençoados.</p><p>O Banho da Fortuna é dedicado aos rituais de prosperidade, atração de boas oportunidades financeiras e abertura dos caminhos materiais.</p><p>Especialmente indicado para quem deseja trabalhar espiritualmente a abundância nos negócios, nas vendas, no trabalho e na vida financeira.</p><p>A cornucópia dourada, repleta de moedas, representa a fertilidade material, a prosperidade e a multiplicação dos recursos.</p><p>Um banho para celebrar a capacidade de receber, conquistar e fazer prosperar aquilo que construímos.</p><h3>Modo de utilização</h3><p>Após o banho de higiene habitual, deita lentamente o banho místico já preparado sobre o corpo, do pescoço para baixo.</p>',
           2000,
           NULL,
           0,
           0,
           32,
           1,
           '/assets/img/banho-da-fortuna.jpg',
           'Banho Místico Banho da Fortuna, 100 ml, do Covil da Bruxa Débora'
    UNION ALL SELECT 'pt',
           'banho-quebra-inveja',
           'Quebra-Inveja',
           'Contra o mau-olhado',
           '<p>Nem todos os olhos que nos observam conhecem o caminho que percorremos para chegar onde estamos.</p><p>O Banho Místico Quebra-Inveja é dedicado à limpeza e à proteção espiritual contra o mau-olhado, a inveja, a cobiça e as vibrações negativas associadas à exposição da nossa vida pessoal e profissional.</p><p>O olho azul envolvido em ouro simboliza a vigilância espiritual e a proteção daquilo que conquistámos.</p><p>Um banho especialmente dedicado a quem deseja preservar a sua paz, proteger os seus projetos e continuar a brilhar com confiança.</p><h3>Modo de utilização</h3><p>Após o banho de higiene habitual, deita lentamente o banho místico já preparado sobre o corpo, do pescoço para baixo.</p>',
           2000,
           NULL,
           0,
           0,
           33,
           1,
           '/assets/img/banho-quebra-inveja.jpg',
           'Banho Místico Quebra-Inveja, 100 ml, do Covil da Bruxa Débora'
    UNION ALL SELECT 'pt',
           'banho-descarrego',
           'Descarrego',
           'Purificação profunda',
           '<p>Há ciclos que pedem uma limpeza profunda, um momento de recolhimento e um reencontro com a nossa essência.</p><p>O Banho Místico Descarrego é dedicado à purificação espiritual e à libertação das energias densas acumuladas ao longo do tempo.</p><p>É indicado para momentos de encerramento de ciclos, após períodos de conflitos, desgaste espiritual ou quando sentimos necessidade de renovar a nossa energia.</p><p>O defumador dourado, envolvido em fumo violeta, representa a transmutação, a limpeza e a renovação espiritual.</p><p>Um banho para deixar para trás os resíduos do passado e abrir espaço para uma nova etapa.</p><h3>Modo de utilização</h3><p>Após o banho de higiene habitual, deita lentamente o banho místico já preparado sobre o corpo, do pescoço para baixo.</p>',
           2000,
           NULL,
           0,
           0,
           34,
           1,
           '/assets/img/banho-descarrego.jpg',
           'Banho Místico Descarrego, 100 ml, do Covil da Bruxa Débora'
    UNION ALL SELECT 'pt',
           'banho-desata-nos',
           'Desata-Nós',
           'Libertação de bloqueios',
           '<p>Existem nós que o tempo aperta, que o silêncio alimenta e que a nossa alma deseja finalmente desatar.</p><p>O Banho Místico Desata-Nós é dedicado aos trabalhos espirituais de desbloqueio, libertação de vínculos energéticos e resolução de situações que parecem permanecer estagnadas.</p><p>Destina-se a quem atravessa dificuldades repetitivas, caminhos embaraçados, questões emocionais mal resolvidas ou situações que impedem o seu crescimento pessoal.</p><p>O cordão dourado a desfazer-se simboliza a libertação das amarras e a recuperação da liberdade de escolher o próprio caminho.</p><p>Um banho para quem está preparado para soltar, libertar e seguir em frente.</p><h3>Modo de utilização</h3><p>Após o banho de higiene habitual, deita lentamente o banho místico já preparado sobre o corpo, do pescoço para baixo.</p>',
           2000,
           NULL,
           0,
           0,
           35,
           1,
           '/assets/img/banho-desata-nos.jpg',
           'Banho Místico Desata-Nós, 100 ml, do Covil da Bruxa Débora'
    UNION ALL SELECT 'pt',
           'banho-abre-caminhos',
           'Abre-Caminhos',
           'Novas oportunidades',
           '<p>Que se abram as portas certas, que surjam novas possibilidades e que os teus passos encontrem direção.</p><p>O Banho Místico Abre-Caminhos é dedicado à abertura espiritual de caminhos nas diferentes áreas da vida, desde o amor e o trabalho até aos negócios, aos projetos pessoais e às novas conquistas.</p><p>Especialmente indicado para quem deseja iniciar uma nova etapa, procurar emprego, começar um negócio ou encontrar direção perante uma mudança importante.</p><p>A chave dourada representa o acesso a novas oportunidades, a passagem entre ciclos e os mistérios que aguardam do outro lado de cada porta.</p><p>Um banho para quem deseja voltar a caminhar com esperança, determinação e confiança.</p><h3>Modo de utilização</h3><p>Após o banho de higiene habitual, deita lentamente o banho místico já preparado sobre o corpo, do pescoço para baixo.</p>',
           2000,
           NULL,
           0,
           0,
           36,
           1,
           '/assets/img/banho-abre-caminhos.jpg',
           'Banho Místico Abre-Caminhos, 100 ml, do Covil da Bruxa Débora'
    UNION ALL SELECT 'pt',
           'banho-quebra-feiticos',
           'Quebra-Feitiços',
           'Corte de bruxarias e demandas',
           '<p>Que se desfaça toda a amarra e que a tua liberdade espiritual permaneça soberana.</p><p>O Banho Místico Quebra-Feitiços é dedicado aos rituais de corte espiritual, quebra de demandas, limpeza de influências negativas e libertação de ligações energéticas indesejadas.</p><p>Dentro da tradição esotérica, este banho é procurado por quem deseja reforçar a sua defesa espiritual e realizar um ritual simbólico de rompimento com aquilo que sente limitar a sua energia.</p><p>As correntes douradas partidas representam a quebra das amarras, a libertação e a recuperação do domínio sobre o próprio caminho.</p><p>Um banho de firmeza, corte e proteção espiritual.</p><h3>Modo de utilização</h3><p>Após o banho de higiene habitual, deita lentamente o banho místico já preparado sobre o corpo, do pescoço para baixo.</p>',
           2000,
           NULL,
           0,
           0,
           37,
           1,
           '/assets/img/banho-quebra-feiticos.jpg',
           'Banho Místico Quebra-Feitiços, 100 ml, do Covil da Bruxa Débora'
    UNION ALL SELECT 'pt',
           'banho-vence-tudo',
           'Vence Tudo',
           'Superação e vitória',
           '<p>A coroa pertence a quem conhece as suas batalhas e continua a caminhar, mesmo quando o caminho se torna difícil.</p><p>O Banho Místico Vence Tudo é dedicado à força de vontade, à determinação, à superação de obstáculos e à conquista dos objetivos pessoais e profissionais.</p><p>Especialmente indicado para momentos em que precisamos de coragem para enfrentar desafios, entrevistas, exames, concorrência ou decisões importantes.</p><p>A coroa dourada, rodeada por folhas de louro, representa a vitória, o mérito, o reconhecimento e a dignidade de quem acredita na sua própria capacidade.</p><p>Um banho para despertar o guerreiro que existe dentro de ti.</p><h3>Modo de utilização</h3><p>Após o banho de higiene habitual, deita lentamente o banho místico já preparado sobre o corpo, do pescoço para baixo.</p>',
           2000,
           NULL,
           0,
           0,
           38,
           1,
           '/assets/img/banho-vence-tudo.jpg',
           'Banho Místico Vence Tudo, 100 ml, do Covil da Bruxa Débora'
    UNION ALL SELECT 'pt',
           'banho-amor-e-magnetismo',
           'Amor e Magnetismo',
           'Atração e poder pessoal',
           '<p>Existe uma magia especial em quem reconhece o próprio valor, abraça a sua essência e se permite florescer.</p><p>O Banho Místico Amor e Magnetismo é dedicado à valorização pessoal, à sensualidade, ao amor-próprio e à atração de relações verdadeiras e recíprocas.</p><p>Ideal para quem deseja trabalhar espiritualmente o seu poder de sedução, despertar a confiança, renovar a energia amorosa ou abrir o coração a novas experiências.</p><p>O coração de rubi, acompanhado pela rosa vermelha, representa a paixão, o encanto, o desejo e a força magnética do amor.</p><p>Um banho para te recordares de que também mereces ser desejada, respeitada, valorizada e amada.</p><h3>Modo de utilização</h3><p>Após o banho de higiene habitual, deita lentamente o banho místico já preparado sobre o corpo, do pescoço para baixo.</p>',
           2000,
           NULL,
           0,
           0,
           39,
           1,
           '/assets/img/banho-amor-e-magnetismo.jpg',
           'Banho Místico Amor e Magnetismo, 100 ml, do Covil da Bruxa Débora'
) AS novos
WHERE NOT EXISTS (
    SELECT 1 FROM (SELECT slug FROM products) p WHERE p.slug = novos.slug
);

-- Na prateleira dos banhos. Pelos slugs e não pelos ids, que não são os mesmos
-- em todas as bases de dados.
INSERT IGNORE INTO product_category_map (product_id, category_id)
SELECT p.id, c.id
  FROM products p
  JOIN product_categories c ON c.slug = 'banhos-misticos'
 WHERE p.slug IN ('banho-comigo-ninguem-pode', 'banho-tira-peso', 'banho-da-fortuna', 'banho-quebra-inveja', 'banho-descarrego', 'banho-desata-nos', 'banho-abre-caminhos', 'banho-quebra-feiticos', 'banho-vence-tudo', 'banho-amor-e-magnetismo');

INSERT IGNORE INTO product_attribute_values (product_id, attribute_id, value, sort_order)
SELECT p.id, a.id, '100 ml', 3
  FROM products p JOIN product_attributes a ON a.name = 'Quantidade'
 WHERE p.slug IN ('banho-comigo-ninguem-pode', 'banho-tira-peso', 'banho-da-fortuna', 'banho-quebra-inveja', 'banho-descarrego', 'banho-desata-nos', 'banho-abre-caminhos', 'banho-quebra-feiticos', 'banho-vence-tudo', 'banho-amor-e-magnetismo');

-- «Corporal» onde os sprays dizem «Ambiental», e o uso externo porque está no
-- rótulo e é a única parte da utilização que é um aviso.
INSERT IGNORE INTO product_attribute_values (product_id, attribute_id, value, sort_order)
SELECT p.id, a.id, 'Corporal, uso externo', 4
  FROM products p JOIN product_attributes a ON a.name = 'Utilização'
 WHERE p.slug IN ('banho-comigo-ninguem-pode', 'banho-tira-peso', 'banho-da-fortuna', 'banho-quebra-inveja', 'banho-descarrego', 'banho-desata-nos', 'banho-abre-caminhos', 'banho-quebra-feiticos', 'banho-vence-tudo', 'banho-amor-e-magnetismo');

-- As intenções que a loja já filtra. O Desata-Nós e o Vence Tudo ficam sem
-- nenhuma — desbloqueio e superação não são nenhuma das cinco, e marcá-los com
-- a mais parecida é piorar o filtro para quem o usa. Foi o que se fez ao Paz e
-- Harmonia na 0032.
INSERT IGNORE INTO product_tag_map (product_id, tag_id)
SELECT p.id, t.id
  FROM (

    SELECT 'banho-comigo-ninguem-pode' AS slug, 'protecao' AS tag
    UNION ALL SELECT 'banho-tira-peso', 'limpeza-energetica'
    UNION ALL SELECT 'banho-da-fortuna', 'prosperidade'
    UNION ALL SELECT 'banho-quebra-inveja', 'protecao'
    UNION ALL SELECT 'banho-descarrego', 'limpeza-energetica'
    UNION ALL SELECT 'banho-abre-caminhos', 'prosperidade'
    UNION ALL SELECT 'banho-quebra-feiticos', 'protecao'
    UNION ALL SELECT 'banho-amor-e-magnetismo', 'amor'

  ) AS v
  JOIN products p     ON p.slug = v.slug
  JOIN product_tags t ON t.slug = v.tag AND t.locale = p.locale;
