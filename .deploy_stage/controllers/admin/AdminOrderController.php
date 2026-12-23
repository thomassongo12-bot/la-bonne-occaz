<?php
require_once ROOT_PATH . '/controllers/admin/AdminBaseController.php';

class AdminOrderController extends AdminBaseController {

    private Order $model;
    public function __construct() { parent::__construct(); $this->model = new Order(); }

    public function index($param = null): void {
        $page   = max(1, (int)($_GET['page'] ?? 1));
        $status = $_GET['status'] ?? '';
        $total  = $this->model->countAll($status);

        $this->renderAdmin('orders/list', [
            'title'  => 'Commandes',
            'items'  => $this->model->getAll($page, ADMIN_PER_PAGE, $status),
            'total'  => $total,
            'page'   => $page,
            'pages'  => (int)ceil($total / ADMIN_PER_PAGE),
            'status' => $status,
            'flash'  => $this->getFlash(),
        ]);
    }

    public function view($id = null): void {
        $item = $this->model->getById((int)$id);
        if (!$item) { $this->redirect('/admin/commandes'); return; }
        // Marquer comme "en cours" si encore nouveau
        if ($item['status'] === 'new') $this->model->updateStatus((int)$id, 'processing');
        $this->renderAdmin('orders/view', [
            'title' => 'Commande #' . $id,
            'item'  => $item,
            'csrf'  => $this->csrfToken(),
            'flash' => $this->getFlash(),
        ]);
    }

    public function updateStatus($id = null): void {
        if (!$this->isPost()) { $this->redirect('/admin/commandes'); return; }
        $status = $this->sanitize($_POST['status']     ?? '');
        $note   = $this->sanitize($_POST['admin_note'] ?? '');
        $this->model->updateStatus((int)$id, $status, $note);
        $this->flashMessage('success', 'Statut mis à jour.');
        $this->redirect('/admin/commandes/view/' . $id);
    }
}
