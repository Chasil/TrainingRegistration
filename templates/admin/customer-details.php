<h1>Użytkownik:
    <?php echo $userDetails->username; ?>
</h1>

<?php print_r($userDetails2); ?>

<p><a href="/wp-admin/admin.php?page=training-details&training-id=<?php echo $productID; ?>">Powrót Listy
        użytkowników</a></p>

<h3>Dodaj certyfikat</h3>

<form action="" method="post" enctype="multipart/form-data">
    <table class="form-table" role="presentation">
        <tbody>
            <tr>
                <th scope="row"><label for="description">Opis certyfikatu</label></th>
                <td><input name="description" type="text" id="description"
                        value="<?php echo $userDetails->certificate_description ?? ''; ?> " class="regular-text"></td>
            </tr>
            <tr>
                <input type="file" name="file-upload" id="file-upload" />
                <?php if ($userDetails->certificate !== null): ?>
                    <span><a target="_blank"
                            href="/wp-content/uploads/<?php echo basename(get_attached_file($userDetails->certificate)); ?>">
                            <?php echo basename(get_attached_file($userDetails->certificate)); ?>
                        </a></span>
                <?php endif; ?>
            </tr>
        </tbody>
    </table>
    <p class="submit">
        <input type="submit" name="add_certificate" id="submit" class="button button-primary" value="Zapisz">
    </p>
</form>

<h3>Szkolenia użytkownika</h3>

<table class="wp-list-table widefat fixed striped table-view-list toplevel_page_dashboard">
    <thead>
    <tr>
        <th scope="col" id="user_name" class="manage-column column-user_login column-primary sortable desc">
            <a href="#">
                <span>Nazwa szkolenia</span><span class="sorting-indicator"></span>
            </a>
        </th>
    </tr>
    </thead>

    <tbody id="the-list">

    <?php foreach ($userTrainings as $trainingID): ?>
        <tr>

            <td class="user_login column-user_login has-row-actions column-primary" data-colname="Name">
                <?php echo get_the_title($trainingID); ?>
            </td>

        </tr>
    <?php endforeach; ?>

    </tbody>

    <tfoot>
    <tr>
        <th scope="col" class="manage-column column-user_login column-primary sortable desc">
            <a href="#">
                <span>Nazwa szkolenia</span>
            </a>
        </th>
    </tfoot>

</table>