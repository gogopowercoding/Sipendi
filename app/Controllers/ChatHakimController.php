<?php
declare(strict_types=1);

final class ChatHakimController
{
    public function index(): void
    {
        Auth::require('pemohon', 'hakim');
        $role = (string) Auth::role();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            $pengajuanId = filter_var($_POST['pengajuan_id'] ?? null, FILTER_VALIDATE_INT);
            $hakimId = filter_var($_POST['hakim_id'] ?? null, FILTER_VALIDATE_INT);

            try {
                if ($pengajuanId === false || $pengajuanId < 1 || $hakimId === false || $hakimId < 1) {
                    throw new DomainException('Percakapan tidak valid.');
                }
                ChatHakimModel::kirimPesan(
                    $pengajuanId,
                    $hakimId,
                    Auth::id(),
                    $role,
                    (string) ($_POST['isi'] ?? '')
                );
                flash('Pesan berhasil dikirim.');
            } catch (DomainException | InvalidArgumentException $e) {
                flash($e->getMessage(), 'error');
            }

            redirect('chat-hakim', $pengajuanId !== false && $pengajuanId > 0 && $hakimId !== false && $hakimId > 0
                ? ['pengajuan_id' => $pengajuanId, 'hakim_id' => $hakimId]
                : []);
        }

        $percakapanList = ChatHakimModel::percakapan(Auth::id(), $role);
        $hasSelection = array_key_exists('pengajuan_id', $_GET) || array_key_exists('hakim_id', $_GET);
        $percakapan = null;
        $pesan = [];

        if ($hasSelection) {
            $pengajuanId = filter_var($_GET['pengajuan_id'] ?? null, FILTER_VALIDATE_INT);
            $hakimId = filter_var($_GET['hakim_id'] ?? null, FILTER_VALIDATE_INT);
            if ($pengajuanId === false || $pengajuanId < 1 || $hakimId === false || $hakimId < 1) {
                http_response_code(404);
                View::render('errors/404', ['title' => 'Percakapan tidak ditemukan']);
                return;
            }
            $percakapan = ChatHakimModel::detail($pengajuanId, $hakimId, Auth::id(), $role);
            if (!$percakapan) {
                http_response_code(404);
                View::render('errors/404', ['title' => 'Percakapan tidak ditemukan']);
                return;
            }
        } elseif ($percakapanList) {
            $percakapan = ChatHakimModel::detail(
                (int) $percakapanList[0]['pengajuan_id'],
                (int) $percakapanList[0]['hakim_id'],
                Auth::id(),
                $role
            );
        }

        if ($percakapan) {
            $pesan = ChatHakimModel::pesan(
                (int) $percakapan['pengajuan_id'],
                (int) $percakapan['hakim_id'],
                Auth::id(),
                $role
            );
        }

        View::render('roles/chat-hakim', [
            'title' => $role === 'pemohon' ? 'Chat Hakim' : 'Chat Pemohon',
            'role' => $role,
            'percakapanList' => $percakapanList,
            'percakapan' => $percakapan,
            'pesan' => $pesan,
            'jenisPengajuanPemohon' => $role === 'pemohon'
                ? DashboardModel::jenisPengajuanPemohon(Auth::id())
                : [],
        ]);
    }
}
