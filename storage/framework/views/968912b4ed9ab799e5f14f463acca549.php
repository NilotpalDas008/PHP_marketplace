<?php $__env->startSection('content'); ?>
<?php if(! $city && ! $category): ?>
    <div class="bg-gradient-to-r from-teal-700 to-teal-500 text-white rounded-2xl p-6 sm:p-10 mb-8 shadow-sm">
        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight">Buy, sell and find services</h1>
        <p class="mt-2 mb-5 text-teal-50 text-base sm:text-lg">Browse listings near you or post your own for free.</p>
        <a class="inline-block bg-amber-400 hover:bg-amber-300 text-slate-900 font-semibold px-5 py-2.5 rounded-lg transition shadow-sm"
           href="<?php echo e(route('listings.create')); ?>">Post a listing</a>
    </div>
<?php endif; ?>

<h3 class="text-2xl font-bold text-slate-900 mb-4">
    <?php echo e($category?->name ?? 'All listings'); ?><?php echo e($city ? ' in '.$city->name : ''); ?>

</h3>

<div class="flex flex-wrap items-center gap-2 mb-3">
    <strong class="text-sm font-semibold text-slate-700 mr-1">City:</strong>
    <a class="px-3 py-1.5 rounded-lg text-xs font-medium border transition <?php echo e(! $city ? 'bg-teal-700 text-white border-teal-700' : 'border-teal-700 text-teal-700 hover:bg-teal-700 hover:text-white'); ?>"
       href="<?php echo e($category ? route('category', $category->slug) : route('home')); ?>">All</a>
    <?php $__currentLoopData = $cities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a class="px-3 py-1.5 rounded-lg text-xs font-medium border transition <?php echo e($city?->id === $c->id ? 'bg-teal-700 text-white border-teal-700' : 'border-teal-700 text-teal-700 hover:bg-teal-700 hover:text-white'); ?>"
           href="<?php echo e($category ? route('city.category', [$c->slug, $category->slug]) : route('city', $c->slug)); ?>"><?php echo e($c->name); ?></a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="flex flex-wrap items-center gap-2 mb-6">
    <strong class="text-sm font-semibold text-slate-700 mr-1">Category:</strong>
    <a class="px-3 py-1.5 rounded-lg text-xs font-medium border transition <?php echo e(! $category ? 'bg-teal-700 text-white border-teal-700' : 'border-teal-700 text-teal-700 hover:bg-teal-700 hover:text-white'); ?>"
       href="<?php echo e($city ? route('city', $city->slug) : route('home')); ?>">All</a>
    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a class="px-3 py-1.5 rounded-lg text-xs font-medium border transition <?php echo e($category?->id === $c->id ? 'bg-teal-700 text-white border-teal-700' : 'border-teal-700 text-teal-700 hover:bg-teal-700 hover:text-white'); ?>"
           href="<?php echo e($city ? route('city.category', [$city->slug, $c->slug]) : route('category', $c->slug)); ?>"><?php echo e($c->name); ?></a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php $__empty_1 = true; $__currentLoopData = $listings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition duration-200 flex flex-col justify-between p-5 break-words">
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                    <?php echo e(ucfirst($listing->type)); ?>

                </span>
                <h5 class="mt-3 text-lg font-bold text-slate-900 leading-snug"><?php echo e($listing->name); ?></h5>
                <p class="mt-1 text-xl font-bold text-teal-700">₹<?php echo e(number_format($listing->price, 2)); ?></p>
                <p class="mt-2 text-sm text-slate-500"><?php echo e($listing->category->name); ?> · <?php echo e($listing->area->name); ?>, <?php echo e($listing->city->name); ?></p>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100">
                <a href="<?php echo e(route('listings.show', $listing)); ?>"
                   class="inline-block px-3.5 py-2 rounded-lg text-sm font-medium bg-teal-700 hover:bg-teal-800 text-white transition">
                    View details
                </a>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="col-span-full text-slate-500 py-8 text-center">No listings found.</p>
    <?php endif; ?>
</div>

<div class="flex items-center justify-between mt-8">
    <span>
        <?php if($listings->previousPageUrl()): ?>
            <a href="<?php echo e($listings->previousPageUrl()); ?>"
               class="inline-block px-4 py-2 rounded-lg text-sm font-medium bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition">
                ← Previous
            </a>
        <?php endif; ?>
    </span>
    <span>
        <?php if($listings->nextPageUrl()): ?>
            <a href="<?php echo e($listings->nextPageUrl()); ?>"
               class="inline-block px-4 py-2 rounded-lg text-sm font-medium bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition">
                Next →
            </a>
        <?php endif; ?>
    </span>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/neel6/Work/Internship/project/marketplace/resources/views/listings/index.blade.php ENDPATH**/ ?>