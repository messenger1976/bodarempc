<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MX_Controller {
    


    function __construct() {
        parent::__construct();

        $logged_in = $this->session->userdata('logged_in');
        if (!$logged_in) {
            redirect('access/login', 'refresh');
        }

        $language = $this->session->userdata('lang');
        $this->lang->load('dashboard', $language);
        $this->load->library('envatoapi');
		$this->load->library('coop_access');
		$this->load->library('coop_audit');
    }

    public function index() {
        $data['siteinfo'] = $this->getBasicInfo();
        $data['purchase'] = $this->evnatoVerify();

        // Website content KPIs (public CMS modules only — no finance aggregates)
        $data['kpi_events'] = $this->safeCountWhere('event', array('status' => 'published'));
        $data['kpi_events_upcoming'] = $this->countUpcomingEvents();
        $data['kpi_gallery'] = $this->safeCountTable('gallery');
        $data['kpi_slider'] = $this->safeCountTable('slider');
        $data['kpi_pages'] = $this->safeCountTable('page');
        $data['kpi_officers'] = $this->safeCountTable('cooperative_officers');
        $data['kpi_board'] = $this->safeCountTable('board_of_directors');
        $data['kpi_members'] = $this->safeCountTable('member');
        $data['kpi_inquiries'] = $this->safeCountTable('inquiry');
        $data['kpi_inquiries_unread'] = $this->countUnreadInquiries();

        $data['recent_inquiries'] = $this->getRecentInquiries(6);
        $data['upcoming_events'] = $this->getDashboardEvents(5);

        $this->load->view('Dashboard/header', $data);
        $this->load->view('Dashboard/dashboard', $data);
        $this->load->view('Dashboard/footer', $data);
    }

	public function reports() {
		$this->coop_access->requireModule('reports');
		$this->coop_audit->log('reports_viewed', array('year' => (int) $this->input->get('year')));

		$year = (int) $this->input->get('year');
		if (!$year) {
			$year = (int) date('Y');
		}

		$months = array('Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec');
		$monthNames = array('January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December');

		$collectSeries = array();
		$spendSeries = array();
		$memberGrowth = array();

		foreach ($monthNames as $monthName) {
			$collectSeries[] = (float) $this->getMonthFundsData('Collect', $monthName, $year);
			$spendSeries[] = (float) $this->getMonthFundsData('Spend', $monthName, $year);
			$memberGrowth[] = $this->getMonthlyCountByCdate('member', $monthName, $year);
		}

		$data['siteinfo'] = $this->getBasicInfo();
		$data['report_year'] = $year;
		$data['month_labels'] = $months;
		$data['collect_series'] = $collectSeries;
		$data['spend_series'] = $spendSeries;
		$data['member_growth_series'] = $memberGrowth;

		$data['kpi_collect_total'] = (float) $this->getTotalFundsData('Collect');
		$data['kpi_spend_total'] = (float) $this->getTotalFundsData('Spend');
		$data['kpi_balance_total'] = $data['kpi_collect_total'] - $data['kpi_spend_total'];
		$data['kpi_member_total'] = $this->safeCountTable('member');

		$data['services_stats'] = array(
			'events' => $this->safeCountTable('event'),
			'seminars' => $this->safeCountTable('seminar'),
			'applicants' => $this->safeCountTable('seminarapplicants'),
			'notices' => $this->safeCountTable('notice'),
			'prayers' => $this->safeCountTable('prayer'),
			'speeches' => $this->safeCountTable('speech'),
		);

		$data['role_stats'] = $this->db->select('position, COUNT(*) AS total')
			->from('users')
			->group_by('position')
			->order_by('total', 'DESC')
			->get()
			->result();

		$data['recent_funds'] = $this->safeRecentRows('funds', 'fundsid', 8);
		$data['recent_donations'] = $this->safeRecentRows('donation', 'donationid', 8);

		$this->load->view('Dashboard/header', $data);
		$this->load->view('Dashboard/reports', $data);
		$this->load->view('Dashboard/footer', $data);
	}

	public function reportsCsv() {
		$this->coop_access->requireModule('reports');

		$year = (int) $this->input->get('year');
		if (!$year) {
			$year = (int) date('Y');
		}

		$monthNames = array('January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December');

		$this->coop_audit->log('reports_csv_exported', array('year' => $year));

		header('Content-Type: text/csv');
		header('Content-Disposition: attachment; filename="analytics-report-' . $year . '.csv"');

		$out = fopen('php://output', 'w');
		fputcsv($out, array('Month', 'Collections', 'Spending', 'Net'));

		foreach ($monthNames as $monthName) {
			$collect = (float) $this->getMonthFundsData('Collect', $monthName, $year);
			$spend = (float) $this->getMonthFundsData('Spend', $monthName, $year);
			fputcsv($out, array($monthName, $collect, $spend, $collect - $spend));
		}

		fputcsv($out, array('', '', '', ''));
		fputcsv($out, array('Service Area', 'Total Records'));

		$serviceRows = array(
			'Events' => $this->safeCountTable('event'),
			'Seminars' => $this->safeCountTable('seminar'),
			'Seminar Applicants' => $this->safeCountTable('seminarapplicants'),
			'Prayers' => $this->safeCountTable('prayer'),
			'Notices' => $this->safeCountTable('notice'),
			'Speeches' => $this->safeCountTable('speech'),
		);

		foreach ($serviceRows as $label => $value) {
			fputcsv($out, array($label, $value));
		}

		fclose($out);
		exit;
	}

	private function safeCountTable($table) {
		if (!$this->db->table_exists($table)) {
			return 0;
		}

		return (int) $this->db->count_all($table);
	}

	private function safeCountWhere($table, $where = array()) {
		if (!$this->db->table_exists($table)) {
			return 0;
		}

		if (!empty($where)) {
			$this->db->where($where);
		}

		return (int) $this->db->count_all_results($table);
	}

	private function countUnreadInquiries() {
		if (!$this->db->table_exists('inquiry')) {
			return 0;
		}

		$this->db->where_in('status', array('new', 'guest_replied'));
		return (int) $this->db->count_all_results('inquiry');
	}

	private function countUpcomingEvents() {
		if (!$this->db->table_exists('event')) {
			return 0;
		}

		$this->db->from('event');
		$this->db->where('status', 'published');
		$this->db->where("STR_TO_DATE(eventdate, '%d-%m-%Y') >= CURDATE()", null, false);
		return (int) $this->db->count_all_results();
	}

	private function getRecentInquiries($limit = 6) {
		if (!$this->db->table_exists('inquiry')) {
			return array();
		}

		return $this->db
			->order_by('inquiryid', 'DESC')
			->limit((int) $limit)
			->get('inquiry')
			->result();
	}

	private function getDashboardEvents($limit = 5) {
		if (!$this->db->table_exists('event')) {
			return array();
		}

		$upcoming = $this->db
			->where('status', 'published')
			->where("STR_TO_DATE(eventdate, '%d-%m-%Y') >= CURDATE()", null, false)
			->order_by("STR_TO_DATE(eventdate, '%d-%m-%Y')", 'ASC', false)
			->limit((int) $limit)
			->get('event')
			->result();

		if (!empty($upcoming)) {
			return $upcoming;
		}

		return $this->db
			->where('status', 'published')
			->order_by('eventid', 'DESC')
			->limit((int) $limit)
			->get('event')
			->result();
	}

	private function getMonthlyCountByCdate($table, $monthName, $year) {
		if (!$this->db->table_exists($table)) {
			return 0;
		}

		if (!$this->db->field_exists('cdate', $table)) {
			return 0;
		}

		$this->db->from($table);
		$this->db->like('cdate', $monthName);
		$this->db->like('cdate', (string) $year);
		return (int) $this->db->count_all_results();
	}

	private function safeRecentRows($table, $orderColumn, $limit = 8) {
		if (!$this->db->table_exists($table)) {
			return array();
		}

		if (!$this->db->field_exists($orderColumn, $table)) {
			return array();
		}

		return $this->db->order_by($orderColumn, 'DESC')->limit($limit)->get($table)->result();
	}
    
    
    public function getBasicInfo(){
        $query = $this->db->get('websitebasic');
        return $query->result();
    }
    

    public function countAllRows($table) {
        return $this->db->count_all_results($table);
    }

    public function countFieldRows($table, $field, $gender) {
        $this->db->where($field, $gender);
        return $this->db->count_all_results($table);
    }

    //Getting Sum Of Collected Data
    public function getMonthFundsData($type, $month, $year) {
        $this->db->select_sum('fundsamount');
        $this->db->where('fundstype', $type);
        $this->db->where('fundsmonth', $month);
        $this->db->where('fundsyear', $year);
        $query = $this->db->get('funds');
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $row->fundsamount;
            }
            return $row->fundsamount;
        }
    }
    
    
    //Getting Sum Of Collected Data
    public function getTotalFundsData($type) {
        $this->db->select_sum('fundsamount');
        $this->db->where('fundstype', $type);
        $query = $this->db->get('funds');
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $row->fundsamount;
            }
            return $row->fundsamount;
        }
    }
    
    //Getting Sum Of Collected Data
    public function getTotalDonatinData() {
        $this->db->select_sum('donationamount');
        $query = $this->db->get('donation');
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $row->donationamount;
            }
            return $row->donationamount;
        }
    }
    
    
    //Getting Sum Of Collected Data
    public function getTotalAssetsData() {
        $this->db->select_sum('assetsamount');
        $query = $this->db->get('assets');
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $row->assetsamount;
            }
            return $row->assetsamount;
        }
    }
    
    //Getting Sum Of Collected Data
    public function getMonthDonationData($month, $year) {
        $this->db->select_sum('donationamount');
        $this->db->where('donationmonth', $month);
        $this->db->where('donationyear', $year);
        $query = $this->db->get('donation');
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $row->donationamount;
            }
            return $row->donationamount;
        }
    }
    
    //Getting Sum Of Collected Data
    public function getMonthAssetsData($month, $year) {
        $this->db->select_sum('assetsamount');
        $this->db->where('assetsmonth', $month);
        $this->db->where('assetsyear', $year);
        $query = $this->db->get('assets');
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $row->assetsamount;
            }
            return $row->assetsamount;
        }
    }
    
    
    /////////////////////////////////////////////////
	//////////////////// Sum ////////////////////////
	/////////////////////////////////////////////////
	
	//Getting Sum Of Collected Data
	public function get_sum_collect_data(){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Collect');
		$query = $this->db->get('funds');
		
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	
	//Getting Sum Of Spend Data
	public function get_sum_spend_data(){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Spend');
		$query = $this->db->get('funds');
		
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	
	//Getting Sum Of Current Balance Data
	public function get_sum_current_balance(){
		$this->db->order_by("fundsid", "desc");
		$this->db->limit(1);
		$query = $this->db->get('funds');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsbalance;
			}
			return $row->fundsbalance;
		}
	}
	
	
	//Getting Sum Of Collect Of Jan
	public function get_sum_collect_jan($year){	
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Collect');
		$query = $this->db->where('fundsmonth', 'January');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	
	//Getting Sum Of Spend Of Jan
	public function get_sum_spend_jan($year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Spend');
		$query = $this->db->where('fundsmonth', 'January');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	//Getting Sum Of Collect Of February
	public function get_sum_collect_feb($year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Collect');
		$query = $this->db->where('fundsmonth', 'February');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	
	//Getting Sum Of Spend Of Jan
	public function get_sum_spend_feb($year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Spend');
		$query = $this->db->where('fundsmonth', 'February');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	
	//Getting Sum Of Collect Of March
	public function get_sum_collect_mar($year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Collect');
		$query = $this->db->where('fundsmonth', 'March');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	
	//Getting Sum Of Spend Of Jan
	public function get_sum_spend_mar($year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Spend');
		$query = $this->db->where('fundsmonth', 'March');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	
	//Getting Sum Of Collect Of April
	public function get_sum_collect_apr($year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Collect');
		$query = $this->db->where('fundsmonth', 'April');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	
	//Getting Sum Of Spend Of Jan
	public function get_sum_spend_apr($year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Spend');
		$query = $this->db->where('fundsmonth', 'April');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	
	//Getting Sum Of Collect Of May
	public function get_sum_collect_may($year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Collect');
		$query = $this->db->where('fundsmonth', 'May');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	
	//Getting Sum Of Spend Of Jan
	public function get_sum_spend_may($year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Spend');
		$query = $this->db->where('fundsmonth', 'May');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	
	//Getting Sum Of Collect Of June
	public function get_sum_collect_jun($year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Collect');
		$query = $this->db->where('fundsmonth', 'June');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	
	//Getting Sum Of Spend Of June
	public function get_sum_spend_jun($year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Spend');
		$query = $this->db->where('fundsmonth', 'June');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	
	//Getting Sum Of Collect Of July
	public function get_sum_collect_jul($year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Collect');
		$query = $this->db->where('fundsmonth', 'July');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	
	//Getting Sum Of Spend Of July
	public function get_sum_spend_jul($year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Spend');
		$query = $this->db->where('fundsmonth', 'July');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	
	//Getting Sum Of Collect Of August
	public function get_sum_collect_aug($year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Collect');
		$query = $this->db->where('fundsmonth', 'August');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	
	//Getting Sum Of Spend Of August
	public function get_sum_spend_aug($year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Spend');
		$query = $this->db->where('fundsmonth', 'August');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	//Getting Sum Of Collect Of September
	public function get_sum_collect_sep($year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Collect');
		$query = $this->db->where('fundsmonth', 'September');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	
	//Getting Sum Of Spend Of September
	public function get_sum_spend_sep($year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Spend');
		$query = $this->db->where('fundsmonth', 'September');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	//Getting Sum Of Collect Of October
	public function get_sum_collect_oct($year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Collect');
		$query = $this->db->where('fundsmonth', 'October');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	
	//Getting Sum Of Spend Of August
	public function get_sum_spend_oct($year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Spend');
		$query = $this->db->where('fundsmonth', 'October');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	
	//Getting Sum Of Collect Of November
	public function get_sum_collect_nov($year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Collect');
		$query = $this->db->where('fundsmonth', 'November');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	
	//Getting Sum Of Spend Of November
	public function get_sum_spend_nov($year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Spend');
		$query = $this->db->where('fundsmonth', 'November');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	
	//Getting Sum Of Collect Of December
	public function get_sum_collect_dec($year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Collect');
		$query = $this->db->where('fundsmonth', 'December');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	
	//Getting Sum Of Spend Of December
	public function get_sum_spend_dec($year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Spend');
		$query = $this->db->where('fundsmonth', 'December');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	
	//Getting Sum Of Donation
	public function get_sum_donation(){
	
		$query = $this->db->select_sum('donationamount');
		$query = $this->db->get('donation');
		
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->donationamount;
			}
			return $row->donationamount;
		}
	} 
	
	
	//Getting Sum Of Donation
	public function get_sum_assets(){
	
		$query = $this->db->select_sum('assetsamount');
		$query = $this->db->get('assets');
		
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->assetsamount;
			}
			return $row->assetsamount;
		}
	}
	
	
	
	/////////////////////////////////////////////////
	//////////////////// Browse ///////////////////
	/////////////////////////////////////////////////
	
	//Getting Browse Sum Of Collected Data by Monthly
	public function get_sum_browse_collect($month, $year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Collect');
		$query = $this->db->where('fundsmonth', $month);
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	//Getting Browse Sum Of Spend Data by Monthly
	public function get_sum_browse_spend($month, $year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Spend');
		$query = $this->db->where('fundsmonth', $month);
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}			
			return $row->fundsamount;
		}
	}
	
	//Getting Browse Sum Of Balance Data by Monthly
	public function get_sum_browse_balance($month, $year){
		
		$this->db->order_by("fundsid", "desc");
		$this->db->limit(1);
		$query = $this->db->get_where('funds', array('fundsmonth' => $month, 'fundsyear' => $year));
		
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsbalance;
			}
			return $row->fundsbalance;
		}
	}
	
	
	//Getting Browse Sum Of Collected Data by Year
	public function get_sum_browse_collect_year($year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Collect');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}
			return $row->fundsamount;
		}
	}
	
	//Getting Browse Sum Of Spend Data by Monthly
	public function get_sum_browse_spend_year($year){
	
		$query = $this->db->select_sum('fundsamount');
		$query = $this->db->where('fundstype', 'Spend');
		$query = $this->db->where('fundsyear', $year);
		$query = $this->db->get('funds');
		
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$row->fundsamount;
			}			
			return $row->fundsamount;
		}
	}
        
        

    public function switchLang($language = "") {
        $language = ($language != "") ? $language : "english";
        $this->session->set_userdata('lang', $language);
        //redirect('dashboard/dashboard', 'refresh');
        redirect($_SERVER['HTTP_REFERER']);
    }
    
    
    public function evnatoVerify(){
        $purchaseCode = $this->getBasicInfo()[0]->verify;
        $o = $this->envatoapi->verifyPurchase($purchaseCode);
        if ( is_object($o) ) {
            return true;
        }else {
            return false;
        }
    }
    
    public function verifyPurchase() {
        $data['verify'] = $this->input->post('purchasecode');
        $this->db->where('basicid', 1);
        $this->db->update('websitebasic', $data);
        redirect('dashboard', 'refresh');
    }

}
