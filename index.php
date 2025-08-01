<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Conta Banco</title>
</head>
<body>
    <pre>
    <?php
        require_once 'ContaBanco.php';

        $pessoa1 = new ContaBanco(); //Carlos
        $pessoa2 = new ContaBanco(); //Vinicyus
        $pessoa1->abrirConta("CC");
        $pessoa1->setNumConta(1111);
        $pessoa1->setDono("Carlos");
        $pessoa2->abrirConta("CP");
        $pessoa2->setNumConta(2222);
        $pessoa2->setDono("Vinicyus");

        $pessoa1->depositar(300);
        $pessoa2->depositar(500);

        $pessoa2->sacar(100);

        $pessoa1->pagarMensalidade();
        $pessoa2->pagarMensalidade();

        $pessoa1->sacar(338);
        $pessoa2->sacar(530);
        $pessoa1->fecharConta();
        $pessoa2->fecharConta();

        print_r($pessoa1);
        print_r($pessoa2);

    ?>
    </pre>
</body>
</html>