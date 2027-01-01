<?php $__env->startSection('content'); ?>
<form method="POST" action="<?php echo e(route('register')); ?>" class="max-w-md mx-auto bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8 space-y-4">
    <?php echo csrf_field(); ?>
    <h3 class="text-2xl font-bold text-slate-900">Register</h3>

    <div>
        <input name="name" value="<?php echo e(old('name')); ?>"
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:border-teal-600"
               placeholder="Name" required>
    </div>

    <div>
        <input type="email" name="email" value="<?php echo e(old('email')); ?>"
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:border-teal-600"
               placeholder="Email" required>
    </div>

    <div>
        <input type="password" name="password"
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:border-teal-600"
               placeholder="Password (min 8)" required>
    </div>

    <div>
        <input type="password" name="password_confirmation"
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:border-teal-600"
               placeholder="Confirm password" required>
    </div>

    <button class="w-full bg-teal-700 hover:bg-teal-800 text-white font-semibold py-2.5 px-4 rounded-lg transition cursor-pointer">
        Register
    </button>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/neel6/Work/Internship/project/marketplace/resources/views/auth/register.blade.php ENDPATH**/ ?>