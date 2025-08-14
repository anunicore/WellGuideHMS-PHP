<?php
namespace App\Controller;

use App\Entity\Doctor;
use App\Repository\DoctorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/doctor')]
class DoctorController extends AbstractController
{
    #[Route('/', name: 'doctor_list')]
    public function index(DoctorRepository $repo): Response
    {
        return $this->render('doctor/index.html.twig', [
            'doctors' => $repo->findAll(),
        ]);
    }

    #[Route('/new', name: 'doctor_new', methods: ['GET'])]
    public function new(): Response
    {
        return $this->render('doctor/new.html.twig');
    }

    #[Route('/create', name: 'doctor_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        $d = (new Doctor())
            ->setUsername($request->get('username'))
            ->setFirstName($request->get('firstName'))
            ->setLastName($request->get('lastName'))
            ->setSpecialization($request->get('specialization'))
            ->setPhoneNumber($request->get('phoneNumber'))
            ->setEmail($request->get('email'))
            ->setAddress($request->get('address'));

        $em->persist($d);
        $em->flush();
        return $this->redirectToRoute('doctor_list');
    }

    #[Route('/{id}/edit', name: 'doctor_edit', methods: ['GET'])]
    public function edit(Doctor $doctor): Response
    {
        return $this->render('doctor/edit.html.twig', ['doctor' => $doctor]);
    }

    #[Route('/{id}/update', name: 'doctor_update', methods: ['POST'])]
    public function update(Doctor $doctor, Request $request, EntityManagerInterface $em): Response
    {
        $doctor
            ->setUsername($request->get('username'))
            ->setFirstName($request->get('firstName'))
            ->setLastName($request->get('lastName'))
            ->setSpecialization($request->get('specialization'))
            ->setPhoneNumber($request->get('phoneNumber'))
            ->setEmail($request->get('email'))
            ->setAddress($request->get('address'));

        $em->flush();
        return $this->redirectToRoute('doctor_list');
    }

    #[Route('/delete', name: 'doctor_delete', methods: ['POST'])]
    public function delete(Request $request, DoctorRepository $repo, EntityManagerInterface $em): Response
    {
        $id = (int) $request->get('id');
        if ($id) {
            $doctor = $repo->find($id);
            if ($doctor) {
                $em->remove($doctor);
                $em->flush();
            }
        }
        return $this->redirectToRoute('doctor_list');
    }

    #[Route('/{id}', name:'doctor_show', methods: ['GET'])]
    public function show(Doctor $doctor): Response
    {
        return $this->render('doctor/show.html.twig', ['doctor' => $doctor]);
    }
}
