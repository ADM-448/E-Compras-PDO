<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>E-Compras PDO</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="lib/style.css">
</head>

<body>
    <header class="header-main bg-p2-azul pd-10">
        <div class="container flex-between">
            <a href="index.php" class="logo poppins-black fnc-branco fonte24">E-Compras</a>

            <nav class="flex-center">
                <a href="index.php?metodo=meusPedidos" class="nav-link mg-r-2 fnc-branco">
                    <i class="fa-solid fa-list-check"></i> Meus Pedidos
                </a>
                <a href="index.php?metodo=faleConosco" class="nav-link">Contato</a>

                <a href="index.php?metodo=inserirCarrinho" class="cart-icon fnc-branco">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span class="badge bg-p1-verde"><?= $_SESSION['qtdeProduto'] ?? 0; ?></span>
                </a>
            </nav>
        </div>
    </header>