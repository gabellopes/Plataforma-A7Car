<?php SESSION_START(); 



?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
    <link rel="icon" type="image/svg" href="img/favicon/a7seven_sem_fundo.svg">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/principal.css">
</head>

<body>
    <header id="cabecalho">
        <img src="img/logo.png" alt="" class="logo" onclick="window.location.href='index.php'">
        <div id="link">
            <a href="php/user/catalogo.php">CATÁLOGO</a>
            <a href="php/user/colaboradores.php">COLABORADORES</a>
            <a href="php/user/contato.php">CONTATO</a>
            <?php if(isset($_SESSION['user_email'])): ?>
                <a href="php/user/favoritos.php">FAVORITOS</a>
            <?php endif; ?>
        </div>
        <div id="linksAuth">
             <?php if(!isset($_SESSION['user_email'])): ?>
            <button id="btnEntrar" class="btn" type="button" onclick="window.location.href='php/user/Login.php'">ENTRAR</button>
            <button id="btnCadastrar" class="btn" type="button" onclick="window.location.href='php/user/Cadastro.php'">CADASTRAR </button>
            <?php else: ?>
            <p>Bem-vindo, <?php echo htmlspecialchars($_SESSION['user_nome'], ENT_QUOTES, 'UTF-8'); ?>!</p>
            <button class="btn" type="button" onclick="window.location.href='php/salvar/Sair.php'">SAIR </button>
            <?php endif; ?>
        </div>

    </header>

    <div class="meio">

        <h1>VEÍCULOS DE AUTO PADRÃO</h1>
        <h2>As melhores marcas do mercado em um só lugar.</h2>
    <div>
        <form action="php/user/catalogo.php" method="GET" >
            <input type="text" id="buscar" name="busca" placeholder="Buscar por Marca ou modelo..." required>
            <button type="submit" class="btn">Buscar</button>
        </form>
    </div>
    </div>

    <div id="faixa">

    </div>
<?php
    try{
        require_once "php/salvar/Conexao.php";
        $stmt = $sql->prepare("SELECT * FROM carro WHERE status_car = 0 ORDER BY data_car DESC LIMIT 3");
        $stmt->execute();
        $result = $stmt->get_result();
    



?>
 <div id="cat">
        <div id="textocat">
            <h3>Destaque</h3>
            <h1>ÚLTIMAS ENTRADAS</h1>
        </div>      
        <button id="btnVer" onclick="window.location.href='php/user/catalogo.php'">VER TODOS</button>
                
    <div class="catalogo">
        <div  id="listaVeiculos">

		<?php
                //onclick=\"location.href='../salvar/S_Favorito.php?id=".$row['id_car']."&status=".$row['status_car']."'\"
                    
                while($row = $result->fetch_assoc()){
                if($row['status_car'] === 0){

                    if(isset($_SESSION['user_id'])){
                        $verifica = $sql->prepare("SELECT id_fav FROM favorito WHERE id_usu = ? AND id_car = ?");
                        $verifica->bind_param("ii", $_SESSION['user_id'], $row['id_car']);
                        $verifica->execute();
                        $resultado = $verifica->get_result();

                        if($resultado->num_rows > 0){
                            echo"
                        <div id='carro'>
                        <button class='btn-favoritar' data-id=".$row['id_car'].">❤️</button>
                        ";
                        }else{
                        echo"
                        <div id='carro'>
                        <button class='btn-favoritar' data-id=".$row['id_car'].">❤</button>
                        ";
                        }
                    }else{
                        echo"
                        <div id='carro'>
                        <button class='btn-favoritar' onclick='window.location.href=\"php/user/Login.php\"'>❤</button>
                        ";
                    }

                    echo "
                   
                    <img src='" . htmlspecialchars($row['foto_car'], ENT_QUOTES, 'UTF-8') . "' alt='Foto do Veículo' id='fotoCarro'>
                    <div id='infoCarro'>
                        <span class='titulo-veiculo'>".htmlspecialchars($row['marca_car'], ENT_QUOTES, 'UTF-8')." ".htmlspecialchars($row['modelo_car'], ENT_QUOTES, 'UTF-8')."</span>
                        <div class='detalhes-veiculo'>
                            <span><img src='img/catalogo/calendario.png' alt=''>".htmlspecialchars($row['ano_car'])."</span>
                            <span><img src='img/catalogo/velocimetro.png' alt=''>".htmlspecialchars(number_format((int) $row['quilometragem_car'], 0, ',', '.'), ENT_QUOTES, 'UTF-8'). " km" ."</span>
                            <span><img src='img/catalogo/gasolina.png' alt=''>".htmlspecialchars($row['combustivel_car'], ENT_QUOTES, 'UTF-8')."</span>
                        </div>
                        <div class='preco-veiculo'>
                            <p>Valor</p>
                            <span>R$".number_format(htmlspecialchars($row['preco_car']), 2, ',', '.')."</span>
                            <button onclick=\"location.href='php/user/Veiculo.php?id=".$row['id_car']."'\" alt='📅' class='btn-ver'>👁 VER</button>
                        </div>
                    </div>
                    
                </div>
                <br>

                
                    ";}}?>
        </div>
        </div>
    </div>
<?php }catch(Exception $e){
               
                }?>

    <div id="atend">

        <h1>ATENDIMENTO PELO WHATSAPP</h1>
        <h2> Nossos consultores estão prontos para atender você. <br>
            Tire dúvidas, negocie e feche negócio sem sair de casa</h2>
        
        <?php $mensagemWhatsApp = "Olá! Vim pelo site A7Car e gostaria de fazer uma proposta"; include "php/salvar/Config/linkWhatsapp.php";?>
        <button class="btn" onclick="window.open('<?php echo $urlWhatsApp; ?>', '_blank');">FAZER UMA PROPOSTA</button>
        
        <?php $mensagemWhatsApp = "Olá! Vim pelo site A7Car e gostaria de vender meu carro."; include "php/salvar/Config/linkWhatsapp.php";?>
        <button id="btnVender" onclick="window.open('<?php echo $urlWhatsApp; ?>', '_blank');">VENDER MEU VEÍCULO</button>

        

    </div>
    <footer>

        <div class="fo">
            <div id="ter">
                <img src="img/logo.png" alt="" id="logo">
                <h3>Multimarcas premium especializada em venda </h3>
                <h3>e compra de veículos.Transparência, qualidade </h3>
                <h3>e atendimento diferenciado.</h3>
            </div>
            <div class="nav">
                <h1>NAVEGAÇÃO</h1>
                <a href="php/user/catalogo.php">CATÁLOGO</a>
                <a href="php/user/colaboradores.php">COLABORADORES</a>
                <a href="php/user/contato.php">CONTATO</a>
                <a href="pdf/Manual Oficial.pdf" target="_blank" rel="noopener noreferrer" class="menu-link-site">MANUAL DE INSTRUÇÕES<img class="menu-icon" src="img/admin/ajuda.png" alt="?" style="width: 15px;"></a>
            </div>
            <div>
              <h1>CONTATO</h1>
                <h3>📞 (11) 97332-0504
                    <br>
                    aseven7multimarcas@gmail.com
                    <br>
                    📍 Estr. de Itapecerica, 4660 - Capão Redondo, São Paulo - SP, 05849-440
                </h3>
            </div>
            <div id="divadm">
                <a href="php/admin/Clientes.php" id="adm">ÁREA ADMINISTRATIVA</a>
            </div>
        </div>
    </footer>
<script src="js/assets.js"></script>

</body>

</html>
