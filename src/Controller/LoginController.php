<?php

namespace Alura\Mvc\Controller;

use Alura\Mvc\Helper\FlashMessageTrait;
use Alura\Mvc\Repository\UserRepository;
use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class LoginController implements Controller
{

    use FlashMessageTrait;
    public function __construct(private UserRepository $userRepository)
    {
    }

    public function processaRequisicao(ServerRequestInterface $request): ResponseInterface
    {
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $password = filter_input(INPUT_POST, 'password');


        $userData = $this->userRepository->findUser($email);

        if(!empty($userData)){
            $userPassword = $userData->password ?? '';
            $correctPassword = password_verify($password, $userPassword);

            if(password_needs_rehash($userPassword, PASSWORD_ARGON2ID)){
                $statement = $this->pdo->prepare("UPDATE users SET password = :password WHERE id = :id");
                $statement->bindValue(':password', password_hash($password, PASSWORD_ARGON2ID));
                $statement->bindValue(':id', $userData->id);
                $statement->execute();
            }
        }

        if($correctPassword){
            $_SESSION['logado'] = true;
            return new Response(302,[
                'Location' => '/'
            ]);
        } else {
            $this->addErrorMessage('❌ Usuário ou senha inválidos.');
            return new Response(302,[
                'Location' => 'login?'
            ]);
        }
    }
}