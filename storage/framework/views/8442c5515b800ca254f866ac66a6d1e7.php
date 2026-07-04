<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Product</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        h3 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .image-cell {
            width: 80px;
            text-align: center;
        }
        img {
            max-width: 60px;
            max-height: 60px;
            object-fit: cover;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
    <h3>DATA PRODUCT</h3>
    <table>
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="20%">Nama Product</th>
                <th width="15%" class="text-center">Gambar</th>
                <th width="40%">Deskripsi</th>
                <th width="20%" class="text-right">Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $product; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td class="text-center"><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($p->name); ?></td>
                <td class="text-center">
                    <?php if($p->image): ?>
                        <?php
                            $imagePath = storage_path('app/public/' . $p->image);
                        ?>
                        <?php if(file_exists($imagePath)): ?>
                            <img src="data:image/png;base64,<?php echo e(base64_encode(file_get_contents($imagePath))); ?>" alt="<?php echo e($p->name); ?>">
                        <?php else: ?>
                            <span style="color: #999;">No Image</span>
                        <?php endif; ?>
                    <?php else: ?>
                        <span style="color: #999;">No Image</span>
                    <?php endif; ?>
                </td>
                <td><?php echo e($p->descriptions); ?></td>
                <td class="text-right">Rp <?php echo e(number_format($p->price, 0, ',', '.')); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="5" class="text-center">Tidak ada data product</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

    <div style="margin-top: 30px; font-size: 10px; text-align: center;">
        <hr>
        Dicetak pada: <?php echo e(date('d-m-Y H:i:s')); ?>

    </div>
</body>
</html>
   <?php /**PATH C:\laragon\www\latihan_nazwa\resources\views/product/cetak.blade.php ENDPATH**/ ?>