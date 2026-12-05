<?php
class AdminClinicController extends AdminController {
    public function index(): void { $this->view('admin/clinics', ['rows' => Clinic::allWithServiceCount()]); }

    // Shows the add/edit form (GET) and saves it (POST).
    public function form(): void {
        $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
        $c = ['name' => '', 'address' => '', 'phone' => '', 'opening_time' => '09:00', 'closing_time' => '17:00', 'latitude' => '6.9553000', 'longitude' => '126.2169000'];
        if ($id && !($c = Clinic::find($id))) $this->notFound('Clinic');
        $errors = [];
        if ($this->isPost()) {
            $this->guardPost();
            foreach (['name', 'address', 'phone', 'opening_time', 'closing_time', 'latitude', 'longitude'] as $k) $c[$k] = trim($_POST[$k] ?? '');
            if ($c['name'] === '' || $c['address'] === '') $errors[] = 'Enter the clinic name and address.';
            if (!is_numeric($c['latitude']) || abs($c['latitude']) > 90 || !is_numeric($c['longitude']) || abs($c['longitude']) > 180) $errors[] = 'Set the clinic location on the map.';
            if (!preg_match('/^\d{2}:\d{2}/', $c['opening_time']) || !preg_match('/^\d{2}:\d{2}/', $c['closing_time']) || substr($c['opening_time'], 0, 5) >= substr($c['closing_time'], 0, 5)) $errors[] = 'Closing time must be after opening time.';
            if (!$errors) {
                $newId = Clinic::save($c, $id);
                $this->flash('Clinic saved.');
                if ($id) $this->redirect('adminclinic/index');
                $this->redirect('adminservice/index', ['clinic' => $newId]);
            }
        }
        $this->view('admin/clinic_form', compact('c', 'id', 'errors'));
    }

    public function delete(): void {
        $this->guardPost();
        Clinic::delete((int)($_POST['id'] ?? 0));
        $this->flash('Clinic deleted.');
        $this->redirect('adminclinic/index');
    }
}
