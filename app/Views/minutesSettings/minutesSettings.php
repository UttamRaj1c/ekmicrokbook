<?= $this->extend('partials/main') ?>
<?= $this->section('content') ?>

<div class="main_background_color extra_margin_main_content_show_all_client">
    <div class="page-content">
        <div class="container-fluid">

            <div class="card" style="margin-top: -1.5rem;">

                <div class="card-header">
                    <div class="flex-grow-1 oveflow-hidden">
                        <h4 class="card-title">Prnt Zones of Minutes</h4>
                    </div>
                </div>


                <div class="card-body">




                    <!-- minutes_zones.php -->
<table id="sortable-zones" class="account-table table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Zone</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($zones as $zone): ?>
   <tr 
    data-id="<?= $zone['id'] ?>" 
    style="cursor: pointer;"
    onclick="window.location='<?= base_url('minutes-zone-settings?zone=' . rtrim(strtr(base64_encode($zone['id']), '+/', '-_'), '=').'&zone_name=' . urlencode($zone['title']) ) ?>'"
>
    <td><?= $zone['order_no'] ?></td>
    <td><?= $zone['title'] ?></td>
</tr>
    <?php endforeach; ?>
</tbody>
</table>

<button id="save-order" class="btn btn-primary d-none">Save Order</button>


                </div>

            </div>







        </div>
        <!-- container-fluid -->
    </div>
    <!-- End Page-content -->
</div>


<script>
function showZoneSettingModal(zoneId) {
    alert(zoneId);
}


$(function() {
    $("#sortable-zones tbody").sortable({
        update: function(event, ui) {
            $(this).find('tr').each(function(index) {
                $(this).find('td:first').text(index + 1);
            });
        }
    });

    $("#save-order").click(function() {
        let order = [];
        $("#sortable-zones tbody tr").each(function() {
            order.push($(this).data('id'));
        });

        $.post("<?= site_url('minutes/saveOrder') ?>", { order: order }, function(response) {
            if (response.success) {
                alert('Order saved successfully!');
                location.reload();
            } else {
                alert('Error saving order');
            }
        });
    });
});
</script>


<?= $this->endSection() ?>