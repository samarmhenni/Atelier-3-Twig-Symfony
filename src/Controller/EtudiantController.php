<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class EtudiantController extends AbstractController
{
    // ----------------------------------------------------
    // I.2 & I.3 : Action listEtudiant (Liste simple)
    // ----------------------------------------------------
    #[Route('/list', name: 'liste')]
    public function listEtudiant(): Response
    {
        $etudiants = ['ali', 'Med', 'Fatma'];

        return $this->render('etudiant/list.html.twig', [
            // Passage du tableau à la vue
            'etudiants' => $etudiants,
        ]);
    }

    // ----------------------------------------------------
    // I.6 : Action affectation (Page simple)
    // ----------------------------------------------------
    #[Route('/affectation', name: 'Affectation')]
    public function affectation(): Response
    {
        return $this->render('etudiant/affecter.html.twig');
    }

    // ----------------------------------------------------
    // I.7 : Action moduleIndex (Tableau avec liens)
    // ----------------------------------------------------
    #[Route('/modules', name: 'module_index')]
    public function moduleIndex(): Response
    {
        $modules = [
            (object)['id' => 1, 'nom' => 'Web', 'enseignant' => 'M. Ben Ali', 'nbrHeures' => 40, 'date' => '2025-09-01'],
            (object)['id' => 2, 'nom' => 'BD', 'enseignant' => 'Mme. Salhi', 'nbrHeures' => 30, 'date' => '2025-09-15'],
        ];

        return $this->render('etudiant/module_index.html.twig', [
            'listeModules' => $modules,
        ]);
    }

    // ----------------------------------------------------
    // I.8 : Action indexFils (Test d'héritage)
    // ----------------------------------------------------
    #[Route('/indexFils', name: 'index_fils')]
    public function indexFils(): Response
    {
        return $this->render('etudiant/index.html.twig');
    }
}
