<div class="tab-content text-muted">
    <div class="tab-pane active" id="Director" role="tabpanel">
        <div class="table-responsive table-card">
            <tr>
            </tr>
            <table class="table align-middle table-nowrap" id="customerTable">
                <thead class="table-light">

                    <tr>
                        <th>Date</th>
                        <th>Department</th>
                        <th>Section</th>
                        <th>Name of Document </th>
                        <th>Comments</th>
                        <th>Copy of Documents
                        </th>
                        <th class="" data-sort="action">Action</th>
                    </tr>
                </thead>
                <tbody class="list form-check-all ">







                    <?php if (!empty($docData)): ?>
                        <?php
                        $rowCount = 0;
                        foreach ($docData as $doc):
                            $rowClass = ($rowCount % 2 === 0) ? 'whitw_row' : 'gray_row';
                            $rowCount++;
                        ?>
                            <tr class="<?= $rowClass ?>">
                                <td><?= esc($doc['document_date']) ?></td>
                                <td><?= esc($doc['department']) ?></td>
                                <td><?= esc($doc['section']) ?></td>
                                <td><?= esc($doc['document_name']) ?></td>
                                <td><?= esc($doc['comments']) ?></td>
                                <td>
                                    <?php if (!empty($doc['file_path'])): ?>
                                        <a class="btn btn-info btn-sm" href="<?= base_url('view-client-upload/' . $doc['file_path']) ?>" target="_blank">View Doc</a>

                                    <?php else: ?>
                                        N/A
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <a href="#" role="button" id="dropdownMenuLink<?= $doc['id'] ?>" data-bs-toggle="dropdown"
                                            aria-expanded="false">
                                            <img width="30px" src="<?= base_url('assets/images/menu.png') ?>" alt="">
                                        </a>

                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink<?= $doc['id'] ?>">
                                            <li><a class="dropdown-item" href="#" data-id="<?= $doc['id'] ?>" onclick="editDocument(this)">Edit</a></li>
                                            <li><a class="dropdown-item" href="#" data-id="<?= $doc['id'] ?>" onclick="deleteDocument(this)">Delete</a></li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">No documents found.</td>
                        </tr>
                    <?php endif; ?>


                </tbody>
            </table>

        </div>
    </div>

</div>