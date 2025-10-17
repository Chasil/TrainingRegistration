<h1>INFORMACJA O SZKOLENIU:
    <?php echo $product->get_title(); ?>
</h1>

<p><a href="/wp-admin/admin.php?page=training-places&training-id=<?php echo $productID; ?>">Powrót Listy terminów</a>
</p>

<h3>Aktywne/Nieaktywne</h3>

<form action="" method="post">
    <table class="form-table" role="presentation">
        <tbody>
            <tr>
                <th scope="row"><label for="active">Zaznaczone = aktywne</label></th>
                <td><input name="active" type="checkbox" id="active" <?php echo ($isActive) ? "checked" : ""; ?>
                        class="regular-text"></td>
            </tr>
        </tbody>
    </table>
    <p class="submit">
        <input type="submit" name="is_active" id="submit" class="button button-primary" value="Zapisz">
    </p>
</form>

<h3>Czas wygaśnięcia materiałów video</h3>

<form action="" method="post">
    <table class="form-table" role="presentation">
        <tbody>
        <tr>
            <th scope="row"><label for="video_end_date">Wpisz datę zakończenia w formacie XXX-XX-XX</label></th>
            <td><input name="video_end_date" type="text" id="video_end_date" value="<?php echo $videoMaterialEndDate ?? ''; ?>" class="regular-text">
        </tr>
        </tbody>
    </table>
    <p class="submit">
        <input type="submit" name="video_end_date_button" id="submit" class="button button-primary" value="Zapisz">
    </p>
</form>

<?php if ($userManager->isAdmin()): ?>

    <h3>Przypisz managerów</h3>

    <form action="" method="post">
        <table class="form-table" role="presentation">
            <?php foreach ($managers as $manager): ?>
                <tr>
                    <th scope="row">
                        <?php echo $manager->display_name; ?>
                    </th>
                    <td>
                        <label for="manager_<?php echo $manager->ID; ?>">
                            <input name="managers[<?php echo $manager->ID; ?>]" type="checkbox"
                                id="manager_<?php echo $manager->ID; ?>" value="1" <?php echo (!empty($assignedManagers && in_array($manager->ID, $assignedManagers))) ? 'checked' : ''; ?>>
                        </label>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <p class="submit"><input type="submit" name="add_manager" class="button button-primary" value="Zapisz zmiany"></p>
    </form>

<?php endif; ?>

<h3>Dodaj link do Zoom</h3>

<form action="" method="post">
    <table class="form-table" role="presentation">
        <tbody>
            <tr>
                <th scope="row"><label for="zoom">Link do zoom</label></th>
                <td><input name="zoom" type="text" id="zoom" value="<?php echo $zoom ?? ''; ?>" class="regular-text">
                </td>
            </tr>
        </tbody>
    </table>
    <p class="submit">
        <input type="submit" name="add_zoom" id="submit" class="button button-primary" value="Zapisz">
    </p>
</form>

<h3>Dodaj materiały do szkolenia</h3>

<form action="" method="post" enctype="multipart/form-data">
    <table class="form-table" role="presentation">
        <tbody>
            <tr>
                <input type="file" name="file-upload" id="file-upload" />
                <br><br>
                <?php if ($materials !== null): ?>
                    <?php foreach ($materials as $key => $material): ?>
                        <div class="single_material">
                            <span><a target="_blank"
                                    href="/wp-content/uploads/<?php echo basename(get_attached_file($material)); ?>">
                                    <?php echo basename(get_attached_file($material)); ?>
                                </a></span>&nbsp;
                            <span class="remove_material" data-id="<?php echo ($material); ?>"
                                data-product_id="<?php echo $productID; ?>" id="material-<?php echo ($material); ?>">Usuń</span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tr>
        </tbody>
    </table>
    <p class="submit">
        <input type="submit" name="add_materials" id="submit" class="button button-primary" value="Zapisz">
    </p>
</form>

<h3>Dodaj video ze szkolenia</h3>

<form action="" method="post" enctype="multipart/form-data">
    <table class="form-table" role="presentation">
        <tbody>
            <tr>
                <input type="file" name="file-upload" id="file-upload" />
                <br><br>
                <?php if ($materialsVideo !== null): ?>
                    <?php foreach ($materialsVideo as $key => $material): ?>
                        <div class="single_material">
                            <span><a target="_blank"
                                    href="/wp-content/uploads/<?php echo basename(get_attached_file($material->material)); ?>">
                                    <?php echo basename(get_attached_file($material->material)); ?>
                                </a></span>&nbsp;
                            <span class="remove_material_video" data-id="<?php echo ($material->material); ?>"
                                data-product_id="<?php echo $productID; ?>"
                                id="material-video-<?php echo ($material->material); ?>">Usuń</span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tr>
        </tbody>
    </table>
    <p class="submit">
        <input type="submit" name="add_materials_video" id="submit" class="button button-primary" value="Zapisz">
    </p>
</form>

<h3>Powiadom wszystkich emailowo</h3>
<form action="" method="post">
    <textarea style="width: 500px; height: 200px; overflow: scroll;" name="email_content"></textarea>
    <p class="submit">
        <input type="submit" name="email_training_users" id="submit" class="button button-primary" value="Wyślij">
    </p>
</form>

<h3>Powiadom wszystkich SMS-em</h3>
<form action="" method="post">
    <textarea style="width: 500px; height: 200px; overflow: scroll;" name="sms_text"></textarea>
    <p class="submit">
        <input type="submit" name="send_sms" id="submit" class="button button-primary" value="Wyślij">
    </p>
</form>

<h3>Uczestnicy</h3>

<table class="wp-list-table widefat fixed striped table-view-list toplevel_page_dashboard">
    <thead>
        <tr>
            <th scope="col" id="user_name" class="manage-column column-user_login column-primary sortable desc">
                <a href="#">
                    <span>Imię i nazwisko</span><span class="sorting-indicator"></span>
                </a>
            </th>
            <th scope="col" id="user_email" class="manage-column column-user_login column-primary sortable desc">
                <a href="#">
                    <span>Email</span><span class="sorting-indicator"></span>
                </a>
            </th>
            <th scope="col" id="user_phone" class="manage-column column-user_login column-primary sortable desc">
                <a href="#">
                    <span>Telefon</span><span class="sorting-indicator"></span>
                </a>
            </th>
            <th scope="col" id="extra_text" class="manage-column column-user_login column-primary sortable desc">
                <a href="#">
                    <span>Dodatkowe informacje</span><span class="sorting-indicator"></span>
                </a>
            </th>
        </tr>
    </thead>

    <tbody id="the-list">

        <?php foreach ($trainingUsers as $user): ?>
            <tr>
                <td class="user_login column-user_login has-row-actions column-primary" data-colname="Name">
                    <?php echo $user->username; ?>
                    <div class="row-actions">
                        <span class="delete">
                            <a
                                href="?page=training-details&amp;training-id=<?php echo $user->product_id; ?>&amp;delete-id=<?php echo $user->id; ?>">Usuń</a>
                        </span>
                        <span class="details">
                            <a
                                href="?page=customer-details&amp;training-id=<?php echo $user->product_id; ?>&amp;customer-id=<?php echo $user->id; ?>">Edytuj</a>
                        </span>
                    </div>
                </td>

                <td class="user_login column-user_login has-row-actions column-primary" data-colname="Name">
                    <?php echo $user->email; ?>
                </td>

                <td class="user_login column-user_login has-row-actions column-primary" data-colname="Name">
                    <?php echo $user->phone; ?>
                </td>

                <td class="user_login column-user_login has-row-actions column-primary" data-colname="Name">
                    <?php echo $user->extra_text; ?>
                </td>
            </tr>
        <?php endforeach; ?>

    </tbody>

    <tfoot>
        <tr>
            <th scope="col" class="manage-column column-user_login column-primary sortable desc">
                <a href="#">
                    <span>Imię i nazwisko</span>
                </a>
            </th>
            <th scope="col" class="manage-column column-user_login column-primary sortable desc">
                <a href="#">
                    <span>Email</span>
                </a>
            </th>
            <th scope="col" class="manage-column column-user_login column-primary sortable desc">
                <a href="#">
                    <span>Telefon</span>
                </a>
            </th>
            <th scope="col" class="manage-column column-user_login column-primary sortable desc">
                <a href="#">
                    <span>Dodatkowe informacje</span>
                </a>
            </th>
    </tfoot>

</table>

<h3>Dodaj użytkownika</h3>

<form action="" method="post">
    <table class="form-table" role="presentation">
        <tbody>
            <tr>
                <th scope="row"><label for="name">Imię i nazwisko</label></th>
                <td><input name="name" type="text" id="name" value="" class="regular-text"></td>
            </tr>
            <tr>
                <th scope="row"><label for="email">Email</label></th>
                <td><input name="email" type="email" id="email" value="" class="regular-text"></td>
            </tr>
            <tr>
                <th scope="row"><label for="phone">Phone</label></th>
                <td><input name="phone" type="text" id="phone" value="" class="regular-text"></td>
            </tr>
        </tbody>
    </table>
    <p class="submit">
        <input type="submit" name="add_user" id="submit" class="button button-primary" value="Zapisz">
    </p>
</form>

<form action="" method="POST">
    <p><input type="submit" name="save_csv" id="export-subs" value="Pobierz listę uczestników"></p>
</form>

<form method="post" action="">
    <!-- Your form inputs here -->
    <input type="submit" name="generate_pdf" value="Generuj certyfikaty PDF">
</form>