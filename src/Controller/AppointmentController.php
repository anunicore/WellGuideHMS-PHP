<?php
namespace App\Controller;

use App\Entity\Appointment;
use App\Repository\AppointmentRepository;
use App\Repository\DoctorRepository;
use App\Repository\PatientRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/appointment')]
class AppointmentController extends AbstractController
{
    #[Route('/', name: 'appointment_index')]
    public function index(AppointmentRepository $repo): Response
    {
        return $this->render('appointment/index.html.twig', [
            'appointments' => $repo->findAll()
        ]);
    }

    #[Route('/new', name: 'appointment_new', methods: ['GET'])]
    public function new(DoctorRepository $dr, PatientRepository $pr): Response
    {
        return $this->render('appointment/new.html.twig', [
            'doctors' => $dr->findAll(),
            'patients' => $pr->findAll(),
        ]);
    }

    #[Route('/create', name: 'appointment_create', methods: ['POST'])]
    public function create(Request $req, EntityManagerInterface $em, DoctorRepository $dr, PatientRepository $pr): Response
    {
        $a = new Appointment();
        $a->setDoctor($dr->find((int)$req->get('doctor_id')));
        $a->setPatient($pr->find((int)$req->get('patient_id')));
        $a->setStatus($req->get('status') ?? 'pending');
        $dt = $req->get('scheduledAt');
        if ($dt) { $a->setScheduledAt(new \DateTime($dt)); }
        $em->persist($a);
        $em->flush();
        return $this->redirectToRoute('appointment_index');
    }
}
