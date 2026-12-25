<?php

namespace Alura\Mvc\Controller;

use Alura\Mvc\Entity\Video;
use Alura\Mvc\Helper\FlashMessageTrait;
use Alura\Mvc\Repository\VideoRepository;

class VideoRemoveController implements Controller
{

    use FlashMessageTrait;

    public function __construct(private VideoRepository $repository)
    {
    }

    public function processaRequisicao(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if($id === null || $id === false){
            $this->addErrorMessage('❌ Id não informado.');
            header('Location: /');
            return;
        }

        $result = $this->repository->remove($id);

        if($result === false){
            $this->addErrorMessage('❌ Erro ao remover vídeo.');
            header('Location: /');
        } else {
            header('Location: /');
        }
    }
}