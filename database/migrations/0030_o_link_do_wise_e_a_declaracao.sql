-- ---------------------------------------------------------------------------
-- O link de pagamento, e o dia em que o cliente disse que pagou.
--
-- **O link.** O Wise deixa pedir dinheiro por um link — e a pessoa pode pagar
-- com cartão — mas o link cria-se à mão, na app, um por pedido: não há API
-- que o site possa chamar. Por isso a coluna: a casa cria o pedido no Wise,
-- cola aqui o link, e o site trata do resto (manda-o por email a quem comprou).
-- Vazia na maior parte das encomendas, e então vale o IBAN.
--
-- **A declaração.** Quem transfere não tem como o site saber. `declared_at` é
-- o momento em que a pessoa veio dizer «já paguei» — e é só isso: um aviso
-- para a casa ir ver o extracto. **Não torna a encomenda paga**, de propósito:
-- quem a marca como paga é quem vê o dinheiro na conta. Sem essa distinção,
-- qualquer pessoa com o endereço da encomenda mandava despachar mercadoria
-- sem ter pago nada.
-- ---------------------------------------------------------------------------
ALTER TABLE orders
    ADD COLUMN pay_link    VARCHAR(500) NOT NULL DEFAULT '' AFTER gateway,
    ADD COLUMN declared_at DATETIME     NULL     DEFAULT NULL AFTER pay_link;

-- As que esperam por alguém olhar para o extracto, primeiro as que já
-- avisaram. É a lista que o backoffice abre todas as manhãs.
CREATE INDEX idx_orders_declared ON orders (declared_at);
