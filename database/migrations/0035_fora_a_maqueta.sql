-- ---------------------------------------------------------------------------
-- Fora os oito produtos e as categorias que vieram da maqueta.
--
-- O designer semeou oito peças inventadas a 1 de Outubro — Vela de Intenção,
-- Óleo Lua Negra, Ametista Bruta, Amuleto Crescente, Kit Lua Cheia, Molho de
-- Sálvia, Tarot da Casa e Grimório em Branco — para a montra ter o que
-- mostrar enquanto se desenhava. Ficaram publicadas, com stock e com preço:
-- numa loja que abre, isso vende-se a sério.
--
-- Nenhuma delas está em encomenda nenhuma, nem é peça relacionada de outra,
-- nem tem variantes ou reservas de stock — confirmado antes de escrever isto.
-- O que apontava para elas eram as ligações das três categorias, as etiquetas
-- de intenção, os atributos e as ligações dos vídeos da Sala, e é isso que
-- desaparece com elas, por essa ordem.
--
-- `velas-e-oleos` fica. É da maqueta como as outras duas, mas é onde está o
-- Feitiço Cigano, que é da Casa. Apagá-la deixava-o sem prateleira — decide-se
-- onde ele vive e só depois se mexe nela.
-- ---------------------------------------------------------------------------

-- A maqueta pelos slugs e não pelos ids: estes são os ids desta base de dados,
-- e as outras não têm de os ter iguais.
CREATE TEMPORARY TABLE maquete (id INT UNSIGNED PRIMARY KEY);
INSERT INTO maquete (id)
SELECT id FROM products WHERE slug IN (
    'vela-de-intencao','oleo-lua-negra','ametista-bruta','amuleto-crescente',
    'kit-lua-cheia','molho-de-salvia','tarot-da-casa','grimorio-em-branco'
);

DELETE FROM video_products          WHERE product_id IN (SELECT id FROM maquete);
DELETE FROM product_attribute_values WHERE product_id IN (SELECT id FROM maquete);
DELETE FROM product_tag_map          WHERE product_id IN (SELECT id FROM maquete);
DELETE FROM product_category_map     WHERE product_id IN (SELECT id FROM maquete);
DELETE FROM products                 WHERE id         IN (SELECT id FROM maquete);

DROP TEMPORARY TABLE maquete;

-- As duas que ficaram vazias. A condição é «vazia» e não o nome, para esta
-- migração não apagar uma categoria onde alguém tenha entretanto posto peças.
DELETE c FROM product_categories c
 WHERE c.slug IN ('cristais-e-amuletos','ervas-e-grimorios')
   AND NOT EXISTS (SELECT 1 FROM product_category_map m WHERE m.category_id = c.id);
