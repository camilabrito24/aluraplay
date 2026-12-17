<?php

namespace Alura\Mvc\Controller;

abstract class ControllerWithHtml implements Controller
{
    private const TEMPLATE_PATH = __DIR__ . '/../../templates/';
    public function renderTemplate(string $templateName, array $context = []):void
    {
        extract($context);
        require_once self::TEMPLATE_PATH . $templateName . '.php';
    }
}