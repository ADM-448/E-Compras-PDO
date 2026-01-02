<?php require_once "public/shared/header.php"; ?>

<section class="container">
    <h2 class="fonte40">Seu Carrinho</h2>

    <form action="index.php?metodo=finalizarCarrinho" method="POST">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Preço</th>
                    <th>Quantidade</th>
                    <th>Sub-total</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                <?php if (isset($_SESSION['carrinho']) && count($_SESSION['carrinho']) > 0):
                    $totalGeral = 0;
                    // LOOP DOS ITENS
                    foreach ($_SESSION['carrinho'] as $key => $item):
                        $sub = $item['preco'] * $item['qtde'];
                        $totalGeral += $sub;
                ?>
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <img src="lib/img/<?= $item['imagem']; ?>" class="cart-img">
                            <span><?= $item['descricao']; ?></span>
                        </div>
                    </td>
                    <td>R$ <?= number_format($item['preco'], 2, ',', '.'); ?></td>
                    <td>
                        <input type="number" class="input-qtde" data-id="<?= $item['id']; ?>"
                            value="<?= $item['qtde']; ?>" min="1">
                    </td>
                    <td id="subtotal-<?= $item['id']; ?>">
                        R$ <?= number_format($sub, 2, ',', '.'); ?>
                    </td>
                    <td>
                        <a href="index.php?arquivo=Controlador&metodo=removerItem&id=<?= $item['id']; ?>"
                            class="btn btn-danger">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; // FIM DO LOOP DOS ITENS 
                    ?>

                <tr style="background: #f9f9f9; font-weight: bold;">
                    <td colspan="3" style="text-align: right;">Total do Pedido:</td>
                    <td colspan="2" id="total-geral">
                        R$ <?= number_format($totalGeral, 2, ',', '.'); ?>
                    </td>
                </tr>

                <tr>
                    <td colspan="5">
                        <div style="margin-top: 20px;">
                            <label><strong>1. Selecione o Cliente:</strong></label>
                            <select name="cliente" required class="input-limpo">
                                <option value="">Escolha um cliente...</option>
                                <?php if (isset($listaClientes)): ?>
                                <?php foreach ($listaClientes as $c): ?>
                                <option value="<?= $c->getId(); ?>"><?= $c->getNome(); ?></option>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </select>

                            <label><strong>2. Forma de Pagamento:</strong></label>
                            <select name="formapagamento" required style="width: 100%; padding: 10px; margin: 10px 0;">
                                <option value="Boleto">Boleto Bancário</option>
                                <option value="PayPal">PayPal</option>
                                <option value="CartaoCredito">Cartão de Crédito</option>
                            </select>
                        </div>
                    </td>
                </tr>

                <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center; padding: 50px;">
                        <div style="opacity: 0.5; margin-bottom: 20px;">
                            <i class="fa-solid fa-cart-arrow-down" style="font-size: 4rem;"></i>
                        </div>
                        <h3 style="color: var(--text-light);">Seu carrinho está vazio</h3>
                        <p style="margin-bottom: 20px;">Que tal dar uma olhada nas nossas ofertas?</p>
                        <a href="index.php" class="btn">Ir às Compras</a>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <a href="index.php" class="btn" style="background: var(--secondary);">Continuar Comprando</a>
            <?php if (isset($_SESSION['carrinho']) && count($_SESSION['carrinho']) > 0): ?>
            <button type="submit" class="btn">Finalizar Pedido</button>
            <?php endif; ?>
        </div>
    </form>
</section>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(function() {
    $('.input-qtde').on('change', function() {
        const input = $(this);
        const idProduto = input.data('id');
        const novaQtde = input.val();

        if (novaQtde > 0) {
            $.ajax({
                url: 'index.php?metodo=atualizarCarrinho',
                type: 'POST',
                dataType: 'json',
                data: {
                    id: idProduto,
                    quantidade: novaQtde
                },
                success: function(res) {
                    if (res.sucesso) {
                        // Atualiza na tela sem recarregar
                        $(`#subtotal-${idProduto}`).text(res.subtotal);
                        $('#total-geral').text(res.totalGeral);
                        $('.badge').text(res.badge);

                        // Efeito visual
                        $(`#subtotal-${idProduto}`).fadeOut(100).fadeIn(100);
                    }
                }
            });
        }
    });
});
</script>

<?php require_once "public/shared/footer.php"; ?>