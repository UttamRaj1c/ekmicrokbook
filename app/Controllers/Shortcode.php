<?php

namespace App\Controllers;
use CodeIgniter\Controller;
use CodeIgniter\Database\ConnectionInterface;

class Shortcode extends Controller
{

public function resolve()
{
    $request = service('request');
    $db = \Config\Database::connect();
    $session = session();
    $raw = $request->getPost('shortcodes');
    $shortcodes = json_decode($raw, true);
    $selected_company_name = $session->get('selected_company_name');
    $cm_id = $session->get('selected_client_id');

    $replacements = [];

    if (is_array($shortcodes)) {
        foreach ($shortcodes as $shortcode) {
            $key = trim($shortcode, '[]');

            switch ($key) {
                case 'date_today':
                    $replacements[$key] = date('Y-m-d');
                    break;

                case 'Nm_Co':
                    $replacements[$key] = $selected_company_name;
                    break;

                case 'Director_List2':
                    $builder = $db->table('ekm_director_qk_txn dqt');
                    $builder->select('dm.dm_name, dm.dm_nick_name');
                    $builder->join('ekm_director_master dm', 'dm.dm_id = dqt.dm_id');
                    $builder->where('dqt.cm_id', $cm_id);
                    $query = $builder->get();
                    $rows = $query->getResultArray();

                    if ($rows) {
                        $list = "<ul>";
                        foreach ($rows as $row) {
                            $list .= "<li>" . esc($row['dm_name']) . " (" . esc($row['dm_nick_name']) . ")</li>";
                        }
                        $list .= "</ul>";
                        $replacements[$key] = $list;
                    } else {
                        $replacements[$key] = "No directors found.";
                    }
                    break;

                case 'Auditor_List2':
                    $builder = $db->table('ekm_auditor_qk_bm ebm');
                    $builder->select('am.aud_name, am.aud_type, am.aud_mail, am.aud_contact');
                    $builder->join('auditor_master am', 'am.am_id = ebm.am_id');
                    $builder->where('ebm.cm_id', $cm_id);
                    $query = $builder->get();
                    $auditors = $query->getResultArray();

                    if ($auditors) {
                        $list = "<ul>";
                        foreach ($auditors as $auditor) {
                            $info = esc($auditor['aud_name']);
                            if ($auditor['aud_type']) {
                                $info .= " (" . esc($auditor['aud_type']) . ")";
                            }
                            if ($auditor['aud_mail']) {
                                $info .= " - " . esc($auditor['aud_mail']);
                            }
                            if ($auditor['aud_contact']) {
                                $info .= " - " . esc($auditor['aud_contact']);
                            }
                            $list .= "<li>$info</li>";
                        }
                        $list .= "</ul>";
                        $replacements[$key] = $list;
                    } else {
                        $replacements[$key] = "No auditors found.";
                    }
                    break;

                default:
                    $replacements[$key] = $shortcode;
                    break;
            }
        }
    }

    return $this->response->setJSON([
        'status' => 'success',
        'replacements' => $replacements
    ]);
}


}
