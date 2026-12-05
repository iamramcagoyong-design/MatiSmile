<?php
class ClinicController extends Controller {
    public function index(): void { $this->view('clinics/index'); }
    public function api(): void { $this->json(Clinic::forMap()); }
}
