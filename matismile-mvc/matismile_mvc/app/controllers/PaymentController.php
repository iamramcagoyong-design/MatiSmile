<?php
class PaymentController extends Controller {
    public function pay(): void {
        $u = $this->requireLogin('user');
        $id = (int)($_GET['appt'] ?? $_POST['appt'] ?? 0);
        $a = Payment::detail($id, $u['id']);
        if (!$a) $this->notFound('Appointment');
        if ($a['pstatus'] === 'paid') $this->redirect('appointment/index');
        $error = '';
        if (PAYMONGO_SECRET === '') {
            if ($this->isPost()) {
                $this->guardPost();
                Payment::markPaid((int)$a['pid'], 'demo', 'DEMO-' . $a['pid']);
                $this->flash('Payment received (demo). The clinic will confirm your appointment.');
                $this->redirect('appointment/index');
            }
        } else {
            $base = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
            $res = $this->paymongo('POST', 'checkout_sessions', ['data' => ['attributes' => [
                'line_items' => [['currency' => 'PHP', 'amount' => (int)round($a['amount'] * 100), 'name' => 'Reservation fee: ' . $a['service'] . ' at ' . $a['clinic'], 'quantity' => 1]],
                'payment_method_types' => ['gcash', 'paymaya', 'card'],
                'description' => 'MatiSmile appointment #' . $a['id'],
                'success_url' => $base . '/' . url('payment/callback', ['appt' => $a['id']]),
                'cancel_url' => $base . '/' . url('appointment/index'),
            ]]]);
            $checkout = $res['data']['attributes']['checkout_url'] ?? null;
            if ($checkout) {
                Payment::setReference((int)$a['pid'], $res['data']['id']);
                header('Location: ' . $checkout); exit;
            }
            $error = $res['errors'][0]['detail'] ?? 'Could not reach PayMongo. Check your internet connection and secret key.';
        }
        $this->view('payment/pay', compact('a', 'error'));
    }

    // PayMongo sends the customer back here after checkout; we verify with PayMongo before marking paid.
    public function callback(): void {
        $u = $this->requireLogin('user');
        $a = Payment::detail((int)($_GET['appt'] ?? 0), $u['id']);
        $ok = false;
        if ($a && $a['reference_no'] && PAYMONGO_SECRET !== '') {
            $r = $this->paymongo('GET', 'checkout_sessions/' . rawurlencode($a['reference_no']));
            $pay = $r['data']['attributes']['payments'][0]['attributes'] ?? null;
            if ($pay && ($pay['status'] ?? '') === 'paid') {
                $ok = true;
                Payment::markPaid((int)$a['pid'], $pay['source']['type'] ?? 'online');
            }
        }
        $this->flash($ok ? 'Payment received. The clinic will confirm your appointment.' : 'We could not confirm your payment yet. If you were charged, contact the clinic.');
        $this->redirect('appointment/index');
    }

    private function paymongo(string $method, string $path, ?array $body = null): array {
        $ch = curl_init('https://api.paymongo.com/v1/' . $path);
        $opts = [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Authorization: Basic ' . base64_encode(PAYMONGO_SECRET . ':')]];
        if ($method === 'POST') { $opts[CURLOPT_POST] = true; $opts[CURLOPT_POSTFIELDS] = json_encode($body); }
        curl_setopt_array($ch, $opts);
        return json_decode((string)curl_exec($ch), true) ?: [];
    }
}
