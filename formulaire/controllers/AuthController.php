<?php

// class AuthController extends AbstractController
// {
//     public function login(): void
//     {
//         // Vérifier si formulaire soumis
//         if ($_SERVER["REQUEST_METHOD"] === "POST") {

//             if (!empty($_POST["email"])) {

//                 $email = htmlspecialchars($_POST["email"]);

//                 var_dump($email);
//                 return;
//             }
//         }

//         // Si pas soumis → afficher formulaire
//         $this->render("login", []);
//     }

//     public function notFound(): void
//     {
//         $this->render("notFound", []);
//     }
// }


class AuthController extends AbstractController
{
    public function login() : void
    {
        if(empty($_POST)) // formulaire non soumis
        {
            $this->render("login", []);
        }
        else // formulaire soumis
        {
            if(isset($_POST["email"]))
            {
                $email = htmlspecialchars($_POST["email"]);
                var_dump($email);
            }
        }
    }
}