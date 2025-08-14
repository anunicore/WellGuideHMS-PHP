<?php
namespace App\Controller;

use App\Entity\Patient;
use App\Repository\PatientRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/patient')]
class PatientController extends AbstractController
{
    #[Route('/', name: 'patient_list')]
    public function index(PatientRepository $repo): Response
    {
        return $this->render('patient/index.html.twig', ['patients' => $repo->findAll()]);
    }

    #[Route('/new', name: 'patient_new', methods: ['GET'])]
    public function new(): Response
    {
        return $this->render('patient/new.html.twig');
    }

    #[Route('/create', name: 'patient_create', methods: ['POST'])]
    public function create(Request $req, EntityManagerInterface $em): Response
    {
        $p = (new Patient())
            ->setFirstName($req->get('firstName'))
            ->setLastName($req->get('lastName'))
            ->setAge($req->get('age') ? (int)$req->get('age') : null)
            ->setPhoneNumber($req->get('phoneNumber'))
            ->setAddress($req->get('address'))
            ->setEmail($req->get('email'));
        $em->persist($p);
        $em->flush();
        return $this->redirectToRoute('patient_list');
    }

    #[Route('/{id}', name: 'patient_show', methods: ['GET'])]
    public function show(Patient $patient): Response
    {
        return $this->render('patient/show.html.twig', [
            'patient' => $patient,
            'records' => []
        ]);
    }

    #[Route('/{id}/edit', name: 'patient_edit', methods: ['GET'])]
    public function edit(Patient $patient): Response
    {
        return $this->render('patient/new.html.twig', ['patient' => $patient]);
    }

    #[Route('/{id}/update', name: 'patient_update', methods: ['POST'])]
    public function update(Patient $patient, Request $req, EntityManagerInterface $em): Response
    {
        $patient
            ->setFirstName($req->get('firstName'))
            ->setLastName($req->get('lastName'))
            ->setAge($req->get('age') ? (int)$req->get('age') : null)
            ->setPhoneNumber($req->get('phoneNumber'))
            ->setAddress($req->get('address'))
            ->setEmail($req->get('email'));
        $em->flush();
        return $this->redirectToRoute('patient_list');
    }
}
