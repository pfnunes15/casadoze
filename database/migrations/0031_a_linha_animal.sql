-- ---------------------------------------------------------------------------
-- A Linha Animal — os nove primeiros produtos oficiais da casa.
--
-- Nove sprays, cada um com o seu animal e a sua intenção. Nomes, descrições e
-- preço são os que o cliente deu; o resumo de cada um é a segunda metade do
-- título que ele escreveu — «Língua de Víbora — A força da palavra» — e não
-- texto inventado aqui.
--
-- O stock fica a zero, de propósito. Ninguém disse quantos frascos há, e um
-- número inventado é uma loja que vende o que não tem. A zero aparecem como
-- esgotados até alguém escrever a contagem em Loja > Produtos — que é um campo
-- por produto e trinta segundos de trabalho.
--
-- As fotografias são recortes da folha de contacto que o cliente mandou, com
-- 480px de largura. Chegam para o cartão da montra e ficam moles na ficha, que
-- pede o dobro num ecrã de retina. O `image` aponta para um .jpg que não existe
-- em disco: o App\Services\Imagens tira a extensão e procura as variantes
-- WebP e AVIF ao lado.
-- ---------------------------------------------------------------------------

INSERT INTO product_categories (locale, parent_id, slug, name, description, sort_order, is_published)
SELECT 'pt', NULL, 'linha-animal', 'Linha Animal',
       'Nove sprays, nove animais, nove intenções. Cada um para um momento diferente.',
       4, 1
WHERE NOT EXISTS (
    SELECT 1 FROM (SELECT slug FROM product_categories) c WHERE c.slug = 'linha-animal'
);

INSERT INTO products
    (locale, slug, name, summary, description, price_cents, vat_rate, stock, weight_g, sort_order, is_published, image, image_alt)
SELECT * FROM (
    SELECT 'pt' AS locale, 'lingua-de-vibora' AS slug, 'Língua de Víbora' AS name,
           'A força da palavra' AS summary,
           '<p>Na simbologia do Covil, a língua da víbora representa a palavra medida: observar, escolher o momento e falar com firmeza. Este spray destina-se a trabalhos de expressão e afirmação pessoal, sobretudo quando é preciso ter uma conversa difícil, defender uma posição ou pôr em palavras aquilo que ficou por dizer.</p>' AS description,
           2000 AS price_cents, NULL AS vat_rate, 0 AS stock, 0 AS weight_g, 10 AS sort_order, 1 AS is_published,
           '/assets/img/lingua-de-vibora.jpg' AS image, 'Spray Língua de Víbora, da Linha Animal do Covil Ancestral' AS image_alt
    UNION ALL SELECT 'pt','olho-de-corvo','Olho de Corvo','Vigilância perante o que se repete',
           '<p>O corvo observa à distância e repara no que passa despercebido. O seu olho simboliza a capacidade de reconhecer padrões e perceber o que se passa à nossa volta. É uma escolha para trabalhos de vigilância espiritual quando há situações recorrentes, sinais contraditórios ou ambientes que pedem atenção antes de agir.</p>',
           2000, NULL, 0, 0, 11, 1, '/assets/img/olho-de-corvo.jpg', 'Spray Olho de Corvo, da Linha Animal do Covil Ancestral'
    UNION ALL SELECT 'pt','dente-de-lobo','Dente de Lobo','Instinto de guarda',
           '<p>O dente do lobo representa a força de guardar aquilo que é seu. O fundamento deste spray está na guarda do lar, dos vínculos e do espaço pessoal. É uma escolha para trabalhos dedicados à proteção da casa e de quem faz parte dela, com a firmeza de quem conhece e respeita o seu território.</p>',
           2000, NULL, 0, 0, 12, 1, '/assets/img/dente-de-lobo.jpg', 'Spray Dente de Lobo, da Linha Animal do Covil Ancestral'
    UNION ALL SELECT 'pt','gato-preto','Gato Preto','Resguardo e discrição',
           '<p>O gato preto move-se em silêncio e escolhe a quem se aproxima. Este spray trabalha o simbolismo da discrição e do resguardo pessoal. É indicado para quem quer preservar a intimidade, guardar um projeto enquanto ganha forma ou escolher com mais cuidado a quem revela os seus planos.</p>',
           2000, NULL, 0, 0, 13, 1, '/assets/img/gato-preto.jpg', 'Spray Gato Preto, da Linha Animal do Covil Ancestral'
    UNION ALL SELECT 'pt','galinha-preta','Galinha Preta','Limpeza depois do desgaste',
           '<p>A galinha que cisca simboliza o gesto de remexer o que ficou acumulado. Este spray é dedicado a trabalhos de limpeza e renovação do ambiente, como depois de discussões, visitas desgastantes ou períodos de grande agitação. A sua intenção é marcar o momento de cuidar do espaço e retomar a rotina com outro ânimo.</p>',
           2000, NULL, 0, 0, 14, 1, '/assets/img/galinha-preta.jpg', 'Spray Galinha Preta, da Linha Animal do Covil Ancestral'
    UNION ALL SELECT 'pt','7-cabecas-de-cobra','7 Cabeças de Cobra','Vigilância em várias direções',
           '<p>As sete cabeças olham em direções diferentes. No Covil, esta imagem representa a atenção distribuída por várias frentes. É uma escolha para trabalhos que envolvem vários assuntos ao mesmo tempo, quando é preciso acompanhar o que muda, estabelecer prioridades e manter firmeza nas decisões.</p>',
           2000, NULL, 0, 0, 15, 1, '/assets/img/7-cabecas-de-cobra.jpg', 'Spray 7 Cabeças de Cobra, da Linha Animal do Covil Ancestral'
    UNION ALL SELECT 'pt','asa-de-morcego','Asa de Morcego','Passagem pelo desconhecido',
           '<p>O morcego orienta-se mesmo quando a visão pouco lhe diz. A sua asa representa a capacidade de encontrar direção durante uma mudança, quando ainda faltam respostas. Este spray é dedicado a trabalhos de passagem, como fechar uma etapa, adaptar-se a um novo ambiente ou atravessar um recomeço.</p>',
           2000, NULL, 0, 0, 16, 1, '/assets/img/asa-de-morcego.jpg', 'Spray Asa de Morcego, da Linha Animal do Covil Ancestral'
    UNION ALL SELECT 'pt','ferrao-de-escorpiao','Ferrão de Escorpião','Defesa do limite',
           '<p>O ferrão simboliza uma defesa precisa perante uma invasão. Este spray é dedicado a trabalhos de contenção e firmeza perante interferências concretas, como intromissões ou conflitos repetidos. É a escolha para o momento em que é preciso assinalar um limite e sustentá-lo.</p>',
           2000, NULL, 0, 0, 17, 1, '/assets/img/ferrao-de-escorpiao.jpg', 'Spray Ferrão de Escorpião, da Linha Animal do Covil Ancestral'
    UNION ALL SELECT 'pt','olho-de-coruja','Olho de Coruja','Discernimento antes da escolha',
           '<p>A coruja representa o olhar paciente de quem espera até conseguir distinguir o essencial. Este spray é dedicado a trabalhos de discernimento e clareza interior. É uma escolha para momentos de dúvida, quando é preciso separar o medo da intuição e tomar uma decisão com mais serenidade.</p>',
           2000, NULL, 0, 0, 18, 1, '/assets/img/olho-de-coruja.jpg', 'Spray Olho de Coruja, da Linha Animal do Covil Ancestral'
) AS novos
WHERE NOT EXISTS (
    SELECT 1 FROM (SELECT slug FROM products) p WHERE p.slug = novos.slug
);

-- Os nove na sua prateleira. Pelos slugs e não pelos ids, que não são os mesmos
-- em todas as bases de dados.
INSERT IGNORE INTO product_category_map (product_id, category_id)
SELECT p.id, c.id
  FROM products p
  JOIN product_categories c ON c.slug = 'linha-animal'
 WHERE p.slug IN (
    'lingua-de-vibora','olho-de-corvo','dente-de-lobo',
    'gato-preto','galinha-preta','7-cabecas-de-cobra',
    'asa-de-morcego','ferrao-de-escorpiao','olho-de-coruja'
 );
