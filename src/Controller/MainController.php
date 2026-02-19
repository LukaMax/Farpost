<?php

namespace App\Controller;

use App\Service\KeywordGenerator;
use App\Service\KeywordCorrector;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MainController extends AbstractController
{
    #[Route('/main', name: 'app_main')]
    public function index(
        Request $request,
        KeywordGenerator $generator,
        KeywordCorrector $corrector
    ): Response {
        $keywords = null;
        $sourceText = $request->request->get('source_text');

        if ($request->isMethod('POST')) {
            if (!empty(trim($sourceText))) {
                $rawPhrases = $generator->generateCombinations($sourceText);
            } else {
                $rawPhrases = [];
            }

            $keywords = $corrector->correctPhrases($rawPhrases);
        }

        return $this->render('main/index.html.twig', [
            'keywords'    => $keywords,
            'source_text' => $sourceText,
        ]);
    }
}
