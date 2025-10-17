<h1>LISTA SZKOLEŃ</h1>

<h3>Powiadom wszystkich uczestników SMS-em</h3>

<form action="" method="post">

    <?php foreach ($trainings as $training): ?>
        <div class="training-list">
            <div class="single-training">
                <label for="">
                    <input type="checkbox" name="training[<?php echo $training->ID; ?>]" checked="checked"><?php echo get_the_title($training->ID); ?>
                </label>
            </div>
        </div>
    <?php endforeach; ?>

    <textarea style="width: 500px; height: 200px; overflow: scroll;" name="sms_text"></textarea>
    <p class="submit">
        <input type="submit" name="send_sms" id="submit" class="button button-primary" value="Wyślij">
    </p>
</form>

<table class="wp-list-table widefat fixed striped table-view-list toplevel_page_dashboard">
    <thead>
        <tr>
            <th scope="col" id="user_login" class="manage-column column-user_login column-primary sortable desc">
                <a href="/wp-admin/admin.php?page=dashboard&amp;orderby=name&amp;order=asc">
                    <span>Szkolenie</span><span class="sorting-indicator"></span>
                </a>
            </th>
        </tr>
    </thead>

    <tbody id="the-list">
        <?php
        // Pobieranie wszystkich kategorii produktów
        $categories = get_terms('product_cat');

        if ($categories):
            foreach ($categories as $category):

                // Wyświetlanie nazwy kategorii
                ?>
                <tr>
                    <td colspan='2'>
                        <strong>
                            <?php echo $category->name; ?>
                        </strong>
                    </td>
                </tr>
                <?php

                // Iteracja przez wszystkie szkolenia
                foreach ($trainings as $training):
                    $training_terms = wp_get_post_terms($training->ID, 'product_cat');
                    $training_category_ids = array_map(function ($term) {
                        return $term->term_id; }, $training_terms);

                    // Jeśli szkolenie należy do aktualnej kategorii, wyświetl je
                    if (in_array($category->term_id, $training_category_ids)):
                        ?>
                        <tr>
                            <td class="user_login column-user_login has-row-actions column-primary" data-colname="Name">
                                <?php echo $training->post_title; ?>
                                <div class="row-actions">
                                    <span class="details">
                                        <a href="?page=training-details&amp;training-id=<?php echo $training->ID; ?>">Edycja</a>
                                    </span>
                                </div>
                            </td>
                        </tr>
                    <?php
                    endif;

                endforeach;

            endforeach;
        endif;
        ?>
    </tbody>

    <tfoot>
        <tr>
            <th scope="col" class="manage-column column-user_login column-primary sortable desc">
                <a href="/wp-admin/admin.php?page=dashboard&amp;orderby=name&amp;order=asc">
                    <span>Szkolenie</span>
                </a>
            </th>
    </tfoot>

</table>

<form action="" method="POST">
    <p><input type="submit" name="save_csv" id="export-subs" value="Pobierz listę"></p>
</form>