<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; background: #f6f7f9; }</style>
</head>
<body class="text-gray-800 min-h-screen">

<header class="bg-white border-b border-gray-200">
    <div class="max-w-[1400px] mx-auto px-4 md:px-8 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-blue-600 text-white flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6h13v6M9 17H4a2 2 0 01-2-2V7a2 2 0 012-2h11l7 6M9 17a2 2 0 104 0m-4 0a2 2 0 114 0m5 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
            </div>
            <div>
                <h1 class="text-xl md:text-2xl font-extrabold text-gray-950">Dashboard Dishub</h1>
                <p class="text-xs md:text-sm text-gray-500 font-medium">Pengecekan lapangan dan tindak lanjut insiden</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <span class="hidden md:inline text-sm font-bold text-gray-600"><?= htmlspecialchars($user_nama) ?></span>
            <a href="<?= base_url('Auth/logout') ?>" class="px-4 py-2 rounded-xl bg-red-50 text-red-600 font-bold text-sm">Logout</a>
        </div>
    </div>
</header>

<main class="max-w-[1400px] mx-auto px-4 md:px-8 py-6 md:py-8">
    <?php if($this->session->flashdata('success')): ?>
    <div class="mb-5 bg-green-50 border border-green-200 text-green-700 px-5 py-3 rounded-xl font-semibold text-sm"><?= $this->session->flashdata('success') ?></div>
    <?php endif; ?>
    <?php if($this->session->flashdata('error')): ?>
    <div class="mb-5 bg-red-50 border border-red-200 text-red-700 px-5 py-3 rounded-xl font-semibold text-sm"><?= $this->session->flashdata('error') ?></div>
    <?php endif; ?>

    <section class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <p class="text-xs font-bold uppercase tracking-widest text-gray-400">Tugas Lapangan</p>
            <p class="text-3xl font-extrabold text-blue-600 mt-2"><?= count($laporan_tugas) ?></p>
        </div>
        <div class="bg-white border border-amber-200 rounded-xl p-5">
            <p class="text-xs font-bold uppercase tracking-widest text-amber-500">Menunggu Admin</p>
            <p class="text-3xl font-extrabold text-amber-600 mt-2"><?= $pending_count ?></p>
        </div>
        <div class="bg-white border border-green-200 rounded-xl p-5 col-span-2 md:col-span-1">
            <p class="text-xs font-bold uppercase tracking-widest text-green-500">Disetujui Admin</p>
            <p class="text-3xl font-extrabold text-green-600 mt-2"><?= $verified_count ?></p>
        </div>
    </section>

    <section>
        <div class="mb-5">
            <h2 class="text-xl font-extrabold text-gray-950">Insiden yang Perlu Dicek</h2>
            <p class="text-sm text-gray-500 mt-1">Unggah foto terbaru setelah pengecekan atau penanganan di lokasi.</p>
        </div>

        <?php if(!empty($laporan_tugas)): ?>
        <div class="grid xl:grid-cols-2 gap-5">
            <?php foreach($laporan_tugas as $laporan): ?>
            <?php
                $foto_laporan = (!empty($laporan->foto) && file_exists(FCPATH.$laporan->foto)) ? base_url($laporan->foto) : '';
                $check = $laporan->pengecekan_terakhir;
            ?>
            <article class="bg-white border border-gray-200 rounded-xl overflow-hidden">
                <div class="grid md:grid-cols-[220px_1fr]">
                    <div class="bg-gray-100 min-h-[200px]">
                        <?php if($foto_laporan): ?>
                        <img src="<?= $foto_laporan ?>" alt="Foto laporan pengguna" class="w-full h-full object-cover">
                        <?php else: ?>
                        <div class="h-full min-h-[200px] flex items-center justify-center text-gray-400 text-sm font-bold">Tanpa foto awal</div>
                        <?php endif; ?>
                    </div>
                    <div class="p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="font-extrabold text-gray-950"><?= htmlspecialchars($laporan->lokasi) ?></h3>
                                <p class="text-sm text-gray-500 mt-1"><?= htmlspecialchars($laporan->deskripsi) ?></p>
                            </div>
                            <span class="text-xs font-bold uppercase tracking-widest bg-blue-50 text-blue-600 border border-blue-200 px-3 py-1 rounded-full"><?= str_replace('_', ' ', $laporan->kondisi_jalan) ?></span>
                        </div>

                        <?php if($check && $check->status_verifikasi === 'pending'): ?>
                        <div class="mt-5 bg-amber-50 border border-amber-200 rounded-xl p-4 text-sm text-amber-700 font-semibold">
                            Hasil pengecekan sudah dikirim dan sedang menunggu verifikasi admin.
                        </div>
                        <?php else: ?>
                        <?= form_open_multipart('Dishub/kirim_pengecekan/'.$laporan->id, ['class' => 'mt-5 space-y-3']) ?>
                            <div>
                                <label class="text-sm font-bold text-gray-700 block mb-1.5">Foto Kondisi Terbaru</label>
                                <input type="file" name="foto_pengecekan" accept="image/*" required class="w-full text-sm bg-gray-50 border border-gray-200 rounded-xl p-2.5">
                            </div>
                            <textarea name="catatan" rows="3" required placeholder="Jelaskan hasil pengecekan atau penanganan..." class="w-full p-3 rounded-xl bg-gray-50 border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition">Kirim Hasil Pengecekan</button>
                        <?= form_close() ?>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="bg-white border border-dashed border-gray-300 rounded-xl p-12 text-center">
            <h3 class="text-lg font-extrabold text-gray-900">Tidak ada tugas pengecekan</h3>
            <p class="text-sm text-gray-500 mt-1">Semua kondisi jalan yang dilaporkan sudah dinyatakan aman.</p>
        </div>
        <?php endif; ?>
    </section>
</main>

</body>
</html>
