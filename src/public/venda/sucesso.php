<?php require_once "public/shared/header.php"; ?>

<section class="container flex-center" style="min-height: 70vh;">
    <div class="card" style="max-width: 500px; padding: 40px; text-align: center;">

        <div style="margin-bottom: 20px;">
            <i class="fa-regular fa-circle-check" style="font-size: 5rem; color: var(--accent);"></i>
        </div>

        <h2 class="fonte40" style="margin: 10px 0;">Sucesso!</h2>

        <p style="font-size: 1.2rem; color: var(--text-light); margin-bottom: 30px;">
            Sua compra foi realizada com sucesso.
            <br>
            <strong>Pedido Nº: #<?= $vendaId ?? '0'; ?></strong>
        </p>

        <div class="flex-center gap-10">
            <a href="index.php?metodo=meusPedidos" class="btn btn-secondary">Ver Meus Pedidos</a>
            <a href="index.php" class="btn">Voltar à Loja</a>
        </div>
    </div>
</section>

<?php require_once "public/shared/footer.php"; ?>