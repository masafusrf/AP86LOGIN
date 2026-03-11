<?php

    class UsuarioController{

        private $gestor;

        public function __construct($gestor) {
            $this->gestor = $gestor;
        }

        public function registro(){
            if ($_SERVER['REQUEST_METHOD']==='POST') {
                $email= $_POST['email'];
                $passwordPlana= $_POST['password'];

                //hasheamos contraseña
                $passwordHash= password_hash($passwordPlana, PASSWORD_DEFAULT);

                //creamos objeto usuario (sin id pq es nuevo)
                $nuevoUsuario= new Usuario($email, $passwordHash);

                //pasamos objeto al gestor
                $this->gestor->registrarUsuario($nuevoUsuario);

                header('Location: index.php?accion=login');
                exit;
            }
            include "views/registro.php";
        }

public function login(){
    $error = null; // Inicializamos el error vacío

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'];
        $passwordPlana = $_POST['password'];

        $usuario = $this->gestor->buscarUsuarioPorEmail($email);

        // verificamos si el usuario existe Y si la contraseña coincide
        if ($usuario && password_verify($passwordPlana, $usuario->getPassword())) {
            $_SESSION['usuarioId'] = $usuario->getId();
            $_SESSION['usuarioEmail'] = $usuario->getEmail();
            
            // si el login bien, redirige
            header('Location: index.php');
            exit;
        } else {
            
            $error = "Credenciales incorrectas";
        }
    } 

    
    include "views/login.php";
}

        public function logout(){
            //vaciamos variables de sesion
            $_SESSION= [];

            //destruimos sesion
            session_destroy();

            //redirigimos a inicio
            header('Location: index.php?accion=login');
            exit;
        }
    }

?>