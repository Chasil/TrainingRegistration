<div class="custom-menu-item">
    <div class="row gy-3">
        <?php foreach ($userTrainings as $training): ?>
            <?php if (!empty($certificates)): ?>
                <?php foreach($certificates as $certificate): ?>
                    <?php if ($training->product_id === trim($certificate['training_id'])): ?>

                        <div class="col-12 col-lg-6">
                            <div class="single-certificate p-5">
                                <div class="single-certificate__badge">
                                    certyfikat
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
                                <!-- <?php echo $training->certificate_description; ?> -->
                                <a class="single-certificate__download" target="_blank"
                                    href="/wp-content/uploads/<?php echo $certificate['name']; ?>"
                                    download><img class="me-2 d-inline-block"
                                        src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/icon-download.svg')"
                                        alt="download icon">Pobierz certyfikat</a>
                                <?php echo $data_rozpoczecia = get_field('dane_szkolenia_data_rozpoczecia', $training->product_id); ?>
                                <?php echo $data_rozpoczecia = get_field('dane_szkolenia_data_zakonczenia', $training->product_id); ?>

                            </div>
                        </div>


                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>