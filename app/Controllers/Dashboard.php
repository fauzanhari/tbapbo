<?php

namespace App\Controllers;

use App\Models\MyUserModel;
use App\Models\PengaduanModel;
use App\Models\QuotesModel;
use App\Models\AuthLoginModel;
use App\Models\PengunjungModel;
use CodeIgniter\I18n\Time;

class Dashboard extends BaseController
{
	public function index()
	{
		$data['title'] = 'Dashboard';

		$userModel = new MyUserModel();
		$pengaduanModel = new PengaduanModel();
		$quotesModel = new QuotesModel();
		$loginModel = new AuthLoginModel();
		$pengunjungModel = new PengunjungModel();

		// Quotes
		$data['quote'] = $quotesModel->getRandom();

		// Data Jumlah Pengaduan
		$data['pengaduan_pending'] = $pengaduanModel->where('status', 'pending')->countAllResults();
		$data['pengaduan_proses'] = $pengaduanModel->where('status', 'proses')->countAllResults();
		$data['pengaduan_selesai'] = $pengaduanModel->where('status', 'selesai')->countAllResults();
		$data['pengaduan_arsip'] = $pengaduanModel->where('status', 'arsip')->countAllResults();
		$data['total_pengaduan'] = (new PengaduanModel())->countAll();

		// Data User
		$data['total_admin'] = $userModel->getTotal(1);
		$data['total_petugas'] = (new MyUserModel())->getTotal(2);
		$data['total_masyarakat'] = (new MyUserModel())->getTotal(3);

		// Chart start
		$data['pengunjung_per_bulan'] = $pengunjungModel->select('MONTH(date) as bulan, COUNT(id_pengunjung) AS jumlah')
			->groupBy('MONTH(date)')
			->like('date', date('Y'))
			->get()->getResult();

		$data['pengaduan_per_kategori'] = (new PengaduanModel())->select('COUNT(pengaduan.kategori_id) AS jumlah, pk.nama_kategori')
			->join('pengaduan_kategori pk', 'pk.id_pengaduan_kategori = pengaduan.kategori_id', 'left')
			->groupBy('pengaduan.kategori_id, pk.nama_kategori')
			->limit(5)
			->orderBy('jumlah', 'desc')
			->get()->getResult();

		$data['pengaduan_dibuat'] = (new PengaduanModel())->select('MONTH(created_at) as bulan, COUNT(id_pengaduan) AS jumlah')
			->groupBy('MONTH(created_at)')
			->like('created_at', date('Y'))
			->get()->getResult();

		$data['pengaduan_per_status'] = (new PengaduanModel())->select('COUNT(id_pengaduan) as jumlah, status')
			->groupBy('status')
			->orderBy('jumlah', 'desc')
			->get()->getResult();
		// Chart end

		$date = new Time('now');
		$curr_date = $date->format('Y-m-d');
		
		// Data Pengaduan Terbaru start
		$data['pengaduan_terbaru'] = (new PengaduanModel())->select('pengaduan.*, fullname, kode_pengaduan, isi_laporan, pengaduan.status as ket, pengaduan.created_at as pengaduan_dibuat')
			->join('users', 'users.id = pengaduan.user_id')
			->like('pengaduan.created_at', $curr_date)
			->orderBy('pengaduan.created_at', 'DESC')
			->get()->getResult();
		// Data Pengaduan Terbaru end

		// Login Terbaru start
		$data['user_log_terbaru'] = (new AuthLoginModel())->select('u.username, agu.group_id, auth_logins.date, auth_logins.ip_address, auth_logins.email as e_mail')
			->join('users u', 'u.id = auth_logins.user_id')
			->join('auth_groups_users agu', 'agu.user_id = u.id')
			->join('auth_groups ag', 'ag.id = agu.group_id')
			->where('success', 1)
			->like('date', $curr_date)
			->orderBy('date', 'DESC')
			->get()->getResult();
		// Login Terbaru end

		// Data Pengunjung start
		$date_now = date("Y-m-d");
		$res_pengunjunghariini = (new PengunjungModel())->select('COUNT(DISTINCT ip_address) as total')
			->where('date', $date_now)
			->get()->getRow();
		$data['pengunjunghariini'] = $res_pengunjunghariini ? $res_pengunjunghariini->total : 0;

		$dbpengunjung = (new PengunjungModel())->selectCount('hits')->get()->getRow();
		$data['totalpengunjung'] = isset($dbpengunjung->hits) ? ($dbpengunjung->hits) : 0;

		$bataswaktu = time() - 60;
		$data['pengunjungonline'] = (new PengunjungModel())->where('online >', $bataswaktu)
			->countAllResults();
		// Data Pengunjung end

		return view('dashboard/index', $data);
	}
}
