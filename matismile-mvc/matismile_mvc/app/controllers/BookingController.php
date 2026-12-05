<?php
class BookingController extends Controller {
    public function create(): void {
        $this->requireLogin('user');
        $clinic = Clinic::find((int)($_GET['clinic'] ?? 0));
        if (!$clinic) $this->redirect('clinic/index');
        $services = Service::forClinic((int)$clinic['id']);
        $this->view('booking/create', compact('clinic', 'services'));
    }

    public function store(): void {
        $u = $this->requireLogin('user');
        $this->guardPost();
        $cid = (int)($_POST['clinic'] ?? 0);
        $sid = (int)($_POST['service'] ?? 0);
        $date = $_POST['date'] ?? ''; $time = $_POST['time'] ?? '';
        $svc = Service::find($sid, $cid);
        if (!$svc || !in_array($time, Appointment::availableSlots($cid, $sid, $date), true)) {
            $this->flash('That time is no longer available. Pick another time.');
            $this->redirect('booking/create', ['clinic' => $cid]);
        }
        $id = Appointment::create($u['id'], $cid, $svc, $date, $time, (float)RESERVATION_FEE);
        $this->redirect('payment/pay', ['appt' => $id]);
    }

    // JSON used by public/js/book.js
    public function slots(): void {
        $this->json(Appointment::availableSlots((int)($_GET['clinic'] ?? 0), (int)($_GET['service'] ?? 0), (string)($_GET['date'] ?? '')));
    }
}
