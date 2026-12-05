<?php
class AdminAppointmentController extends AdminController {
    public function index(): void { $this->view('admin/appointments', ['rows' => Appointment::all()]); }
    public function status(): void {
        $this->guardPost();
        Appointment::setStatus((int)($_POST['id'] ?? 0), $_POST['status'] ?? '');
        $this->flash('Appointment updated.');
        $this->redirect('adminappointment/index');
    }
}
