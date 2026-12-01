<?php
    if(session_status() === PHP_SESSION_NONE){
        session_start();
    }
    
   require_once "../auth/authadm.php";
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Veiculos</title>
    <link rel="icon" type="image/svg" href="../../img/favicon/a7seven_sem_fundo.svg">
    <link rel="stylesheet" href="../../css/adimin.css">
    <link rel="stylesheet" href="../../css/ADMveiculos.css">
</head>
<body>
<?php include __DIR__ . "/_Aside.php"; 

if(isset($_SESSION['sucesso_cadastro'])){
    $Mensagem = $_SESSION['sucesso_cadastro'];
    echo "<script>alert('" . htmlspecialchars($Mensagem, ENT_QUOTES, 'UTF-8') . "');</script>"; 
    $_SESSION['sucesso_cadastro'] = null;
}

         if(isset($_SESSION['erro_cadastro'])){
            $Mensagem = $_SESSION['erro_cadastro'];
            echo "<script>alert('" . htmlspecialchars($Mensagem, ENT_QUOTES, 'UTF-8') . "');</script>"; 
            unset($_SESSION['erro_cadastro']);
        }

?>
            <div id="meio">
                <div></div>
                <div id="titulo">    
                <h1>VEÍCULOS</h1>
                </div>
                <div id=botoes>
                <button class="btn" onclick="location.href='Cadastrar/NovoVeiculo.php'"> <img src="../../img/admin/novo.png" alt=""> NOVO VEÍCULO</button>
                <button onclick="window.open('../salvar/Relatorios/relatorio_estoque.php', '_blank')" class="btn"><img src="../../img/admin/pdf.png" alt=""> GERAR RELATORIO</button>
            </div>
            <div id="CE">
                <table>
                <tr>
                    <td>FOTO</td>
                    <td>MARCA</td>
                    <td>MODELO</td>
                    <td>ANO</td>
                    <td>KM</td>
                    <td>COMBUSTIVEL</td>
                    <td>VALOR</td>
                    <td>ATUALIZADO</td>
                    <td>EDITAR</td>
                    <td>VENDER</td>
                    <td>EXCLUIR</td>
                    <!--<img src=".$row['foto_car']." alt="">-->
                </tr>
		<?php
                include_once "../salvar/Conexao.php";

                $stmt = $sql->prepare("SELECT * FROM carro ");
                $stmt->execute();
                $result = $stmt->get_result();
             
                    
                while($row = $result->fetch_assoc()){
                $caminho = $row['foto_car'];
                if($row['status_car'] === 0){
                    echo "
                    <tr>
                        <td><img src='" . htmlspecialchars($row['foto_car'], ENT_QUOTES, 'UTF-8') . "' alt='Foto do Veículo' id='foto'></td>
                        <td>".htmlspecialchars($row['marca_car'], ENT_QUOTES, 'UTF-8')."</td>
                        <td>".htmlspecialchars($row['modelo_car'], ENT_QUOTES, 'UTF-8')."</td>
                        <td>".htmlspecialchars($row['ano_car'])."</td>
                        <td>".htmlspecialchars(number_format((int) $row['quilometragem_car'], 0, ',', '.'), ENT_QUOTES, 'UTF-8')." km</td>
                        <td>".htmlspecialchars($row['combustivel_car'], ENT_QUOTES, 'UTF-8')."</td>
                        <td>R$".number_format(htmlspecialchars($row['preco_car']), 2, ',', '.')."</td>
                        <td>".htmlspecialchars($row['data_car'], ENT_QUOTES, 'UTF-8')."</td>
                        <td>
                            <button onclick=\"location.href='../salvar/Editar/EditarVeiculo.php?id=".$row['id_car']."'\"><img src='../../img/admin/edit.png' alt='editar' class='icone-tabela'></button>
                        </td>
                                                <td>
                            <button onclick=\"location.href='Cadastrar/VenderVeiculo.php?id=".$row['id_car']."'\"><img src='../../img/admin/checkCinza.png' alt='editar' class='icone-tabela'></button>
                        </td>
                        <td>
                        <button onclick=\"return confirm('Tem certeza que deseja excluir este veículo?') ? location.href='../salvar/Excluir/ExcluirVeiculo.php?id=".$row['id_car']."&caminho=".$caminho."' : false;\"><img src='../../img/admin/lixeira.png' alt='editar' class='icone-tabela'></button>
                        </td>
                    </tr>";}
                     
                }
                ?>
                </table>
            </div><!-- Final da tabela--> 
        </div> <!-- Final VT-->
</body>
</html>