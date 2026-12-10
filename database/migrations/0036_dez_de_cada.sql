-- ---------------------------------------------------------------------------
-- Dez de cada peça em stock.
--
-- As trinta estavam a zero — publicadas e com preço, mas com o selo de
-- esgotado e sem botão de comprar, porque ninguém tinha contado os frascos.
-- Contaram-se: dez de cada.
--
-- Escreve as trinta e não só as que estavam a zero. Os sprays tinham doze na
-- base de dados de desenvolvimento, um número que eu lá pus como marcador para
-- se poderem ver as fichas, e que não devia sobreviver a esta contagem.
--
-- A partir daqui o stock é da loja: cada encomenda paga desconta-o, e quem o
-- quiser mudar fá-lo em Loja > Produtos. Esta migração é a contagem inicial,
-- não uma reposição para correr outra vez.
-- ---------------------------------------------------------------------------

UPDATE products SET stock = 10;
