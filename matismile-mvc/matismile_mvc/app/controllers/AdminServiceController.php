<?php
class AdminServiceController extends AdminController {
    // Lists a clinic's services and handles add/edit (POST).
    public function index(): void {
        $cid = (int)($_GET['clinic'] ?? $_POST['clinic'] ?? 0);
        $clinic = Clinic::find($cid);
        if (!$clinic) $this->notFound('Clinic');
        $err = '';
        if ($this->isPost()) {
            $this->guardPost();
            $name = trim($_POST['name'] ?? ''); $price = $_POST['price'] ?? ''; $dur = (int)($_POST['duration'] ?? 0);
            if ($name === '' || !is_numeric($price) || $price < 0 || $dur < 15) {
                $err = 'Enter a service name, a price, and a duration of at least 15 minutes.';
            } else {
                Service::save($cid, $name, (float)$price, $dur, (int)($_POST['id'] ?? 0));
                $this->flash('Service saved.');
                $this->redirect('adminservice/index', ['clinic' => $cid]);
            }
        }
        $edit = isset($_GET['edit']) ? Service::find((int)$_GET['edit'], $cid) : null;
        $this->view('admin/services', ['clinic' => $clinic, 'cid' => $cid, 'rows' => Service::forClinic($cid), 'edit' => $edit, 'err' => $err]);
    }

    public function delete(): void {
        $this->guardPost();
        $cid = (int)($_POST['clinic'] ?? 0);
        Service::delete((int)($_POST['id'] ?? 0), $cid);
        $this->flash('Service deleted.');
        $this->redirect('adminservice/index', ['clinic' => $cid]);
    }
}
