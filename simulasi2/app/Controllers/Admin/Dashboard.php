<?php

namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\Usersmodel;
use App\Models\Soalmodel;
class Dashboard extends BaseController
{
    protected $usermodel;
    protected $soalmodel;
    public function __construct()
	{
		$this->session = \Config\Services::session();
        $this->usermodel = new Usersmodel();
        $this->soalmodel = new Soalmodel();
	}


    public function index()
    {
        if ($this->session->get("user_nm") == "") {
			return redirect('/');
		}

        $cache = \Config\Services::cache();
        $metrics = $cache->get('admin_dashboard_metrics');

        if ($metrics === null) {
            $db = db_connect();

            $totalSiswaRow = $db->query("
                SELECT COUNT(*) AS total
                FROM users u
                JOIN person p ON p.person_id = u.person_id
                WHERE u.user_group = 'siswa'
                  AND u.status_cd = 'normal'
                  AND p.status_cd = 'normal'
            ")->getRowArray();

            $todayActiveRow = $db->query("
                SELECT COUNT(DISTINCT user_id) AS today_active
                FROM session_soal
                WHERE DATE(created_dttm) = CURDATE()
            ")->getRowArray();

            $progressMateri = $db->query("
                SELECT m.materi_id, m.materi_nm,
                       COUNT(DISTINCT r.created_user_id) AS jml_peserta,
                       MAX(r.created_dttm) AS last_activity
                FROM materi m
                LEFT JOIN respon r ON r.materi = m.materi_id AND r.status_cd = 'normal'
                WHERE m.status_cd = 'normal'
                  AND m.materi_nm NOT IN ('Sikap Kerja', 'Latihan')
                GROUP BY m.materi_id, m.materi_nm
                ORDER BY m.materi_id ASC
            ")->getResultArray();

            $scoreRows = $db->query("
                SELECT r.materi, r.created_user_id, r.session, p.person_nm, u.user_nm,
                       ROUND(
                           SUM(CASE WHEN r.group_id = 2 AND r.pilihan_nm = s.kunci THEN 0.25 ELSE 0 END) +
                           SUM(CASE WHEN r.group_id = 3 AND r.pilihan_nm = s.kunci THEN 0.50 ELSE 0 END) +
                           SUM(CASE WHEN r.group_id = 4 AND r.pilihan_nm = s.kunci THEN 0.05 ELSE 0 END),
                           2
                       ) AS total_skor
                FROM respon r
                JOIN soal s ON s.soal_id = r.soal_id
                JOIN users u ON u.user_id = r.created_user_id
                JOIN person p ON p.person_id = u.person_id
                WHERE r.status_cd = 'normal'
                  AND r.group_id IN (2, 3, 4)
                  AND r.materi BETWEEN 1 AND 10
                  AND u.status_cd = 'normal'
                  AND p.status_cd = 'normal'
                GROUP BY r.materi, r.created_user_id, r.session, p.person_nm, u.user_nm
                ORDER BY r.materi ASC, total_skor DESC
            ")->getResultArray();

            $topScoresByMateri = [];
            foreach ($scoreRows as $sr) {
                $mId = (int)$sr['materi'];
                if (!isset($topScoresByMateri[$mId])) {
                    $topScoresByMateri[$mId] = $sr;
                }
            }

            $topScores = [];
            foreach ($progressMateri as $pm) {
                $mId = (int)$pm['materi_id'];
                $topScores[] = [
                    'materi_id' => $mId,
                    'materi_nm' => $pm['materi_nm'],
                    'top'       => $topScoresByMateri[$mId] ?? null,
                ];
            }

            $logAktivitas = $db->query("
                SELECT ss.session_soal_id, ss.session_soal_nm, ss.created_dttm,
                       p.person_nm, u.user_nm, p.satuan
                FROM session_soal ss
                JOIN users u ON u.user_id = ss.user_id
                JOIN person p ON p.person_id = u.person_id
                ORDER BY ss.session_soal_id DESC
                LIMIT 10
            ")->getResultArray();

            $metrics = [
                'total_siswa'     => (int)($totalSiswaRow['total'] ?? 0),
                'siswa_hari_ini'  => (int)($todayActiveRow['today_active'] ?? 0),
                'progress_materi' => $progressMateri,
                'top_scores'      => $topScores,
                'log_aktivitas'   => $logAktivitas,
            ];

            $cache->save('admin_dashboard_metrics', $metrics, 60);
        }

        return view('admin/dashboard', $metrics);
    }

    
}
