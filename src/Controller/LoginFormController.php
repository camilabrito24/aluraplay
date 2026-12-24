<?php

namespace Alura\Mvc\Controller;

class LoginFormController extends ControllerWithHtml implements Controller
{

    public function processaRequisicao():void
    {
        if(isset($_SESSION['logado']) && $_SESSION['logado'] === true) {
            header('Location: /');
        }

        echo $this->renderTemplate('login-form');
    }
}