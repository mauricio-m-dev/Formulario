<?php

namespace Model;

use Model\Connection;

use PDO;
use PDOException;
use Exception;

class UserModel 
{
    private $db;


    // Função para conexão com o banco de dados
    public function __construct()
    {
        $this->db = Connection::getInstance();
    }

    // Função para registrar o usuário
    public function registerUser($name, $email, $phone_number, $address, $date_of_birth)
    {   

        // Inserir o usuário no banco de dados
        try {
            $sql = ("INSERT INTO user (name, email, phone_number, address, date_of_birth) VALUES (:name, :email, :phone_number, :address, :date_of_birth)");
            
            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':phone_number', $phone_number);
            $stmt->bindParam(':address', $address);
            $stmt->bindParam(':date_of_birth', $date_of_birth);

            return $stmt->execute();

        } catch (PDOException $error) {
            echo "Erro ao registrar usuário: " . $error->getMessage();
            return false;
        }
    }

    // Função para verificar se o email já está cadastrado
    public function getUserEmail($email)
    {
        // Verificar se o email já existe no banco de dados
        try {
            $sql = "SELECT * FROM user WHERE email = :email LIMIT 1";

            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(':email', $email);

            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $error) {
            echo "Erro ao verificar email: " . $error->getMessage();
            return false;
        }
    }
}
?>