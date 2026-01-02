<?php require_once "public/shared/header.php"; ?>

<section class="container">
    <div class="box-6 bg-branco pd-20 radius mg-t-6 shadow">
        <h2 class="poppins-black fonte24 mg-b-2">Cadastrar Novo Produto</h2>

        <form action="index.php?arquivo=Controlador&metodo=cadastrarProduto" method="POST"
            enctype="multipart/form-data">
            <div class="mg-b-2">
                <label class="block mg-b-1">Descrição do Produto</label>
                <input type="text" name="descricao" required class="btn-100 pd-10 border-1">
            </div>

            <div class="mg-b-2">
                <label class="block mg-b-1">Preço (R$)</label>
                <input type="number" step="0.01" name="preco" required class="btn-100 pd-10 border-1">
            </div>

            <div class="mg-b-2">
                <label class="block mg-b-1">Imagem do Produto</label>
                <input type="file" name="imagem" accept="image/*" class="btn-100 pd-10">
            </div>

            <div class="flex gap-10">
                <button type="submit" class="btn bg-p1-verde">Salvar Produto</button>
                <a href="index.php" class="btn bg-p2-azul">Cancelar</a>
            </div>
        </form>
    </div>
</section>

<?php require_once "public/shared/footer.php"; ?>