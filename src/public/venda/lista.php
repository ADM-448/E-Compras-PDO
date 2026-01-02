<?php require_once "public/shared/header.php"; ?>

<section class="container mg-t-6">
    <h2 class="fonte40 poppins-black">Meus Pedidos</h2>

    <table class="cart-table">
        <thead>
            <tr>
                <th>Pedido</th>
                <th>Data</th>
                <th>Cliente</th>
                <th>Pagamento</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php if (isset($pedidos) && count($pedidos) > 0): ?>
            <?php foreach ($pedidos as $v): ?>
            <tr>
                <td>#<?= $v->getId(); ?></td>
                <td><?= $v->getData(); ?></td>
                <td><?= $v->getCliente(); ?></td>
                <td><?= $v->getPagamento(); ?></td>
                <td class="poppins-black">R$ <?= number_format($v->getTotal(), 2, ',', '.'); ?></td>
            </tr>
            <?php endforeach; ?>
            <?php else: ?>
            <tr>
                <td colspan="5" class="pd-20 txt-c">Você ainda não realizou compras.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</section>

<?php require_once "public/shared/footer.php"; ?>