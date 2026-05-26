<div class="tab-content text-muted">
    <div class="tab-pane active" id="Director" role="tabpanel">
        <div class="table-responsive table-card">
            <table class="table align-middle table-nowrap" id="customerTable">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Charge ID</th>
                        <th>Last Action</th>
                        <th>Bank</th>
                        <th>Amount</th>
                        <th>Date Creation</th>
                        <th>Date Satisfaction</th>
                        <th>Security</th>
                        <th>Comments</th>
                        <th>File Name</th>
                        <th>Created At</th>
                        <th class="" data-sort="action">Action</th>
                    </tr>
                </thead>
                <tbody class="list form-check-all">
                    <?php if (!empty($chargesData)): ?>
                        <?php
                        $rowCount = 0;
                        foreach ($chargesData as $charge):
                            $rowClass = ($rowCount % 2 === 0) ? 'whitw_row' : 'gray_row';
                            $rowCount++;
                        ?>
                            <tr class="<?= $rowClass ?>">
                                <td><?= esc($charge['id']) ?></td>
                                <td><?= esc($charge['charge_id']) ?></td>
                                <td><?= esc($charge['last_action']) ?></td>
                                <td><?= esc($charge['bank']) ?></td>
                                <td><?= esc($charge['amount']) ?></td>
                                <td><?= esc($charge['date_creation']) ?></td>
                                <td><?= esc($charge['date_satisfaction']) ?></td>
                                <td><?= esc($charge['security']) ?></td>
                                <td><?= esc($charge['comments']) ?></td>
                                <td>
                                    <?php if (!empty($charge['file_name'])): ?>
                                        <a class="btn btn-info btn-sm" href="<?= base_url('view-client-charges-doc/' . $charge['file_name']) ?>" target="_blank">View Doc</a>

                                    <?php else: ?>
                                        N/A
                                    <?php endif; ?>
                                </td>

                                <td><?= esc($charge['created_at']) ?></td>
                                <td>
                                    <div class="dropdown">
                                        <a href="#" role="button" id="dropdownMenuLink<?= $charge['id'] ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                            <img width="30px" src="<?= base_url('assets/images/menu.png') ?>" alt="">
                                        </a>
                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink<?= $charge['id'] ?>">
                                            <li><a class="dropdown-item" href="#" data-id="<?= $charge['id'] ?>" onclick="editCharge(this)">Edit</a></li>
                                            <li><a class="dropdown-item" href="#" data-id="<?= $charge['id'] ?>" onclick="deleteCharge(this)">Delete</a></li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="12" class="text-center">No charges found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>