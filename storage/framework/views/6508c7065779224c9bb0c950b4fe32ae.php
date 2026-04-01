<h2>Approval Peminjaman</h2>
<a href="/petugas">Kembali</a>

<table border="1">
    <tr>
        <th>User</th>
        <th>Alat</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <tr>
        <td><?php echo e($d->user->name); ?></td>
        <td><?php echo e($d->alat->nama_alat); ?></td>
        <td><?php echo e($d->status); ?></td>
        <td>
            <a href="/petugas/approve/<?php echo e($d->id); ?>">Setujui</a>
            <a href="/petugas/tolak/<?php echo e($d->id); ?>">Tolak</a>
        </td>
    </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table><?php /**PATH C:\Users\ASUS\Desktop\Latihan_UKK\peminjaman-alat\resources\views/petugas/peminjaman.blade.php ENDPATH**/ ?>