<?php

namespace Alura\Mvc\Controller;

use Alura\Mvc\Helper\FlashMessageTrait;
use Alura\Mvc\Repository\VideoRepository;
use Alura\Mvc\Entity\Video;
use finfo;

readonly class VideoUpdateController implements Controller
{

    use FlashMessageTrait;

    public function __construct(private VideoRepository $videoRepository)
    {
    }

    public function processaRequisicao(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id === false || $id === null){

            $this->addErrorMessage('❌ Id não informado.');
            header('Location: /');
            exit();
        }

        $url = filter_input(INPUT_POST,'url',FILTER_VALIDATE_URL);
        $title = filter_input(INPUT_POST,'titulo');

        if($url === false || $title === false) {
            $this->addErrorMessage('❌ Título não informado ou Url inválida.');
            header('Location: /');
            exit();
        }

        $video = new Video($url,$title);
        $video->setId($id);

        if($_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $safeFileName = uniqid('UPLOAD_') . '_' . pathinfo($_FILES['image']['tmp_name'], PATHINFO_BASENAME);
            $fileInfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $fileInfo->file($_FILES['image']['tmp_name']);

            if(str_starts_with($mimeType, 'image/')) {
                move_uploaded_file(
                    $_FILES['image']['tmp_name'],
                    __DIR__ . '/../../public/img/uploads/'. $safeFileName
                );
                $video->setFilePath($safeFileName);
            }
        }

        $result = $this->videoRepository->update($video);

        if($result === false){
            $this->addErrorMessage('❌ Erro ao atualizar o vídeo.');
            header('Location: /');
        } else {
            header('Location: /');
        }
    }
}