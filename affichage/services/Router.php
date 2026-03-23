<?php
class Router {
    
    public function handleRequest() : void {
        
        if(isset($_GET["route"])) {
            if($_GET["route"] === "article") {
                $ctrl = new BlogController();
                if(isset($_GET["id"])){
                $article = $_GET["id"];
                $ctrl->article($article);
                }
            } else {
                $ctrl = new BlogController();
                $ctrl -> notFound();
            }
        } else {
            $ctrl = new BlogController();
            $ctrl->index();
        }
    }
}
?>