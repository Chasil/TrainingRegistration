<?php

function display_training($training)
{
    $product = wc_get_product($training->product_id);
    $image_id = $product->get_image_id();
    $image_src_array = wp_get_attachment_image_src($image_id, 'full');
    $image_url = $image_src_array[0];
    $categories_ids = $product->get_category_ids();
    $category_name = '';

    if (!empty($categories_ids)) {
        $category = get_term_by('id', $categories_ids[0], 'product_cat');
        $category_name = $category->name;
    }

    $date_start = get_field('dane_szkolenia_data_rozpoczecia', $training->product_id);
    $date_end = get_field('dane_szkolenia_data_zakonczenia', $training->product_id);
    ?>

    <div class="single-training p-4">
        <div class="row">

            <div class="col-md-6">
                <img src="<?php echo $image_url; ?>" alt="zdjecie kursu">
            </div>
            <div class="col-md-6">
                <div class="single-training__title">
                    <a href="<?php echo get_permalink($training->product_id); ?>" target="_blank">
                        <?php echo $category_name; ?>
                    </a>
                </div>
                <div class="date">
                    <?php echo $date_start; ?> -
                    <?php echo $date_end; ?>
                </div>
                <?php if (!is_null($training->zoom)): ?>
                    <a class="single-training___join"
                        href="<?php echo esc_url($training->zoom); ?>join?prefer=1&un=<?php echo urlencode($training->username); ?>"
                        target="_blank">Dołącz do spotkania</a>
                <?php else: ?>
                    <a href="#" onclick="return false;" disabled="disabled" style="opacity: 0.5; pointer-events: none;">Dołącz
                        do spotkania</a>
                <?php endif; ?>
            </div>

        </div>
    </div>


    <?php
}
?>
<div class="my-trainings">
    <div class="custom-menu-item">
        <h3>Bieżące szkolenia [aktywne]</h3>
        <p class="mb-4">Consectetur id ipsum neque sit scelerisque quisque varius.</p>

        <?php foreach ($userTrainings as $training): ?>
            <?php if ($training->active): ?>
                <?php display_training($training); ?>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>

    <h3 class="mt-4">Minione i nadchodzące [nieaktywne]</h3>
    <p class="mb-4">Consectetur id ipsum neque sit scelerisque quisque varius.</p>

    <?php foreach ($userTrainings as $training): ?>
        <?php if ($training->active == 0): ?>
            <?php display_training($training); ?>
        <?php endif; ?>
    <?php endforeach; ?>
</div>