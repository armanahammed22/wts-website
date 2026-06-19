<?php use App\Core\View; ?>

<section class="section">
    <div class="container">
        <h1 class="section-title mb-4">PC Builder</h1>
        <div class="row g-4">
            <div class="col-lg-8">
                <?php
                $componentLabels = [
                    'cpu' => 'Processor (CPU)', 'motherboard' => 'Motherboard', 'ram' => 'RAM',
                    'gpu' => 'Graphics Card', 'storage' => 'Storage', 'psu' => 'Power Supply',
                    'casing' => 'Casing', 'cooler' => 'CPU Cooler', 'monitor' => 'Monitor', 'other' => 'Other'
                ];
                foreach ($componentLabels as $key => $label):
                    $items = $components[$key] ?? [];
                ?>
                <div class="pc-builder-component">
                    <h6><?= $label ?></h6>
                    <select class="form-select pc-component-select" data-category="<?= $key ?>">
                        <option value="">Select <?= $label ?></option>
                        <?php foreach ($items as $item): ?>
                        <option value="<?= $item['product_id'] ?>" data-price="<?= $item['sale_price'] ?: $item['price'] ?>" data-name="<?= View::escape($item['name']) ?>">
                            <?= View::escape($item['name']) ?> - <?= View::formatPrice($item['sale_price'] ?: $item['price']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="col-lg-4">
                <div class="pc-builder-summary">
                    <h5>Build Summary</h5>
                    <div id="buildComponents"></div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total:</span>
                        <span id="buildTotal">৳0</span>
                    </div>
                    <button class="btn btn-accent w-100 mt-3" id="addBuildToCart">Add All to Cart</button>
                    <button class="btn btn-outline-accent w-100 mt-2" id="saveBuild">Save Build</button>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.querySelectorAll('.pc-component-select').forEach(select => {
    select.addEventListener('change', updateBuild);
});

function updateBuild() {
    let total = 0, html = '';
    document.querySelectorAll('.pc-component-select').forEach(select => {
        const opt = select.selectedOptions[0];
        if (opt.value) {
            const price = parseFloat(opt.dataset.price);
            total += price;
            html += `<div class="d-flex justify-content-between small mb-1"><span>${opt.dataset.name}</span><span>৳${price.toLocaleString()}</span></div>`;
        }
    });
    document.getElementById('buildComponents').innerHTML = html || '<p class="text-muted small">Select components to build your PC</p>';
    document.getElementById('buildTotal').textContent = '৳' + total.toLocaleString();
}
</script>
