<h1>INFORMACJA O SZKOLENIU: <?php echo $product->get_title(); ?></h1>
<h2>Tylko Miejsca i Terminy, które posiadają chociaż jednego uczestnika</h2>

<p><a href="/wp-admin/admin.php?page=configurator">Powrót do Listy Szkoleń</a></p>

<?php if($usersManager->isAdmin()): ?>

<h3>Przypisz managerów</h3>

<form action="" method="post">
    <table class="form-table" role="presentation">
    <?php foreach($managers as $manager): ?>
        <tr>
            <th scope="row"><?php echo $manager->display_name; ?></th>
            <td>
                <label for="manager_<?php echo $manager->ID; ?>">
                    <input name="managers[<?php echo $manager->ID; ?>]" type="checkbox" id="manager_<?php echo $manager->ID; ?>" value="1"
                        <?php echo (!empty($assignedManagers && in_array($manager->ID, $assignedManagers))) ? 'checked' : ''; ?>
                    >
                </label>
            </td>
        </tr>
    <?php endforeach; ?>
    </table>

    <p class="submit"><input type="submit" name="add_manager" class="button button-primary" value="Zapisz zmiany"></p>
</form>

<?php endif; ?>

<table class="wp-list-table widefat fixed striped table-view-list toplevel_page_dashboard">
    <thead>
    <tr>
        <th scope="col" id="user_login" class="manage-column column-user_login column-primary sortable desc">
            <a href="#">
                <span>Miejsce i termin</span><span class="sorting-indicator"></span>
            </a>
        </th>
        <th scope="col" id="user_login" class="manage-column column-user_login column-primary sortable desc">
            <a href="#">
                <span>Ilość uczestników</span><span class="sorting-indicator"></span>
            </a>
        </th>
    </tr>
    </thead>

    <tbody id="the-list">

	<?php foreach ($TrainingsList as $training): ?>
        <tr>
            <td class="user_login column-user_login has-row-actions column-primary" data-colname="Name">
                <?php
                    $meta = get_post_meta($training->variant_id, 'attribute_pa_miejsce-i-termin', true);
                    $term = get_term_by('slug', $meta, 'pa_miejsce-i-termin');
                    echo $term->name;
                ?>
                <div class="row-actions">
                        <span class="details">
                            <a href="?page=training-details&amp;training-id=<?php echo $training->product_id; ?>&amp;variant-name=<?php echo $training->variant_name; ?>&amp;variant-id=<?php echo $training->variant_id; ?>">Edycja</a>
                        </span>
                </div>
            </td>
            <td class="user_login column-user_login has-row-actions column-primary" data-colname="Name">
                <?php echo $training->count; ?>
            </td>
        </tr>
	<?php endforeach;?>

    </tbody>

    <tfoot>
    <tr>
        <th scope="col" class="manage-column column-user_login column-primary sortable desc">
            <a href="#">
                <span>Miejsce i termin</span>
            </a>
        </th>
        <th scope="col" class="manage-column column-user_login column-primary sortable desc">
            <a href="#">
                <span>Ilość uczestników</span>
            </a>
        </th>
    </tfoot>

</table>