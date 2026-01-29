<?php

namespace App\Controller;


use App\Form\FilterSurvivantType;
use App\Repository\SurvivantRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class FiltreSurvivantController extends AbstractController
{
    #[Route('/filtre/survivant', name: 'app_filtre_survivant')]
    public function index(SurvivantRepository $repository, Request $request): Response
    {
        $form = $this->createForm(FilterSurvivantType::class);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()) {
            $survivants = $form->getData();
            $puissance = $survivants['puissance'];
            if( $survivants['classe'] != null ) {
                $classe = [];
                foreach($survivants['classe'] as $c) {
                    $name = $c->getClassName();
                    array_push($classe, $name);
                }
            } else {
                $classe = [];
            };
            
            if( $survivants['race'] != null ) {
                $race = $survivants['race']->getRaceName();
            } else {
                $race = "";
            };
            
            $survivants = $repository->findWithFilter($puissance, $classe, $race);

        } else {
            $survivants = $repository->findAll();
        }
       
        return $this->render('filtre_survivant/filtreSurvivant.html.twig', [
            'survivants' => $survivants,
            'form' => $form->createView(), 
        ]);
    }
}
