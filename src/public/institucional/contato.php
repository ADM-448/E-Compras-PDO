<?php require_once "public/shared/header.php"; ?>

<section class="container mg-t-4">
    <div class="card" style="max-width: 600px; margin: 0 auto; padding: 30px;">
        <h2 class="fonte40" style="text-align: center;">Fale Conosco</h2>

        <form action="index.php?metodo=faleConosco" method="POST">

            <div style="margin-bottom: 15px;">
                <label>Seu Nome:</label>
                <input type="text" name="nome_contato" class="input-limpo" style="width: 100%;" required>
            </div>

            <div style="margin-bottom: 15px;">
                <label>Assunto:</label>
                <select name="tipo_assunto" class="input-limpo" style="width: 100%;">
                    <option value="Elogio">Elogio</option>
                    <option value="Duvida">Dúvida</option>
                    <option value="Reclamacao">Reclamação</option>
                </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label>Mensagem:</label>
                <textarea name="mensagem_texto" class="input-limpo" style="width: 100%; height: 100px;"
                    required></textarea>
            </div>

            <button type="submit" class="btn" style="width: 100%;">Enviar Mensagem</button>

        </form>
    </div>
</section>

<?php require_once "public/shared/footer.php"; ?>