<?php 
    $senha = $_REQUEST["senha"];
    $tentativa = 1;
    $senhaCorreta = 12345;

    if ($senha == $senhaCorreta) {
        echo "Acesso permitido!";
    } else {
        do {
            if ($senha != $senhaCorreta) {
                echo "senha incorreta. Tente novamente.<br>";
                $tentativa++;
            }
        } while ($tentativa <= 3);
        echo "Acesso bloqueado!";
    }
?>