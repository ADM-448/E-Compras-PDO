<?php require_once "public/shared/header.php"; ?>

<main class="container product-detail-page">
    <div class="detail-grid">
        <div class="detail-img">
            <img src="lib/img/<?= $produto->getImagem(); ?>" alt="<?= $produto->getDescricao(); ?>">
        </div>
        <div class="detail-info">
            <h1><?= $produto->getDescricao(); ?></h1>
            <p class="detail-price">R$ <?= number_format($produto->getPreco(), 2, ',', '.'); ?></p>
            <p class="description">Especificações técnicas do produto vindo do banco de dados na porta 3307.</p>
            <a href="index.php?metodo=inserirCarrinho&id=<?= $produto->getId(); ?>" class="btn btn-large">Adicionar ao
                Carrinho</a>
        </div>
    </div>
</main>

<?php require_once "public/shared/footer.php"; ?>