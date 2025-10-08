<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		if (empty($this->session->userdata('email'))) {
			redirect('Login/index');
		}
		if (active_user_data()['status'] == '0') {
			// session_destroy();
			$this->session->set_flashdata('deactiveUser', 'Currently you do not have any active account');
			redirect('Login/index');
		}
	}

	public function index()
	{
		$uid = active_user_data()['id'];

		$tdate = date('Y-m-d');
		$yesterday = date('Y-m-d', strtotime("-1 days"));
		$lastsevenday = date('Y-m-d', strtotime("-1 week"));
		$lastthirtyday = date('Y-m-d', strtotime("-1 month"));
		$currentYear = date('Y');

		$totaldata = array(
			'UserID' => $uid
		);
		$todaydata = array(
			'ExpenseDate' => $tdate,
			'UserID' => $uid
		);
		$yesterdata = array(
			'ExpenseDate' => $yesterday,
			'UserID' => $uid
		);

		$lastsevendata = array(
			'ExpenseDate>' => $lastsevenday,
			'ExpenseDate<=' => $tdate,
			'UserID' => $uid
		);

		$lastthirtydata = array(
			'ExpenseDate>' => $lastthirtyday,
			'ExpenseDate<=' => $tdate,
			'UserID' => $uid
		);

		$currentdata = array(
			'YEAR(ExpenseDate)' => $currentYear,
			// 'ExpenseDate<=' => $tdate,
			'UserID' => $uid
		);

		// pre($currentdata);


		$totalExp = $this->Dashboard_model->totalOfCost($totaldata);

		$todayExp = $this->Dashboard_model->totalOfCost($todaydata);

		$yesterdayExp = $this->Dashboard_model->totalOfCost($yesterdata);

		$lastSevenDayExp = $this->Dashboard_model->totalOfCost($lastsevendata);

		$lastThirtyDayExp = $this->Dashboard_model->totalOfCost($lastthirtydata);

		$currentYearExp = $this->Dashboard_model->totalOfCost($currentdata);




		// pre($lastSevenDayExp);
		$this->load->view('dashboard', ['totalexp' => $totalExp, 'todayexp' => $todayExp, 'yesterdayexp' => $yesterdayExp, 'lastSevenDayExp' => $lastSevenDayExp, 'lastThirtyDayExp' => $lastThirtyDayExp, 'currentYearExp' => $currentYearExp]);

	}
}
