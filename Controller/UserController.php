<?php

namespace Controller;

use Model\UserModel;
use Exception;

class UserController
{
    private $UserModel;
    
    public function __construct()
    {
        $this->UserModel = new UserModel();
    }

    // Função para registrar o usuário
    public function createUser($name, $email, $phone_number, $address, $date_of_birth)
    {
        return $this->UserModel->registerUser($name, $email, $phone_number, $address, $date_of_birth);
    }

    // Função para verificar se o email já está cadastrado
    public function checkUserEmail($email)
    {
        return $this->UserModel->getUserEmail($email);
    }
}
