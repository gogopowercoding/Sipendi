<?php
$lawanChat = $percakapan
    ? ($role === 'pemohon' ? $percakapan['hakim_nama'] : $percakapan['pemohon_nama'])
    : '';
?>
<section class="secretariat-hero">
    <div class="secretariat-hero-copy">
        <p class="secretariat-eyebrow">Komunikasi pengajuan</p>
        <h1><?= $role === 'pemohon' ? 'Chat Hakim' : 'Chat Pemohon' ?></h1>
        <p>Gunakan percakapan ini untuk berkoordinasi terkait pengajuan. Percakapan hanya dapat diakses oleh pemohon dan hakim yang ditugaskan.</p>
    </div>
    <div class="secretariat-hero-visual" aria-hidden="true">
        <div class="secretariat-hero-seal"><?= ui_icon('mail') ?></div>
        <div class="secretariat-hero-caption"><span>Pengadilan Negeri Yogyakarta</span><small>SIPENDI</small></div>
    </div>
</section>

<div class="chat-layout">
    <aside class="secretariat-panel chat-conversations" aria-label="Daftar percakapan">
        <div class="secretariat-panel-heading">
            <div><p class="secretariat-eyebrow">Daftar percakapan</p><h2>Pengajuan</h2></div>
            <span class="secretariat-count"><?= number_format(count($percakapanList)) ?></span>
        </div>
        <?php if ($percakapanList): ?>
            <nav class="chat-conversation-list" aria-label="Pilih percakapan">
                <?php foreach ($percakapanList as $item): ?>
                    <?php
                    $isSelected = $percakapan
                        && (int) $percakapan['pengajuan_id'] === (int) $item['pengajuan_id']
                        && (int) $percakapan['hakim_id'] === (int) $item['hakim_id'];
                    $namaLawan = $role === 'pemohon' ? $item['hakim_nama'] : $item['pemohon_nama'];
                    ?>
                    <a class="chat-conversation<?= $isSelected ? ' is-selected' : '' ?>"
                       href="index.php?page=chat-hakim&amp;pengajuan_id=<?= (int) $item['pengajuan_id'] ?>&amp;hakim_id=<?= (int) $item['hakim_id'] ?>"
                       <?= $isSelected ? 'aria-current="page"' : '' ?>>
                        <strong><?= e($namaLawan) ?></strong>
                        <span><?= e($item['nomor_pengajuan']) ?> · <?= e(JENIS_LABEL[$item['jenis']] ?? $item['jenis']) ?></span>
                        <small><?= e($item['judul']) ?></small>
                        <small class="chat-last-message"><?= e($item['pesan_terakhir'] ?: 'Belum ada pesan') ?></small>
                    </a>
                <?php endforeach; ?>
            </nav>
        <?php else: ?>
            <p class="secretariat-empty">Belum ada percakapan. Chat tersedia setelah hakim ditugaskan pada pengajuan Anda.</p>
        <?php endif; ?>
    </aside>

    <section class="secretariat-panel chat-thread" aria-label="Isi percakapan">
        <?php if ($percakapan): ?>
            <div class="secretariat-panel-heading chat-thread-heading">
                <div>
                    <p class="secretariat-eyebrow"><?= e($percakapan['nomor_pengajuan']) ?> · <?= e(JENIS_LABEL[$percakapan['jenis']] ?? $percakapan['jenis']) ?></p>
                    <h2><?= e($lawanChat) ?></h2>
                    <small><?= e($percakapan['judul']) ?></small>
                </div>
                <span class="secretariat-count"><?= e(str_replace(',', ' / ', $percakapan['peran'])) ?></span>
            </div>

            <div class="chat-messages" role="log" aria-live="polite" aria-label="Pesan percakapan">
                <?php if ($pesan): ?>
                    <?php foreach ($pesan as $item): ?>
                        <?php
                        $isMine = (int) ($item['pengirim_user_id'] ?? 0) === Auth::id();
                        $namaPengirim = $isMine ? 'Anda' : $lawanChat;
                        ?>
                        <article class="chat-message<?= $isMine ? ' is-mine' : '' ?>">
                            <strong><?= e($namaPengirim) ?></strong>
                            <p><?= nl2br(e($item['isi'])) ?></p>
                            <small><?= e(tgl($item['created_at'])) ?> · <?= e(date('H:i', strtotime($item['created_at']))) ?></small>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="secretariat-empty">Belum ada pesan. Mulai percakapan dengan mengirim pesan di bawah.</p>
                <?php endif; ?>
            </div>

            <form class="chat-compose" method="post" action="index.php?page=chat-hakim&amp;pengajuan_id=<?= (int) $percakapan['pengajuan_id'] ?>&amp;hakim_id=<?= (int) $percakapan['hakim_id'] ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="pengajuan_id" value="<?= (int) $percakapan['pengajuan_id'] ?>">
                <input type="hidden" name="hakim_id" value="<?= (int) $percakapan['hakim_id'] ?>">
                <label for="chat-message">Pesan</label>
                <textarea id="chat-message" name="isi" rows="3" maxlength="4000" required placeholder="Tulis pesan terkait pengajuan ini..."></textarea>
                <div class="chat-compose-actions">
                    <small>Maksimal 4.000 karakter.</small>
                    <button class="secretariat-button" type="submit">Kirim pesan</button>
                </div>
            </form>
        <?php else: ?>
            <div class="chat-empty-state">
                <span><?= ui_icon('mail') ?></span>
                <h2>Pilih percakapan</h2>
                <p>Pilih pengajuan dari daftar untuk melihat dan mengirim pesan kepada hakim yang ditugaskan.</p>
            </div>
        <?php endif; ?>
    </section>
</div>
