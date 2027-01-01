<?php

namespace Alura\Mvc\Controller;

use Alura\Mvc\Entity\Video;
use Alura\Mvc\Helper\FlashMessageTrait;
use Alura\Mvc\Repository\VideoRepository;
use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class VideoRemoveController implements Controller
{

    use FlashMessageTrait;

    public function __construct(private VideoRepository $repository)
    {
    }

    public function processaRequisicao(ServerRequestInterface $request): ResponseInterface
    {
        $queryParams = $request->getQueryParams();
        $id = filter_var($queryParams['id'], FILTER_VALIDATE_INT);
        if($id === null || $id === false){
            $this->addErrorMessage('❌ Id não informado/inválido.');
            return new Response(302,[
                'Location' => '/'
            ]);
        }

        $result = $this->repository->remove($id);

        if($result === false){
            $this->addErrorMessage('❌ Erro ao remover vídeo.');
            return new Response(302,[
                'Location' => '/'
            ]);
        } else {
            return new Response(302,[
                'Location' => '/'
            ]);
        }
    }
}