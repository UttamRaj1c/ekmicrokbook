<div class="table-responsive table-card">
    <table class="table align-middle table-nowrap" id="customerTable">
        <thead class="table-light">
            <tr>
                <th>Type</th>
                <th>Name</th>
                <th>DIN/PAN</th>
                <th>Email</th>
                <th>Date of Appt</th>
                <th>Designation</th>
                <th>Capacity</th>
                <th>Category</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody class="list form-check-all">
            <?php
            $rowClass = ['whitw_row', 'gray_row'];
            $dirCount = 0;
$kmpsCount = 0;
            $i = 0;
            foreach ($trxData as $row): 
                if (($row['type_of'] ?? '') === 'Director') {
        $dirCount++;
    } elseif (($row['type_of'] ?? '') === 'KMP') {
        $kmpsCount++;
    }
    ?>
                <tr class="<?= $rowClass[$i++ % 2] ?>">
                    <td class="Name"><?= esc($row['type_of'] ?? '') ?></td>
                    <td class="Name"><?= esc($row['dm_name'] ?? '') ?></td>
                    <td class="DIN"><?= esc($row['dm_din'] ?? '') ?></td>
                    <td class="email"><?= esc($row['dm_email'] ?? '') ?></td>
                    <td class="tan"><?= esc($row['dm_app_date'] ?? '') ?></td>
                    <td class="tan"><?= esc($row['dm_des_id'] ?? '') ?></td>
                    <td class="tan"><?= esc($row['dm_Capacity'] ?? '') ?></td>
                    <td class="tan"><?= esc($row['dm_cat_id'] ?? '') ?></td>
                    <td>
                        <button class="btn btn-danger" onclick="deleteRecord(<?= esc($row['ekm_d_txn_id'] ?? '') ?>);"><i class="fa fa-search"></i> Delete</button>                        
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>
<div id="listCount" style="display: none;"><?= count($trxData) ?></div>
<div id="dirCount" style="display: none;"><?= $dirCount ?></div>
<div id="kmpCount" style="display: none;"><?= $kmpsCount ?></div>

