<?php

require_once __DIR__ . '/vendor/autoload.php';

use Controller\UserController;

$UserController = new UserController();

$success_message = htmlspecialchars('');

// Lógica para processar o formulário
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['name'], $_POST['email'], $_POST['phone_number'], $_POST['address'], $_POST['date_of_birth'])) {
        $name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        $phone_number = htmlspecialchars($_POST['phone_number']);
        $address = htmlspecialchars($_POST['address']);
        $date_of_birth = htmlspecialchars($_POST['date_of_birth']);

        // Chamar método para verificar se o email já está cadastrado
        if ($UserController->checkUserEmail($email)) {
            echo "Email já cadastrado. Por favor, use outro email.";
        }

        // Chamar o método para criar o usuário
        if ($UserController->createUser($name, $email, $phone_number, $address, $date_of_birth)) {
            $success_message = "Cadastro realizado com sucesso!";
        } else {
            echo "Cadastro falhou. Por favor, tente novamente.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário</title>
    <link rel="stylesheet" href="Template/Asset/css/form.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body style="background-color: whitesmoke; flex-direction:column-reverse;">
    <div class="form-container">

        <h1 class="title-form">Formulário</h1>

        <form class="row g-3 align-items-center justify-content-center" method="POST">

            <div class="col col-sm-8">
                <label for="name" class="form-label">Nome Completo</label>
                <input type="text" name="name" class="form-control" id="name" placeholder="Seu nome" required>
            </div>

            <div class="col col-sm-8">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" class="form-control" id="email" placeholder="Seu email" required>
            </div>

            <div class="col col-sm-8">
                <label for="phone_number" class="form-label">Número de Celular</label>
                <input type="number" name="phone_number" class="form-control" id="phone_number" placeholder="Seu número de celular" required>
            </div>

            <div class="col col-sm-8">
                <label for="address" class="form-label">Endereço</label>
                <input type="text" name="address" class="form-control" id="address" placeholder="Seu endereço" required>
            </div>

            <div class="col col-sm-8">
                <label for="date_of_birth" class="form-label">Data de Aniversario</label>
                <input type="date" name="date_of_birth" class="form-control" id="date_of_birth" placeholder="Seu aniversario" required>
            </div>
            <div class="col col-sm-8">
                <button class="btn btn-primary" type="submit">Enviar</button>
            </div>
        </form>
        <p> <?php echo $success_message; ?> </p>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>