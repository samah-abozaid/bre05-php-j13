<?php

class Router {

    public function handleRequest(): void {

        $ctrl = new AuthController();

            $route = $_GET["route"] ?? "login"; // si route non définie → "login"


        if ($route === "login") {
            $ctrl->login();
        } else {
            $ctrl->notFound();
        }
    }
}

 



    // public function handleRequest(): void {

    //     $ctrl = new AuthController();

    //     if (isset($_GET["route"]) && $_GET["route"] !== "login") {
    //         $ctrl->notFound();
    //         return;
    //     }

    //     $ctrl->login();
    // }


}