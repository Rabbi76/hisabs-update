<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once("Secure_Controller.php");

class Home extends Secure_Controller 
{


	public function __construct()
	{
		parent::__construct();	
	}

	public function index()

	{
		$data = array();
    	$this->load->view('home' , $data);
	}

	public function dashboard()

	{

		$start_date = date('m-01-Y');

        $end_date = date('m-t-Y');

        $sale_type ='all';

        $location_id = 'all';

		$inputs = array('start_date' => $start_date, 'end_date' => $end_date, 'sale_type' => $sale_type, 'location_id' => $location_id);

		$this->load->model('reports/Summary_sales');
		$model = $this->Summary_sales;

		$report_data = $model->getData($inputs);
		$summary = $this->xss_clean($model->getSummaryData($inputs));

		$tabular_data = array();
		foreach($report_data as $row)
		{
			$tabular_data[] = $this->xss_clean(array(
				'sale_date' => $row['sale_date'],
				'quantity' => to_quantity_decimals($row['quantity_purchased']),
				'subtotal' => to_currency($row['subtotal']),
				'tax' => to_currency($row['tax']),
				'total' => to_currency($row['total']),
				'cost' => to_currency($row['cost']),
				'profit' => to_currency($row['profit'])
			));
		}

		$data = array(
			'title' => $this->lang->line('reports_sales_summary_report'),
			'subtitle' => date($this->config->item('dateformat'), strtotime($start_date)) . '-' . date($this->config->item('dateformat'), strtotime($end_date)),
			'headers' => $this->xss_clean($model->getDataColumns()),
			'data' => $tabular_data,
			'summary_data' => $summary
		);

	
	
    	 $this->load->view('dashboard' , $data);
	}
	public function logout()

	{
		$this->track_page('logout', 'logout');

		$this->Employee->logout();
	}



    public function profile($employee_id = -1)

	{
		
	 	$employee_id=$this->session->userdata('person_id');

		$person_info = $this->Employee->get_info($employee_id);
		foreach(get_object_vars($person_info) as $property => $value)
		{
			$person_info->$property = $this->xss_clean($value);
		}
		$data['person_info'] = $person_info;

		$modules = array();
		foreach($this->Module->get_all_modules()->result() as $module)
		{
			$module->module_id = $this->xss_clean($module->module_id);
			$module->grant = $this->xss_clean($this->Employee->has_grant($module->module_id, $person_info->person_id));
			
			$modules[] = $module;
		}
		$data['all_modules'] = $modules;

		$permissions = array();
		foreach($this->Module->get_all_subpermissions()->result() as $permission)
		{
			$permission->module_id = $this->xss_clean($permission->module_id);
			$permission->permission_id = $this->xss_clean($permission->permission_id);
			$permission->grant = $this->xss_clean($this->Employee->has_grant($permission->permission_id, $person_info->person_id));
			
			$permissions[] = $permission;
		}
		$data['all_subpermissions'] = $permissions;

		$this->load->view("profile", $data);
		
	}

	public function save($employee_id = -1)
	{
		//echo '<script type="text/javascript">alert("hello!");</script>';
		$person_data = array(
			'first_name' => $this->input->post('first_name'),
			'last_name' => $this->input->post('last_name'),
			'gender' => $this->input->post('gender'),
			'email' => $this->input->post('email'),
			'phone_number' => $this->input->post('phone_number'),
			'address_1' => $this->input->post('address_1'),
			'address_2' => $this->input->post('address_2'),
			'city' => $this->input->post('city'),
			'state' => $this->input->post('state'),
			'zip' => $this->input->post('zip'),
			'country' => $this->input->post('country'),
			'comments' => $this->input->post('comments'),
		);
		//$grants_data = $this->input->post('grants') != NULL ? $this->input->post('grants') : array();
		
		//Password has been changed OR first time password set
		if($this->input->post('password') != '')
		{
			$employee_data = array(
				'username' => $this->input->post('username'),
				'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
				'hash_version' => 2
			);
		}
		else //Password not changed
		{
			$employee_data = array('username' => $this->input->post('username'));
		}



		//$check=$this->Employee->save_employee($person_data, $employee_data, $grants_data, $employee_id);
		//echo '<script>alert("'.json_encode($check).'")</script>';
		$this->db->where('person_id', $employee_id);
		if($this->db->update('people', $person_data))
		{
			$this->db->where('person_id', $employee_id);
			if($this->db->update('employees', $employee_data))
			{
				echo '<script>if(confirm("Your info is successfully Updated")){window.location.href = "../profile" ;}else{window.location.href = "../profile" ;}</script>';
			}
			else
			{
				echo '<script>if(confirm("There are some problem. Your info is not Change.")){window.location.href = "../profile" ;}else{window.location.href = "../profile" ;}</script>';
			}
			
		}
		else//failure
		{
			echo '<script>if(confirm("There are some problem. Your info is not Change.")){window.location.href = "../profile" ;}else{window.location.href = "../profile" ;}</script>';
		}
		//redirect("home/profile");
	}




}
?>