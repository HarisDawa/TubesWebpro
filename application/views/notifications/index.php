<div class="max-w-[760px] mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl md:text-3xl font-extrabold text-gray-950 tracking-tight">Notifikasi</h1>
        <p class="text-sm text-gray-500 mt-1">Pembaruan status laporan dan kondisi jalan.</p>
    </div>

    <?php if(!empty($notifications)): ?>
    <div class="space-y-3">
        <?php foreach($notifications as $notification): ?>
        <?php $target = !empty($notification->link) ? base_url($notification->link) : '#'; ?>
        <a href="<?= $target ?>" class="block bg-white border <?= $notification->is_read ? 'border-gray-200' : 'border-green-300' ?> rounded-xl p-5 hover:border-orange-300 transition">
            <div class="flex items-start gap-4">
                <div class="w-11 h-11 rounded-full bg-green-100 text-green-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-3">
                        <h2 class="font-extrabold text-gray-950"><?= htmlspecialchars($notification->title) ?></h2>
                        <?php if(!$notification->is_read): ?>
                        <span class="w-2.5 h-2.5 rounded-full bg-green-500 flex-shrink-0 mt-1.5"></span>
                        <?php endif; ?>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed mt-1"><?= htmlspecialchars($notification->message) ?></p>
                    <p class="text-xs font-semibold text-gray-400 mt-3"><?= date('d M Y, H:i', strtotime($notification->created_at)) ?> WIB</p>
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="bg-white border border-dashed border-gray-300 rounded-xl p-12 text-center">
        <div class="w-14 h-14 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
        </div>
        <h2 class="text-lg font-extrabold text-gray-900">Belum ada notifikasi</h2>
        <p class="text-sm text-gray-500 mt-1">Pembaruan kondisi jalan akan muncul di sini.</p>
    </div>
    <?php endif; ?>
</div>
