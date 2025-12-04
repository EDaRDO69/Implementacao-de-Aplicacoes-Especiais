<?php
    //Inclui o autoload do composer e utiliza a biblioteca do dompdf
    require __DIR__ . '/vendor/autoload.php';
    use Dompdf\Dompdf;

    //Instancia um objeto da classe dompdf
    $dompdf = new Dompdf();

    //Pega o html que será passado para pdf, que está no caminho ../pdf/tabela.php
    ob_start();
    require __DIR__ . '/pdf/tabela.php';
    $html = ob_get_clean();
    $dompdf->loadHtml($html);

    //Configurações de tamanho e mais uns bagulho
    $dompdf->setPaper("A4");
    $dompdf->render();
    $dompdf->stream("Tabela.pdf", ["Attachment" => false]);
    exit;
?>