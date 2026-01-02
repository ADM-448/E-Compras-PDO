<?php require_once "public/shared/header.php"; ?>

<main class="container">
    <section class="search-container mg-t-4 mg-b-4">
        <form action="index.php" method="GET" class="flex-center gap-10">
            <input type="hidden" name="metodo" value="index">
            <input type="text" name="busca" placeholder="O que você procura hoje?" value="<?= $_GET['busca'] ?? ''; ?>"
                class="input-limpo" style="flex: 1;">
            <button type="submit" class="btn"><i class="fa-solid fa-magnifying-glass"></i> Buscar</button>
        </form>
    </section>

    <div class="product-grid">
        <?php if (isset($produtos) && count($produtos) > 0): ?>
        <?php foreach ($produtos as $p): ?>
        <article class="card">
            <img src="lib/img/<?= $p->getImagem(); ?>" alt="<?= $p->getDescricao(); ?>">
            <h3><?= $p->getDescricao(); ?></h3>
            <p class="price">R$ <?= number_format($p->getPreco(), 2, ',', '.'); ?></p>
            <div class="flex-center gap-10">
                <a href="index.php?metodo=detalhes&id=<?= $p->getId(); ?>" class="btn btn-secondary">Detalhes</a>
                <a href="index.php?metodo=inserirCarrinho&id=<?= $p->getId(); ?>" class="btn">Comprar</a>
            </div>
        </article>
        <?php endforeach; ?>
        <?php else: ?>
        <p class="pd-20">Nenhum produto encontrado.</p>
        <?php endif; ?>
    </div>
</main>

<?php require_once "public/shared/footer.php"; ?>