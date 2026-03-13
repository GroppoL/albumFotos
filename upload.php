<?php
session_start();
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['image'])){
    if ($_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check !== false){
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)){
                echo "O arquivo " . basename($_FILES["image"]["name"]) . "foi enviado com sucesso.";
           
                $usuario_id = $_SESSION['usuario_id'];
                $sql = "UPDATE usuarios SET imagem = '$novo_nome' WHERE id = '$usuario_id'";
                mysqli_query($conn, $sql);
            }}}}
//             else{
//                 echo "Desculpe, houve um erro ao enviar o seu arquivo.";
//             }
//         }else {
//             echo "O arquivo não é uma imagem.";
//         }
//     } else{
//         echo "Erro no upload: " . $_FILES['image']['error'];
//     }
// }else{
//     echo "Nenhum arquivo enviado.";
// }
header("Location: pagina_principal.php");
exit;
?>
?>