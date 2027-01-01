<?php

namespace Alura\Mvc\Controller;

use Alura\Mvc\Helper\HtmlRendererTrait;

class LoginFormController implements Controller
{
    use HtmlRendererTrait;

    public function processaRequisicao():void
    {
        if(isset($_SESSION['logado']) && $_SESSION['logado'] === true) {
            header('Location: /');
        }

        echo $this->renderTemplate('login-form');
    }
}