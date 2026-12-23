<?php
require_once ROOT_PATH . '/controllers/BaseController.php';

class OrderController extends BaseController {

    public function submit($slug = null): void {
        if (!$this->isPost()) {
            $this->json(['success' => false, 'message' => 'Méthode non autorisée.'], 405);
        }
        if (!$this->verifyCsrf()) {
            $this->json(['success' => false, 'message' => 'Token de sécurité invalide.'], 403);
        }

        $vehicleModel = new Vehicle();
        $vehicle      = $slug ? $vehicleModel->getBySlug($slug) : null;

        if (!$vehicle || $vehicle['status'] !== 'available') {
            $this->json(['success' => false, 'message' => 'Ce véhicule n\'est plus disponible.'], 404);
        }

        // Validation
        $fn    = $this->sanitize($_POST['first_name'] ?? '');
        $ln    = $this->sanitize($_POST['last_name']  ?? '');
        $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        $phone = $this->sanitize($_POST['phone']      ?? '');
        $msg   = $this->sanitize($_POST['message']    ?? '');

        $errors = [];
        if (!$fn)    $errors[] = 'Le prénom est requis.';
        if (!$ln)    $errors[] = 'Le nom est requis.';
        if (!$email) $errors[] = 'Adresse e-mail invalide.';
        if (!$phone) $errors[] = 'Le téléphone est requis.';

        if ($errors) {
            $this->json(['success' => false, 'message' => implode(' ', $errors)], 422);
        }

        // Enregistrement
        $model = new Order();
        $id    = $model->create([
            'vehicle_id' => $vehicle['id'],
            'first_name' => $fn,
            'last_name'  => $ln,
            'email'      => $email,
            'phone'      => $phone,
            'message'    => $msg,
        ]);

        // Emails
        $brand = ($vehicle['brand_name'] ?? '') . ' ' . $vehicle['model'];

        $htmlAdmin = Mailer::orderAdmin($vehicle, $id, [
            'first_name' => $fn, 'last_name' => $ln,
            'email' => $email, 'phone' => $phone, 'message' => $msg,
        ]);
        Mailer::send(cfg_email(), "Commande #{$id} — {$brand}", $htmlAdmin, $email);

        $htmlClient = Mailer::orderClient($vehicle, $fn);
        Mailer::send($email, "Votre demande de commande — Centre de l'Occaz", $htmlClient, cfg_email());

        // Notification push admin
        OneSignalNotifier::send(
            "🛒 Nouvelle commande #{$id}",
            "{$brand} — {$fn} {$ln}",
            '/admin/commandes/view/' . $id
        );

        $this->json(['success' => true, 'message' => 'Votre demande a bien été enregistrée. Nous vous contacterons rapidement.']);
    }
}
