-- ---------------------------------------------------------------------------
-- O preço dos sprays místicos: 20 € cada um, e as dez à venda.
--
-- A 0032 deixou-as a zero e por publicar porque ninguém tinha dito quanto
-- custavam. Disse-se, e é isto.
--
-- O stock continua a zero de propósito, como na Linha Animal: ninguém disse
-- quantos frascos há. A zero aparecem como esgotadas, que é melhor do que
-- vender o que não existe. A contagem escreve-se em Loja > Produtos.
-- ---------------------------------------------------------------------------

UPDATE products p
  JOIN product_category_map m ON m.product_id = p.id
  JOIN product_categories c   ON c.id = m.category_id AND c.slug = 'sprays-misticos'
   SET p.price_cents = 2000,
       p.is_published = 1;
