<div class="custom-menu-item row gy-3">
    <?php foreach ($userTrainings as $training): ?>
        <?php if ($training->active === '1'): ?>
            <div class="col-12 col-lg-6">
                <div class="single-certificate p-5">
                    <div class="single-certificate__badge">
                        pliki
                    </div>
                    <img class="single-certificate__icon"
                        src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/user-certificate-icon.svg')"
                        alt="ikona certyfikatu">
                    <h2 class="single-certificate__title mt-4">
                        <?php $product = wc_get_product($training->product_id);
                        $categories_ids = $product->get_category_ids();

                        if (!empty($categories_ids)) {
                            $category = get_term_by('id', $categories_ids[0], 'product_cat');
                            echo $category->name;
                        } ?>
                    </h2>
                    <?php if ($training->material !== null): ?>
                        <?php $materials = unserialize($training->material); ?>
                        <?php foreach ($materials as $key => $material): ?>
                            <a class="single-certificate__download d-inline-block my-1" target="_blank"
                                href="/wp-content/uploads/<?php echo basename(get_attached_file($material)); ?>" download>
                                <img class="me-2 d-inline-block"
                                    src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/icon-download.svg')"
                                    alt="download icon">
                                <?php echo basename(get_attached_file($material)); ?>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <h3>MATERIAŁY VIDEO</h3>
            <div class="col-12 col-lg-6">
                <div class="single-certificate p-5">
                    <div class="single-certificate__badge">
                        pliki
                    </div>
                    <img class="single-certificate__icon"
                         src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/user-certificate-icon.svg')"
                         alt="ikona certyfikatu">
                    <h2 class="single-certificate__title mt-4">
                        <?php $product = wc_get_product($training->product_id);
                        $categories_ids = $product->get_category_ids();

                        if (!empty($categories_ids)) {
                            $category = get_term_by('id', $categories_ids[0], 'product_cat');
                            echo $category->name;
                        } ?>
                    </h2>
                    <?php if ($trainingVideoMaterials): ?>
                        <?php foreach ($trainingVideoMaterials as $key => $material): ?>
                            <?php if($expireDate > $now): ?>
                                <a class="single-certificate__download d-inline-block my-1" target="_blank"
                                   href="/wp-content/uploads/<?php echo basename(get_attached_file($material->material)); ?>" download>
                                    <img class="me-2 d-inline-block"
                                         src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/icon-download.svg')"
                                         alt="download icon">
                                    <?php echo basename(get_attached_file($material->material)); ?>
                                </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>