<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractController
{
    #[Route('/', name: 'dashboard')]
    public function index(): Response
    {
        $stats = [
            'doctors' => 12,
            'doctors_online' => 5,
            'patients' => 120,
            'patients_today' => 8,
            'appointments' => 42,
            'appointments_pending' => 6,
        ];

        $recentAppointments = [
            ['time' => '09:00', 'patientName' => 'Jane Doe', 'doctorName' => 'Dr. Lee', 'department' => 'Cardiology', 'status' => 'confirmed'],
            ['time' => '09:30', 'patientName' => 'John Smith', 'doctorName' => 'Dr. Kim', 'department' => 'Dermatology', 'status' => 'pending'],
        ];

        return $this->render('dashboard.html.twig', [
            'stats' => $stats,
            'recent_appointments' => $recentAppointments,
        ]);
    }
}
