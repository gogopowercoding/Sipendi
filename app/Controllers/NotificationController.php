<?php
declare(strict_types=1);

final class NotificationController
{
    public function markRead(): void
    {
        Auth::require('pemohon', 'hukum', 'hakim', 'kesekretariatan');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        csrf_check();
        $notificationId = filter_var($_POST['notification_id'] ?? null, FILTER_VALIDATE_INT);
        if ($notificationId === false || $notificationId < 1) {
            flash('Notifikasi tidak valid.', 'error');
            $this->redirectToNotifications();
        }

        $updated = Database::run(
            'UPDATE notifikasi SET dibaca_at = NOW() WHERE id = ? AND user_id = ? AND dibaca_at IS NULL',
            [$notificationId, Auth::id()]
        );
        if ($updated === 1) {
            flash('Notifikasi ditandai sudah dibaca.');
        } elseif (!Database::one(
            'SELECT id FROM notifikasi WHERE id = ? AND user_id = ?',
            [$notificationId, Auth::id()]
        )) {
            flash('Notifikasi tidak ditemukan.', 'error');
        } else {
            flash('Notifikasi ini sudah dibaca.');
        }

        $this->redirectToNotifications();
    }

    private function redirectToNotifications(): never
    {
        if (Auth::role() === 'hakim') {
            redirect('dashboard', ['view' => 'pengingat']);
        }
        if (Auth::role() === 'kesekretariatan') {
            redirect('dashboard', ['view' => 'notifikasi']);
        }
        redirect('dashboard');
    }
}
