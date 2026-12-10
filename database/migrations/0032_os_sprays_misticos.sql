-- ---------------------------------------------------------------------------
-- A colecção de sprays místicos do Covil da Bruxa Débora.
--
-- Dez preparações de 100 ml, uma categoria própria, e os textos que a Débora
-- escreveu — a abertura, as intenções e a frase de poder de cada uma. A
-- quantidade e a utilização vão nos atributos da peça e não no meio da prosa,
-- que é onde a ficha já os sabe desenhar, numa tabela ao fundo.
--
-- O preço fica a zero e as dez por publicar, de propósito: ninguém disse
-- quanto custam. Uma peça publicada a 0,00 € numa loja com carrinho a
-- funcionar é uma loja que as dá. Escrito o preço, publicam-se as dez.
--
-- A fotografia da abertura da homepage também muda aqui: o ficheiro é o
-- mesmo endereço de sempre e só as variantes foram regeradas, por isso o que
-- esta migração tem de fazer é corrigir o texto alternativo, que descrevia a
-- fotografia antiga.
-- ---------------------------------------------------------------------------

UPDATE page_sections s
  JOIN pages p ON p.id = s.page_id
   SET s.image_alt = 'Duas figuras de capa negra com o tridente dourado, entre um vale de lava e um céu de nuvens'
 WHERE p.slug = 'home' AND s.type = 'abertura';

-- A nota que fecha cada ficha de produto. Vale para a loja toda e não só para
-- os sprays: tudo o que a Casa vende é de uso ritual.
INSERT INTO settings (`key`, locale, value) VALUES
    ('shop.aviso_produto', 'pt',
     'Produto destinado a práticas espirituais, religiosas e ritualísticas. As propriedades apresentadas correspondem aos significados tradicionais e às intenções espirituais atribuídas a cada produto. A utilização destes produtos está associada às crenças e práticas individuais, sem garantia de resultados específicos. A utilização ambiental deverá respeitar as instruções e precauções indicadas na embalagem.')
ON DUPLICATE KEY UPDATE value = IF(value = '', VALUES(value), value);

INSERT INTO product_categories (locale, parent_id, slug, name, description, sort_order, is_published)
SELECT 'pt', NULL, 'sprays-misticos', 'Sprays Místicos',
       'Sabedoria ancestral, tradição espiritual e a força da intenção. Dez preparações de ambiente, cada uma para uma intenção: da limpeza à proteção, da prosperidade ao amor e à abertura de caminhos.',
       5, 1
WHERE NOT EXISTS (
    SELECT 1 FROM (SELECT slug FROM product_categories) c WHERE c.slug = 'sprays-misticos'
);

-- A quantidade e a utilização, que são iguais nas dez e aparecem na tabela ao
-- fundo da ficha.
INSERT INTO product_attributes (locale, name, kind, sort_order)
SELECT 'pt', 'Quantidade', 'texto', 3
WHERE NOT EXISTS (SELECT 1 FROM (SELECT name FROM product_attributes) a WHERE a.name = 'Quantidade');

INSERT INTO product_attributes (locale, name, kind, sort_order)
SELECT 'pt', 'Utilização', 'texto', 4
WHERE NOT EXISTS (SELECT 1 FROM (SELECT name FROM product_attributes) a WHERE a.name = 'Utilização');

INSERT INTO products
    (locale, slug, name, summary, description, price_cents, vat_rate, stock, weight_g, sort_order, is_published, image, image_alt)
SELECT * FROM (
    SELECT 'pt' AS locale,
           'descarrego' AS slug,
           'Descarrego' AS name,
           'Purificação profunda' AS summary,
           '<p>Há dias que terminam, mas cuja energia permanece dentro da nossa casa. Discussões, visitas, ambientes carregados e o desgaste do quotidiano podem deixar uma sensação de peso e desconforto difícil de explicar.</p><p>O Spray Místico Descarrego é dedicado aos rituais de limpeza espiritual profunda, inspirado nos antigos fundamentos da purificação e da renovação energética.</p><p>Especialmente indicado para quem sente necessidade de libertar o seu espaço de energias acumuladas, encerrar ciclos e recuperar a leveza espiritual do ambiente.</p><h3>Intenções espirituais</h3><ul><li>Limpeza de energias densas e estagnadas.</li><li>Purificação espiritual de ambientes.</li><li>Libertação de cargas energéticas acumuladas.</li><li>Renovação após períodos difíceis.</li><li>Preparação espiritual para novos ciclos.</li></ul><blockquote><p>«Que saia tudo aquilo que me pesa e permaneça apenas aquilo que me fortalece.»</p></blockquote>' AS description,
           0 AS price_cents,
           NULL AS vat_rate,
           0 AS stock,
           0 AS weight_g,
           20 AS sort_order,
           0 AS is_published,
           '/assets/img/descarrego.jpg' AS image,
           'Spray Místico Descarrego, 100 ml, do Covil da Bruxa Débora' AS image_alt
    UNION ALL SELECT 'pt',
           'corta-inveja',
           'Corta-Inveja',
           'Contra o mau-olhado',
           '<p>Nem todos os olhares que acompanham o teu crescimento desejam a tua felicidade.</p><p>O Spray Místico Corta-Inveja nasce da tradição ancestral de defesa espiritual contra a inveja, o quebranto, o mau-olhado e a maledicência.</p><p>Foi pensado para quem deseja resguardar as suas conquistas, proteger os seus projetos e preservar a energia daquilo que construiu com dedicação e esforço.</p><p>Especialmente indicado para habitações, espaços comerciais e ambientes frequentados por muitas pessoas.</p><h3>Intenções espirituais</h3><ul><li>Proteção contra a inveja e o mau-olhado.</li><li>Corte de influências associadas à maledicência.</li><li>Resguardo de projetos e conquistas.</li><li>Defesa espiritual da vida pessoal e profissional.</li><li>Preservação da prosperidade.</li></ul><blockquote><p>«Olhos que me invejam não governam o meu destino. Aquilo que é meu permanece comigo.»</p></blockquote>',
           0,
           NULL,
           0,
           0,
           21,
           0,
           '/assets/img/corta-inveja.jpg',
           'Spray Místico Corta-Inveja, 100 ml, do Covil da Bruxa Débora'
    UNION ALL SELECT 'pt',
           'corta-bruxaria',
           'Corta-Bruxaria',
           'Quebra de demandas',
           '<p>Há momentos em que é necessário cortar, desfazer e encerrar.</p><p>O Spray Místico Corta-Bruxaria é inspirado nos antigos fundamentos da magia de defesa, do desmanche espiritual e da quebra de demandas.</p><p>Uma preparação de intenção espiritual intensa, destinada a acompanhar rituais de libertação, corte de ligações indesejadas e fortalecimento da proteção espiritual.</p><p>Indicado para quem procura encerrar ciclos negativos, estabelecer limites espirituais e recuperar o domínio sobre o seu próprio caminho.</p><h3>Intenções espirituais</h3><ul><li>Quebra de feitiços e demandas espirituais.</li><li>Desmanche de trabalhos de natureza negativa.</li><li>Corte de ligações energéticas indesejadas.</li><li>Libertação de influências espirituais negativas.</li><li>Fortalecimento da defesa espiritual.</li></ul><blockquote><p>«Desato os nós, desfaço os laços e corto tudo aquilo que não tem permissão para permanecer na minha vida.»</p></blockquote>',
           0,
           NULL,
           0,
           0,
           22,
           0,
           '/assets/img/corta-bruxaria.jpg',
           'Spray Místico Corta-Bruxaria, 100 ml, do Covil da Bruxa Débora'
    UNION ALL SELECT 'pt',
           'afasta-espiritos',
           'Afasta Espíritos',
           'Encaminhamento espiritual',
           '<p>A tua casa é o teu espaço sagrado, o lugar onde deves encontrar descanso, tranquilidade e recolhimento.</p><p>O Spray Místico Afasta Espíritos é inspirado nos fundamentos espirituais do encaminhamento, da purificação e do respeito entre o mundo material e o mundo espiritual.</p><p>Destina-se a acompanhar momentos de oração, encerramento de práticas espirituais e limpeza de espaços dedicados à espiritualidade.</p><p>Uma escolha para quem deseja estabelecer limites espirituais e preservar a serenidade dos seus ambientes.</p><h3>Intenções espirituais</h3><ul><li>Afastamento de influências espirituais indesejadas.</li><li>Encaminhamento espiritual através da oração.</li><li>Purificação de espaços de trabalho espiritual.</li><li>Encerramento de práticas mediúnicas.</li><li>Preservação da tranquilidade espiritual.</li></ul><blockquote><p>«Que cada espírito siga o seu caminho, encontre a sua luz e respeite o espaço que me pertence.»</p></blockquote>',
           0,
           NULL,
           0,
           0,
           23,
           0,
           '/assets/img/afasta-espiritos.jpg',
           'Spray Místico Afasta Espíritos, 100 ml, do Covil da Bruxa Débora'
    UNION ALL SELECT 'pt',
           'protecao-do-lar',
           'Proteção do Lar',
           'Guarda da família',
           '<p>À tua porta, és tu quem decide o que entra e o que permanece.</p><p>O Spray Místico Proteção do Lar é dedicado à guarda espiritual da casa, da família e de todos aqueles que nela habitam.</p><p>Inspirado nas antigas práticas de proteção das entradas, dos limites da habitação e dos espaços familiares, representa a intenção de estabelecer uma barreira espiritual de defesa e preservar a energia do lar.</p><p>Ideal para integrar nos cuidados espirituais regulares da casa, especialmente após uma limpeza energética, uma mudança de residência ou o início de uma nova etapa familiar.</p><h3>Intenções espirituais</h3><ul><li>Proteção espiritual da habitação.</li><li>Resguardo dos membros da família.</li><li>Defesa espiritual das entradas do lar.</li><li>Preservação da união familiar.</li><li>Fortalecimento da guarda espiritual da casa.</li></ul><blockquote><p>«Esta casa tem guarda, tem força e tem fundamento. Aqui só permanece quem vem por bem.»</p></blockquote>',
           0,
           NULL,
           0,
           0,
           24,
           0,
           '/assets/img/protecao-do-lar.jpg',
           'Spray Místico Proteção do Lar, 100 ml, do Covil da Bruxa Débora'
    UNION ALL SELECT 'pt',
           'abre-caminhos',
           'Abre-Caminhos',
           'Novas oportunidades',
           '<p>Quando as portas parecem fechadas, os projetos permanecem parados e os obstáculos se tornam constantes, chega o momento de renovar a intenção e procurar novas direções.</p><p>O Spray Místico Abre-Caminhos é inspirado nos fundamentos espirituais da abertura de estradas, do movimento e da transformação.</p><p>Destinado a quem atravessa períodos de estagnação, procura novas oportunidades profissionais, deseja iniciar um negócio ou necessita de coragem para dar um novo rumo à sua vida.</p><p>Um aliado simbólico para quem está preparado para avançar e conquistar novos horizontes.</p><h3>Intenções espirituais</h3><ul><li>Abertura de caminhos pessoais e profissionais.</li><li>Desbloqueio de situações estagnadas.</li><li>Superação de obstáculos.</li><li>Atração de novas oportunidades.</li><li>Movimento e concretização de projetos.</li><li>Início de novos ciclos.</li></ul><blockquote><p>«Onde havia obstáculos, que se abram estradas. Onde havia portas fechadas, que surjam novas oportunidades.»</p></blockquote>',
           0,
           NULL,
           0,
           0,
           25,
           0,
           '/assets/img/abre-caminhos.jpg',
           'Spray Místico Abre-Caminhos, 100 ml, do Covil da Bruxa Débora'
    UNION ALL SELECT 'pt',
           'chama-dinheiro',
           'Chama-Dinheiro',
           'Fortuna e abundância',
           '<p>Que o dinheiro encontre o caminho da tua casa e que a prosperidade saiba permanecer nela.</p><p>O Spray Místico Chama-Dinheiro é inspirado nos antigos fundamentos da magia da prosperidade, nos rituais de atração da fortuna e na simbologia ancestral da multiplicação e da abundância.</p><p>Foi pensado para quem deseja trabalhar espiritualmente a sua relação com o dinheiro, fortalecer a intenção de prosperar e cultivar uma energia de crescimento, merecimento e estabilidade material.</p><p>Ideal para acompanhar rituais de prosperidade e momentos de definição de novos objetivos financeiros.</p><h3>Intenções espirituais</h3><ul><li>Atração da prosperidade financeira.</li><li>Abertura de caminhos materiais.</li><li>Multiplicação simbólica da abundância.</li><li>Estabilidade e conservação dos recursos.</li><li>Valorização do trabalho e das conquistas.</li><li>Fortalecimento da intenção de prosperar.</li></ul><blockquote><p>«Que o dinheiro venha, que o dinheiro fique, que a prosperidade se multiplique e que nunca falte o fruto do meu trabalho.»</p></blockquote>',
           0,
           NULL,
           0,
           0,
           26,
           0,
           '/assets/img/chama-dinheiro.jpg',
           'Spray Místico Chama-Dinheiro, 100 ml, do Covil da Bruxa Débora'
    UNION ALL SELECT 'pt',
           'chama-clientes',
           'Chama-Clientes',
           'Prosperidade no comércio',
           '<p>Todo o negócio precisa de movimento, visibilidade e pessoas que reconheçam o valor daquilo que oferecemos.</p><p>O Spray Místico Chama-Clientes foi especialmente pensado para comerciantes, empresários, vendedores, terapeutas e profissionais independentes que desejam integrar a espiritualidade na preparação do seu espaço de trabalho.</p><p>Inspirado nas antigas práticas de atração comercial e prosperidade nos negócios, acompanha os rituais de abertura de estabelecimentos, atendimentos, lançamentos de produtos, feiras e diretos de vendas.</p><p>Para quem trabalha com dedicação e deseja ver o seu negócio crescer e florescer.</p><h3>Intenções espirituais</h3><ul><li>Atração de novos clientes.</li><li>Movimento comercial.</li><li>Prosperidade nas vendas.</li><li>Fidelização de clientes.</li><li>Valorização dos produtos e serviços.</li><li>Crescimento e expansão profissional.</li></ul><blockquote><p>«Que chegue quem procura, que compre quem deseja e que volte quem reconhece o valor do meu trabalho.»</p></blockquote>',
           0,
           NULL,
           0,
           0,
           27,
           0,
           '/assets/img/chama-clientes.jpg',
           'Spray Místico Chama-Clientes, 100 ml, do Covil da Bruxa Débora'
    UNION ALL SELECT 'pt',
           'amor-e-desejo',
           'Amor e Desejo',
           'Magnetismo e paixão',
           '<p>A sedução começa muito antes de um encontro. Começa na forma como te olhas, te valorizas e reconheces o teu próprio poder.</p><p>O Spray Místico Amor e Desejo é inspirado nos mistérios da magia amorosa, da sensualidade, do encantamento e do magnetismo pessoal.</p><p>Uma preparação destinada a criar uma atmosfera envolvente e a acompanhar rituais dedicados ao despertar do poder de atração, à valorização pessoal e à renovação da cumplicidade amorosa.</p><p>Ideal para quem deseja abrir o coração a novas experiências, despertar a sua sensualidade ou reacender a chama de uma relação, respeitando sempre a reciprocidade e a vontade de ambos.</p><h3>Intenções espirituais</h3><ul><li>Fortalecimento do amor-próprio.</li><li>Despertar da sensualidade.</li><li>Atração de novas oportunidades amorosas.</li><li>Renovação da paixão.</li><li>Fortalecimento do magnetismo pessoal.</li><li>Valorização e confiança pessoal.</li></ul><blockquote><p>«Que eu reconheça o meu encanto, desperte o meu poder e atraia o amor que verdadeiramente me merece.»</p></blockquote>',
           0,
           NULL,
           0,
           0,
           28,
           0,
           '/assets/img/amor-e-desejo.jpg',
           'Spray Místico Amor e Desejo, 100 ml, do Covil da Bruxa Débora'
    UNION ALL SELECT 'pt',
           'paz-e-harmonia',
           'Paz e Harmonia',
           'União e serenidade',
           '<p>Há casas onde se dizem muitas palavras, mas onde há muito tempo falta serenidade. Existem momentos em que até o silêncio parece pesado.</p><p>O Spray Místico Paz e Harmonia é inspirado nos fundamentos espirituais da harmonização, da união e do equilíbrio entre aqueles que partilham o mesmo espaço.</p><p>Foi pensado para acompanhar momentos de reconciliação, entendimento e renovação dos laços familiares, contribuindo simbolicamente para a criação de um ambiente de acolhimento, respeito e tranquilidade.</p><p>Especialmente indicado para rituais de harmonia familiar após períodos de tensão, discussões, desentendimentos ou mudanças importantes na vida familiar.</p><h3>Intenções espirituais</h3><ul><li>Harmonização dos ambientes.</li><li>União e entendimento familiar.</li><li>Serenidade após períodos de conflito.</li><li>Fortalecimento dos laços afetivos.</li><li>Renovação do equilíbrio espiritual.</li><li>Cultivo da paz e da tranquilidade no lar.</li></ul><blockquote><p>«Que as palavras sejam doces, os corações encontrem entendimento e a paz volte a habitar esta casa.»</p></blockquote>',
           0,
           NULL,
           0,
           0,
           29,
           0,
           '/assets/img/paz-e-harmonia.jpg',
           'Spray Místico Paz e Harmonia, 100 ml, do Covil da Bruxa Débora'
) AS novos
WHERE NOT EXISTS (
    SELECT 1 FROM (SELECT slug FROM products) p WHERE p.slug = novos.slug
);

-- Na prateleira dos sprays. Pelos slugs e não pelos ids, que não são os mesmos
-- em todas as bases de dados.
INSERT IGNORE INTO product_category_map (product_id, category_id)
SELECT p.id, c.id
  FROM products p
  JOIN product_categories c ON c.slug = 'sprays-misticos'
 WHERE p.slug IN ('descarrego', 'corta-inveja', 'corta-bruxaria', 'afasta-espiritos', 'protecao-do-lar', 'abre-caminhos', 'chama-dinheiro', 'chama-clientes', 'amor-e-desejo', 'paz-e-harmonia');

INSERT IGNORE INTO product_attribute_values (product_id, attribute_id, value, sort_order)
SELECT p.id, a.id, '100 ml', 3
  FROM products p JOIN product_attributes a ON a.name = 'Quantidade'
 WHERE p.slug IN ('descarrego', 'corta-inveja', 'corta-bruxaria', 'afasta-espiritos', 'protecao-do-lar', 'abre-caminhos', 'chama-dinheiro', 'chama-clientes', 'amor-e-desejo', 'paz-e-harmonia');

INSERT IGNORE INTO product_attribute_values (product_id, attribute_id, value, sort_order)
SELECT p.id, a.id, 'Ambiental', 4
  FROM products p JOIN product_attributes a ON a.name = 'Utilização'
 WHERE p.slug IN ('descarrego', 'corta-inveja', 'corta-bruxaria', 'afasta-espiritos', 'protecao-do-lar', 'abre-caminhos', 'chama-dinheiro', 'chama-clientes', 'amor-e-desejo', 'paz-e-harmonia');


-- As intenções saem da apresentação que a Débora escreveu — «da limpeza
-- espiritual à proteção, passando pela prosperidade, pelo amor e pela abertura
-- de caminhos» —, e são as mesmas cinco que a loja já filtra. O Paz e Harmonia
-- fica sem nenhuma: nenhuma das cinco é a dele, e inventar-lhe uma só para a
-- linha ficar toda marcada é piorar o filtro para quem o usa.
INSERT IGNORE INTO product_tag_map (product_id, tag_id)
SELECT p.id, t.id
  FROM (

    SELECT 'descarrego' AS slug, 'limpeza-energetica' AS tag
    UNION ALL SELECT 'corta-inveja' AS slug, 'protecao' AS tag
    UNION ALL SELECT 'corta-bruxaria' AS slug, 'protecao' AS tag
    UNION ALL SELECT 'afasta-espiritos' AS slug, 'protecao' AS tag
    UNION ALL SELECT 'protecao-do-lar' AS slug, 'protecao' AS tag
    UNION ALL SELECT 'abre-caminhos' AS slug, 'prosperidade' AS tag
    UNION ALL SELECT 'chama-dinheiro' AS slug, 'prosperidade' AS tag
    UNION ALL SELECT 'chama-clientes' AS slug, 'prosperidade' AS tag
    UNION ALL SELECT 'amor-e-desejo' AS slug, 'amor' AS tag

  ) AS v
  JOIN products p    ON p.slug = v.slug
  JOIN product_tags t ON t.slug = v.tag;
