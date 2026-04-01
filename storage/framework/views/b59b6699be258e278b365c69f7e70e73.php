<h2>Peminjaman Saya</h2>
<a href="/peminjam">Kembali</a>

<table border="1">
<tr>
    <th>Alat</th>
    <th>Tanggal</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr>
    <td><?php echo e($d->alat->nama_alat); ?></td>
    <td><?php echo e($d->tanggal_pinjam); ?></td>
    <td><?php echo e($d->status); ?></td>
    <td>Coming Soon</td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table><?php /**PATH C:\Users\ASUS\Desktop\Latihan_UKK\peminjaman-alat\resources\views/peminjam/index.blade.php ENDPATH**/ ?>