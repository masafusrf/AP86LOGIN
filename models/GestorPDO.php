<?php

class GestorPDO extends Connection{

    public function __construct() {
        parent::__construct();
    }

    public function listar() {
        $consulta="SELECT * FROM bici";
        $rtdo=$this->conn->query($consulta);
        $arrayBici=[];
        while ($value = $rtdo->fetch(PDO::FETCH_ASSOC)){
            $bici = new Bici($value['nombre'], $value['precio'], $value['electrica'], $value['id']);
            $arrayBici[]=$bici;
        }
        return $arrayBici;
    }

    public function registrarUsuario(Usuario $usuario){
        try {
            $sql= "INSERT INTO Usuario (email, password) VALUES (:email, :password)";
            $stmt= $this->conn->prepare($sql);

            //usamos los getters del objeto
            $stmt->bindValue(':email', $usuario->getEmail());
            $stmt->bindValue(':password', $usuario->getPassword());

            return  $stmt->execute();

        } catch (PDOException $e) {
            return false;
        }
    }

    public function buscarUsuarioPorEmail($email){
        $sql="SELECT * FROM Usuario WHERE email = :email LIMIT 1";
        $stmt=$this->conn->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->execute();

        $value= $stmt->fetch(PDO::FETCH_ASSOC);

        //si encuentra algo, creamos y devolvemos el objeto usuario
        if ($value) {
            return new Usuario($value['email'], $value['password'], $value['id']);
        }

        //si no devuelve falso
        return false;

    }


}
