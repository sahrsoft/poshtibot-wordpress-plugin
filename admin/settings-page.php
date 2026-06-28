<div class="wrap">
    <h1>تنظیمات پشتیبات</h1>

    <form method="post" action="options.php">

        <?php
        settings_fields('poshtibot_settings_group');
        do_settings_sections('poshtibot_settings_group');
        ?>

        <table class="form-table">
            <tr>
                <th scope="row">
                    شناسه پشتیبات
                </th>

                <td>
                    <input
                        type="text"
                        name="poshtibot_chatbot_id"
                        value="<?php echo esc_attr(get_option('poshtibot_chatbot_id')); ?>"
                        class="regular-text"
                    />
                </td>
            </tr>
        </table>

        <?php submit_button(); ?>

    </form>
</div>