<?php

session_start();

include("conexao.php");

if (!isset($_SESSION["id_usuario"])) {
    header("Location: index.php?pagina=login");
    exit;
}

$id_usuario = $_SESSION["id_usuario"];

$sql = "SELECT * FROM usuarios WHERE id = ?";

$stmt = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id_usuario
);

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($resultado) == 0) {
    session_destroy();
    header("Location: index.php?pagina=login");
    exit;
}

$usuario = mysqli_fetch_array($resultado);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Meu Controle Financeiro - Meu Perfil</title>

    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #1F0B0A;
            color: #F1E8E5;
            font-family: 'Lato', Arial, sans-serif;
            min-height: 100vh;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 35px 20px;
        }

        .navbar {
            background: #311B1D;
            color: #F1E8E5;
            padding: 20px 25px;
            border: 1px solid #563C3B;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .logo {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 21px;
            font-weight: 600;
        }

        .menu {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .menu a {
            color: #F1E8E5;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.2s;
        }

        .menu a:hover {
            color: #C49A91;
        }

        .menu span {
            color: #76504D;
        }

        .titulo-pagina {
            margin-bottom: 25px;
        }

        .titulo-pagina h1 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 32px;
            font-weight: 500;
            color: #E8D9D5;
            margin-bottom: 7px;
        }

        .titulo-pagina p {
            color: #B9A6A3;
            font-size: 15px;
        }

        .conteudo {
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 20px;
            align-items: stretch;
        }

        .card {
            background: #311B1D;
            border: 1px solid #563C3B;
            border-radius: 9px;
            padding: 28px;
        }

        .card h2 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 23px;
            font-weight: 500;
            color: #E8D9D5;
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            color: #F1E8E5;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            height: 43px;
            padding: 10px 13px;
            border: 1px solid #76504D;
            border-radius: 5px;
            margin-bottom: 22px;
            color: #311B1D;
            background: #F1E8E5;
            font-family: 'Lato', Arial, sans-serif;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #C49A91;
            box-shadow: 0 0 0 2px rgba(196, 154, 145, 0.2);
        }

        input::placeholder {
            color: #8B7773;
        }

        button {
            border: 1px solid #76504D;
            border-radius: 5px;
            padding: 12px 19px;
            background: #563C3B;
            color: #F1E8E5;
            font-family: 'Lato', Arial, sans-serif;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }

        button:hover {
            background: #76504D;
        }

        .excluir {
            border-color: #754343;
            background: #2B1718;
        }

        .excluir h2 {
            color: #E7A09A;
            margin-bottom: 12px;
        }

        .excluir p {
            color: #D0BCB7;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .aviso-exclusao {
            background: rgba(160, 55, 55, 0.12);
            border-left: 3px solid #B85C57;
            padding: 13px 15px;
            border-radius: 4px;
            margin-bottom: 23px;
            color: #E7A09A;
            font-size: 13px;
            line-height: 1.5;
        }

        .botao-excluir {
            width: 100%;
            background: #873D3D;
            border-color: #A65353;
            color: #FFFFFF;
            padding: 13px;
        }

        .botao-excluir:hover {
            background: #A44848;
        }

        @media (max-width: 700px) {

            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .conteudo {
                grid-template-columns: 1fr;
            }

            .titulo-pagina h1 {
                font-size: 27px;
            }

        }

        @media (max-width: 450px) {

            .container {
                padding: 20px 12px;
            }

            .menu {
                flex-wrap: wrap;
                justify-content: center;
            }

            .card {
                padding: 21px;
            }

            .card h2 {
                font-size: 21px;
            }

        }

    </style>

</head>

<body>

    <main class="container">

        <nav class="navbar">

            <div class="logo">
                Meu Controle Financeiro
            </div>

            <div class="menu">

                <a href="dashboard.php">
                    Dashboard
                </a>

                <span>|</span>

                <a href="perfil.php">
                    <strong>Meu Perfil</strong>
                </a>

            </div>

        </nav>

        <div class="titulo-pagina">

            <h1>Meu Perfil</h1>

            <p>Gerencie seus dados de acesso e sua conta.</p>

        </div>

        <section class="conteudo">

            <div class="card">

                <h2>
                    Alterar Dados de Acesso
                </h2>

                <form action="atualizar_perfil.php" method="POST">

                    <label for="nome">
                        Nome
                    </label>

                    <input
                        type="text"
                        id="nome"
                        name="nome"
                        value="<?php echo htmlspecialchars($usuario["nome"]); ?>"
                        required
                    >

                    <label for="senha">
                        Nova Senha
                    </label>

                    <input
                        type="password"
                        id="senha"
                        name="senha"
                        placeholder="Digite uma nova senha"
                        minlength="6"
                    >

                    <button type="submit">
                        Atualizar Dados
                    </button>

                </form>

            </div>

            <div class="card excluir">

                <h2>
                    Encerrar Conta
                </h2>

                <div class="aviso-exclusao">
                    Atenção: esta ação é permanente e não poderá ser desfeita.
                </div>

                <p>
                    Ao excluir sua conta, suas receitas e despesas serão
                    apagadas permanentemente do banco de dados.
                </p>

                <form
                    action="excluir_conta.php"
                    method="POST"
                    onsubmit="return confirm('Tem certeza que deseja excluir sua conta? Esta ação não pode ser desfeita.');"
                >

                    <button
                        type="submit"
                        class="botao-excluir"
                    >
                        Excluir Conta Permanentemente
                    </button>

                </form>

            </div>

        </section>

    </main>

</body>

</html>
