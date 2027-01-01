<?php $__env->startSection('content'); ?>
<h3 class="text-2xl font-bold text-slate-900 mb-4">My listings</h3>
<ul class="bg-white rounded-2xl border border-slate-200 shadow-sm divide-y divide-slate-200">
    <?php $__empty_1 = true; $__currentLoopData = $listings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <li class="p-4 sm:px-6 flex flex-wrap items-center justify-between gap-3">
            <a class="text-base font-medium text-teal-700 hover:text-teal-900 hover:underline break-words"
               href="<?php echo e(route('listings.show', $listing)); ?>"><?php echo e($listing->name); ?></a>
            <div class="flex items-center gap-2">
                <a class="px-3 py-1.5 rounded-lg text-xs font-medium border border-teal-700 text-teal-700 hover:bg-teal-700 hover:text-white transition"
                   href="<?php echo e(route('listings.edit', $listing)); ?>">Edit</a>
                <form method="POST" action="<?php echo e(route('listings.destroy', $listing)); ?>" onsubmit="return confirm('Delete this listing?')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button class="px-3 py-1.5 rounded-lg text-xs font-medium bg-red-600 hover:bg-red-700 text-white transition cursor-pointer">
                        Delete
                    </button>
                </form>
            </div>
        </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <li class="p-6 text-slate-500 text-center">You have no listings yet.</li>
    <?php endif; ?>
</ul>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/neel6/Work/Internship/project/marketplace/resources/views/listings/mine.blade.php ENDPATH**/ ?>