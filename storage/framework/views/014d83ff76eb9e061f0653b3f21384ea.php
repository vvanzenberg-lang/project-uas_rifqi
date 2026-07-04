
<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Data Product</h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <h3 class="text-xl font-bold mb-4">Data Product</h3>

                    
                    <div class="flex justify-end mb-4 gap-3 mr-6">
                        <a href="<?php echo e(route('product.create')); ?>"
                           class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white text-base font-medium px-5 py-2 rounded-md shadow">
                            <span class="text-white font-bold text-xl mr-2">+</span>
                            Tambah Product
                        </a>

                        <a href="<?php echo e(route('product.cetakPdf')); ?>"
                           class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white text-base font-medium px-4 py-2 rounded-md shadow">
                            <i class="bi bi-printer-fill mr-2"></i>
                            Cetak PDF
                        </a>
                    </div>

                    
                    <?php if(session('success')): ?>
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>

                    
                    <table class="w-full border border-gray-200 text-sm text-left">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-2 border text-center">No</th>
                                <th class="p-2 border">Nama</th>
                                <th class="p-2 border text-center">Gambar</th>
                                <th class="p-2 border">Deskripsi</th>
                                <th class="p-2 border">Harga</th>
                                <th class="p-2 border text-center">Stock</th>
                                <th class="p-2 border text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $product; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-gray-50">
                                <td class="p-2 border text-center"><?php echo e($loop->iteration); ?></td>
                                <td class="p-2 border"><?php echo e($row->name); ?></td>
                                <td class="p-2 border text-center">
                                    <?php if($row->image): ?>
                                        <img src="<?php echo e(asset('storage/' . $row->image)); ?>" width="60" class="rounded shadow mx-auto">
                                    <?php else: ?>
                                        <span class="text-gray-400 text-xs">No Image</span>
                                    <?php endif; ?>
                                </td>
                                <td class="p-2 border"><?php echo e($row->descriptions); ?></td>
                                <td class="p-2 border">Rp <?php echo e(number_format($row->price, 0, ',', '.')); ?></td>
                                <td class="p-2 border text-center"><?php echo e($row->stock ?? '0'); ?></td>
                                
                                <td class="p-2 border text-center">
                                    <div class="flex justify-center items-center gap-1">
                                        <a href="<?php echo e(route('product.show', $row->id)); ?>" 
                                           class="bg-gray-500 hover:bg-gray-600 text-white px-2 py-1 rounded text-xs transition duration-200">
                                            Lihat
                                        </a>
                                        <a href="<?php echo e(route('product.edit', $row->id)); ?>" 
                                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded text-xs transition duration-200">
                                            Edit
                                        </a>
                                        <form action="<?php echo e(route('product.destroy', $row->id)); ?>" method="POST" class="inline">
                                            <?php echo csrf_field(); ?> 
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" 
                                                    class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs transition duration-200" 
                                                    onclick="return confirm('Hapus produk ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="text-center p-4 text-gray-500">Data kosong.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\laragon\www\latihan_nazwa\resources\views/product/index.blade.php ENDPATH**/ ?>