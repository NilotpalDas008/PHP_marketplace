<?php $__env->startSection('content'); ?>
<form method="POST" class="max-w-2xl mx-auto bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8 space-y-4"
      action="<?php echo e($listing->exists ? route('listings.update', $listing) : route('listings.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if($listing->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
    <h3 class="text-2xl font-bold text-slate-900"><?php echo e($listing->exists ? 'Edit' : 'Add'); ?> listing</h3>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Listing type</label>
        <select name="type" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:border-teal-600" required>
            <option value="product" <?php if(old('type', $listing->type) == 'product'): echo 'selected'; endif; ?>>Product</option>
            <option value="service" <?php if(old('type', $listing->type) == 'service'): echo 'selected'; endif; ?>>Service</option>
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Name</label>
        <input name="name" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:border-teal-600"
               value="<?php echo e(old('name', $listing->name)); ?>" required>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Description</label>
        <textarea name="description" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:border-teal-600"
                  rows="4" required><?php echo e(old('description', $listing->description)); ?></textarea>
    </div>

    <?php $__currentLoopData = [
        ['category_id', 'Category', $categories, null],
        ['subcategory_id', 'Subcategory', $subcategories, 'category_id'],
        ['country_id', 'Country', $countries, null],
        ['state_id', 'State', $states, 'country_id'],
        ['city_id', 'City', $cities, 'state_id'],
        ['area_id', 'Area', $areas, 'city_id'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$field, $label, $options, $parent]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1"><?php echo e($label); ?></label>
            <select name="<?php echo e($field); ?>" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:border-teal-600"
                    data-parent="<?php echo e($parent); ?>" required>
                <option value="">Select <?php echo e(strtolower($label)); ?></option>
                <?php $__currentLoopData = $options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($option->id); ?>" data-of="<?php echo e($parent ? $option->$parent : ''); ?>"
                        <?php if(old($field, $listing->$field) == $option->id): echo 'selected'; endif; ?>><?php echo e($option->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Price (₹)</label>
        <input type="number" name="price" min="0" step="0.01"
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:border-teal-600"
               value="<?php echo e(old('price', $listing->price)); ?>" required>
    </div>

    <button class="w-full bg-teal-700 hover:bg-teal-800 text-white font-semibold py-2.5 px-4 rounded-lg transition cursor-pointer">
        Save
    </button>
</form>

<script>

document.querySelectorAll('select[data-parent]').forEach(child => {
    if (!child.dataset.parent) return;
    const parent = document.querySelector(`select[name="${child.dataset.parent}"]`);
    const all = [...child.options].slice(1);
    const refresh = () => {
        const current = child.value;
        all.forEach(o => o.remove());
        all.filter(o => o.dataset.of === parent.value).forEach(o => child.add(o));
        child.value = [...child.options].some(o => o.value === current) ? current : '';
        child.dispatchEvent(new Event('change'));
    };
    parent.addEventListener('change', refresh);
    refresh();
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/neel6/Work/Internship/project/marketplace/resources/views/listings/form.blade.php ENDPATH**/ ?>