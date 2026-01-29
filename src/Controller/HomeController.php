<?php

namespace App\Controller;

use App\Repository\SurvivantRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class HomeController extends AbstractController
{

    #[Route('/', name: 'app_home')]
    public function index(SurvivantRepository $repository, Request $request): Response
    {
        //recuperation de la requête GET qu'on stocke dans $filter
        $filter = $request->get('filter','all');
        if($filter == 'all') {
            $survivants = $repository->findAll();
        } else if($filter == 'desc') {
            $survivants = $repository->getSurvivantDesc();
        } else if($filter == 'Nain') {
            $survivants = $repository->getSurvivantRace($filter);
        } else if($filter == 'elfe25') {
            $survivants = $repository->getSurvivantELfe25();
        } else if($filter == 'nohuman') {
            $survivants = $repository->getSurvivantNonHumain();
        }
        
        return $this->render('home/index.html.twig', [
            'survivants' => $survivants,
        ]);
    }
}
