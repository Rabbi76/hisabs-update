<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once("Persons.php");

class Expenses extends Persons
{
	public function __construct()
	{
		parent::__construct('expenses');
	}
	
	public function index()
	{

		$expen_data = array();

		$this->db->select('*');	
		$this->db->from('expenses');	
		$expense_data=$this->db->get();

		$i=0;
        $expenses_data = $expense_data->result_array();
        foreach ($expenses_data as $value) 
		{
			$expen_data[] = $this->xss_clean(array(
				'exp_id' => $value['exp_id'],
				'exp_name' => $value['exp_name'],
				'exp_details' => $value['exp_details']
							
				));
		}
		$this->db->select('exp_details.*,expenses.exp_name,people.first_name,people.last_name');	
		$this->db->from('exp_details');	
		$this->db->join('expenses', 'expenses.exp_id = exp_details.exp_de_type');
		$this->db->join('people', 'people.person_id = exp_details.exp_de_add_by');
		$this->db->where('exp_details.exp_de_deleted', 0);
		
		$test=$this->db->get();

        $exp_data = $test->result_array();
    
		$summary_data = array();

		foreach ($exp_data as $value) 
		{
			$summary_data[] = $this->xss_clean(array(
				'id' => $value['exp_de_id'],
				'exp_name' => $value['exp_name'],
				'exp_details' => $value['exp_de_info'],
				'exp_by' => $value['first_name'].' '.$value['last_name'],
				'exp_date' => $value['exp_de_add_date'],
				'exp_ammount' => $value['exp_de_cost'],
				'edit' => anchor('expenses/expenses_edit/'.$value['exp_de_id'], '<span class="glyphicon glyphicon-edit"></span>',array('class'=>'modal-dlg print_hide', 'data-btn-submit' => $this->lang->line('common_submit'),  'title' => $this->lang->line('receivings_update')))				
				));
		}

		$data = array(
			'headers' => $this->xss_clean(get_expenses_manage_table_headers()),
			'exp_data' => $summary_data,
			'expen_data' => $expen_data
		);

		//$data['payment_options'] = $this->xss_clean($this->Sale->get_payment_options(FALSE));


		$this->load->view('expenses/manage', $data);
	}




	public function cashflow()
	{ 
	
			$this->load->view('expenses/cashflow', $data);
	}
	public function dailyCashFlow($start_date, $end_date)
	{ 
		$summary_data = array();

		// $pre_start='2015-01-21 0:0:0';
		// $pre_end=$start_date.'23:59:59';

		// $this->db->select('*');	
		// $this->db->from('sales_payments');	
		// $this->db->where('sales_payments.pay_date >=', $pre_start);
		// $this->db->where('sales_payments.pay_date <', $pre_end);
		// $test11=$this->db->get();

  //       $payment1_data = $test11->result_array();

  //       $income=0;
  //       foreach ($payment1_data as $value) 
		// {
		// 	if($value['payment_type']=='Cash')
		// 	{  
		// 		$income +=$value['payment_amount'];
		// 	}
			
		// }


		// $this->db->select('*');	
		// $this->db->from('exp_details');	
		// $this->db->where('exp_details.exp_de_add_date >=', $pre_start);
		// $this->db->where('exp_details.exp_de_add_date <', $pre_end);

		// $test22=$this->db->get();

  //       $exp1_data = $test22->result_array();
    
  //   	$exp=0;
		
		// foreach ($exp1_data as $value) 
		// { 
		// 	$exp +=$value['exp_de_cost'];
		// }

		// $pre_bal=$income-$exp;
		// $summary_data[] = $this->xss_clean(array(
		// 		'id' => '<b>Previous Balance</b>',
		// 		'debit' => '<b>'.to_currency($income).'</b>',
		// 		'credit' => '<b>'.to_currency($exp).'</b>',
		// 		'balance' => '<b>'.to_currency($pre_bal).'</b>'
		// 		));


		$start=$start_date;
		$end=$end_date.' 23:59:59';



		$this->db->select('*');	
		$this->db->from('sales_payments');	
		$this->db->where('sales_payments.pay_date >=', $start);
		$this->db->where('sales_payments.pay_date <', $end);
		$test1=$this->db->get();

        $payment_data = $test1->result_array();

        $total_income=0;
        foreach ($payment_data as $value) 
		{
			if($value['payment_type']=='Cash')
			{
				$old_date_timestamp = strtotime($value['pay_date']);
				$new_date = date('Y-m-d', $old_date_timestamp);   
				$total_income +=$value['payment_amount'];
				$summary_data[] = $this->xss_clean(array(
					'id' => 'Sale: '.$value['sale_id'],
					'type' => 'Sale',
					'date' => $value['pay_date'],
					'credit' => $value['payment_amount']				
					));
				
			}
			
		}


		$this->db->select('exp_details.*,expenses.exp_name,people.first_name,people.last_name');	
		$this->db->from('exp_details');	
		$this->db->join('expenses', 'expenses.exp_id = exp_details.exp_de_type');
		$this->db->join('people', 'people.person_id = exp_details.exp_de_add_by');
		$this->db->where('exp_details.exp_de_deleted', 0);
		$this->db->where('exp_details.exp_de_add_date >=', $start);
		$this->db->where('exp_details.exp_de_add_date <', $end);

		$test2=$this->db->get();

        $exp_data = $test2->result_array();
    
    	$total_exp=0;
		

		foreach ($exp_data as $value) 
		{

			$old_date_timestamp = strtotime($value['exp_de_add_date']);
			$new_date = date('Y-m-d', $old_date_timestamp);  
			$total_exp +=$value['exp_de_cost'];
			$summary_data[] = $this->xss_clean(array(
				'id' => 'Exp: '.$value['exp_de_id'],
				'type' => 'Expense ('.$value['exp_name'].' )',
				'details' => $value['exp_de_info'],
				'emp' => $value['first_name'].' '.$value['last_name'],
				'date' => $value['exp_de_add_date'],
				'debit' => $value['exp_de_cost']				
				));
		}

		$bal=0;
		foreach ($summary_data as $rec) {
			
		    $date[] = strtolower($rec['date']);
		}

		array_multisort($date, SORT_ASC, $summary_data);
		$co=1;

		foreach( $summary_data as &$row) {
			$bal+=$row['credit']-$row['debit'];
			$row['balance']=to_currency($bal);
		    $row['count'] = $co++;
		   // $f++;
		}

		//$final=array_multisort($summary_data);
		//usort($summary_data, array($this,'build_sorter'));

		$summary_data[] = $this->xss_clean(array(
				'date' => '<b>Total</b>',
				'debit' => '<b>'.to_currency($total_exp).'</b>',
				'credit' => '<b>'.to_currency($total_income).'</b>',
				'balance' => '<b>'.to_currency($total_income-$total_exp).'</b>'
				));

		$data = array(
			'headers' => $this->xss_clean(get_cash_flow_table_headers()),
			'final' => $summary_data,
			'start'=>$start,
			'end'=>$end_date,
			'balance' => $total_income-$total_exp,
			'total_income'=>$total_income,
			'total_exp'=>$total_exp,
		);

		$this->load->view('expenses/dailyCashFlow', $data);
	}

	public function build_sorter() {
		$key='date';
	    return function ($a, $b) use ($key) {
	        return strnatcmp($a[$key], $b[$key]);
	    };
	}

public function specific_expenses_details($start_date, $end_date, $exp_type)
{

		$start=$start_date;
		$end=$end_date.' 23:59:59';
		
		$expen_data = array();
		$Exp_type =0;
		$this->db->select('*');	
		$this->db->from('expenses');	
		$expense_data=$this->db->get();

		$i=0;
        $expenses_data = $expense_data->result_array();
        foreach ($expenses_data as $value) 
		{
			$expen_data[] = $this->xss_clean(array(
				'exp_id' => $value['exp_id'],
				'exp_name' => $value['exp_name'],
				'exp_details' => $value['exp_details']
							
				));
			if($value['exp_id']==$exp_type)
			{
				$Exp_type=$value['exp_name'];
			}
		}

		$this->db->select('exp_details.*,expenses.exp_name,people.first_name,people.last_name');	
		$this->db->from('exp_details');	
		$this->db->join('expenses', 'expenses.exp_id = exp_details.exp_de_type');
		$this->db->join('people', 'people.person_id = exp_details.exp_de_add_by');
		$this->db->where('exp_details.exp_de_deleted', 0);
		if($exp_type!=0)
		{
			$this->db->where('exp_details.exp_de_type', $exp_type);
		}
		
		$this->db->where('exp_details.exp_de_add_date >', $start);
		$this->db->where('exp_details.exp_de_add_date <', $end);
		//$this->db->where_between('exp_details.exp_de_add_date',$start_date, $end_date);

		$test=$this->db->get();

        $exp_data = $test->result_array();
    
    	$total_exp=0;
		$summary_data = array();

		foreach ($exp_data as $value) 
		{
			$total_exp +=$value['exp_de_cost'];
			$summary_data[] = $this->xss_clean(array(
				'id' => $value['exp_de_id'],
				'exp_name' => $value['exp_name'],
				'exp_details' => $value['exp_de_info'],
				'exp_by' => $value['first_name'].' '.$value['last_name'],
				'exp_date' => $value['exp_de_add_date'],
				'exp_ammount' => $value['exp_de_cost'],
				'edit' => anchor('expenses/expenses_edit/'.$value['exp_de_id'], '<span class="glyphicon glyphicon-edit"></span>',array('class'=>'modal-dlg print_hide', 'data-btn-submit' => $this->lang->line('common_submit'),  'title' => $this->lang->line('receivings_update')))				
				));
		}

		$data = array(
			'headers' => $this->xss_clean(get_expenses_manage_table_headers_all()),
			'exp_data' => $summary_data,
			'expen_data' => $expen_data,
			'Exp_type' => $Exp_type,
			'date' => $start.' To '.$end_date,
			'total_exp' => $total_exp,
			'expmy_data' => $exp_data
		);

		//$data['payment_options'] = $this->xss_clean($this->Sale->get_payment_options(FALSE));


		$this->load->view('expenses/report', $data);
	}

	public function expenses_edit($exp_de_id)
	{
		$data = array();

		$this->db->select('exp_details.*,expenses.exp_name,expenses.exp_id,people.first_name,people.last_name');	
		$this->db->from('exp_details');	
		$this->db->join('expenses', 'expenses.exp_id = exp_details.exp_de_type');
		$this->db->join('people', 'people.person_id = exp_details.exp_de_add_by');
		$this->db->where('exp_details.exp_de_id', $exp_de_id);
		$test=$this->db->get();

        $exp_data = $test->result_array();
    
		$expense_data = array();

		foreach ($exp_data as $value) 
		{
			$expense_data= $this->xss_clean(array(
				'id' => $value['exp_de_id'],
				'exp_id' => $value['exp_id'],
				'exp_name' => $value['exp_name'],
				'exp_details' => $value['exp_de_info'],
				'exp_by' => $value['first_name'].' '.$value['last_name'],
				'exp_date' => $value['exp_de_add_date'],
				'exp_ammount' => $value['exp_de_cost']
				));
		}	

		$expen_data = array();

		$this->db->select('*');	
		$this->db->from('expenses');	
		$expe_data=$this->db->get();

        $expenses_data = $expe_data->result_array();

        foreach ($expenses_data as $value) 
		{
			$expen_data[] = $this->xss_clean(array(
				'exp_id' => $value['exp_id'],
				'exp_name' => $value['exp_name']			
				));
		}

		$data = array(
			'expense_data' => $expense_data,
			'expen_data' => $expen_data
		);

		
		// $data['expense_data'] = $expense_data;
		// $data['expen_data'] = $expen_data;
	
		$this->load->view('expenses/form', $data);
	}
	
	public function addExpense()
	{
		
		$addExpense_data = array(
			'exp_de_cost' => $this->input->post('exp_de_cost'),
			'exp_de_type' => $this->input->post('exp_de_type'),
			'exp_de_add_date' => date('Y-m-d H:i:s'),
			'exp_de_info' => $this->input->post('exp_de_info'),
			'exp_de_add_by' =>  $this->Employee->get_logged_in_employee_info()->person_id
		);
		$this->db->insert('exp_details', $addExpense_data);

		redirect('/expenses', 'refresh');
	}

	public function editExpense()
	{
		$exp_de_id = $this->input->post('exp_de_id');

		$editExpense_data = array(
			'exp_de_cost' => $this->input->post('exp_ammount'),
			'exp_de_type' => $this->input->post('exp_de_type'),
			'exp_de_add_date' => $this->input->post('exp_date'),
			'exp_de_info' => $this->input->post('exp_details')
		);

		$this->db->where('exp_de_id', $exp_de_id);

		//$this->db->update('exp_details', $editExpense_data);

		if($this->db->update('exp_details', $editExpense_data))
		{
			echo json_encode(array('success' => TRUE, 'message' => 'Expenses Edit successfully'));
		}
		else
		{
		 	echo json_encode(array('success' => FALSE, 'message' => 'Expenses Not update.'));
		}

		//print "<script type=\"text/javascript\">alert('Expenses Edit successfully');</script>";
		//redirect('/expenses', 'refresh');
	}

	public function addExpensesType()
	{
		
		$addExpenses_data = array(
			'exp_name' => $this->input->post('exp_name'),
			'exp_add_date' => date('Y-m-d H:i:s'),
			'exp_details' => $this->input->post('exp_details'),
			'exp_add_by' =>  $this->Employee->get_logged_in_employee_info()->person_id
		);
		$this->db->insert('expenses', $addExpenses_data);

		//print "<script type=\"text/javascript\">alert('Payment given successfully!!');</script>";
		redirect('/expenses', 'refresh');
		//echo "<script type='text/javascript'>alert('".json_encode($supplier_acc_data)."');</script>";
	}

		

	public function expenses_details($exp_type)
	{

		
		$expen_data = array();
		$Exp_type =0;
		$this->db->select('*');	
		$this->db->from('expenses');	
		$expense_data=$this->db->get();

		$i=0;
        $expenses_data = $expense_data->result_array();
        foreach ($expenses_data as $value) 
		{
			$expen_data[] = $this->xss_clean(array(
				'exp_id' => $value['exp_id'],
				'exp_name' => $value['exp_name'],
				'exp_details' => $value['exp_details']
							
				));
			if($value['exp_id']==$exp_type)
			{
				$Exp_type=$value['exp_name'];
			}
		}

		$this->db->select('exp_details.*,expenses.exp_name,people.first_name,people.last_name');	
		$this->db->from('exp_details');	
		$this->db->join('expenses', 'expenses.exp_id = exp_details.exp_de_type');
		$this->db->join('people', 'people.person_id = exp_details.exp_de_add_by');
		$this->db->where('exp_details.exp_de_deleted', 0);
		if($exp_type!=0)
		{
			$this->db->where('exp_details.exp_de_type', $exp_type);
		}
		

		$test=$this->db->get();

        $exp_data = $test->result_array();
    
    	$total_exp=0;
		$summary_data = array();

		foreach ($exp_data as $value) 
		{
			$total_exp +=$value['exp_de_cost'];
			$summary_data[] = $this->xss_clean(array(
				'id' => $value['exp_de_id'],
				'exp_name' => $value['exp_name'],
				'exp_details' => $value['exp_de_info'],
				'exp_by' => $value['first_name'].' '.$value['last_name'],
				'exp_date' => $value['exp_de_add_date'],
				'exp_ammount' => $value['exp_de_cost'],
				'edit' => anchor('expenses/expenses_edit/'.$value['exp_de_id'], '<span class="glyphicon glyphicon-edit"></span>',array('class'=>'modal-dlg print_hide', 'data-btn-submit' => $this->lang->line('common_submit'),  'title' => $this->lang->line('receivings_update')))				
				));
		}

		$data = array(
			'headers' => $this->xss_clean(get_expenses_manage_table_headers_all()),
			'exp_data' => $summary_data,
			'expen_data' => $expen_data,
			'Exp_type' => $Exp_type,
			'date' => '',
			'total_exp' => $total_exp
		);

		//$data['payment_options'] = $this->xss_clean($this->Sale->get_payment_options(FALSE));


		$this->load->view('expenses/report', $data);
	}
	
	public function view(){
	    $expen_data = array();

		$this->db->select('*');	
		$this->db->from('expenses');	
		$expense_data=$this->db->get();

		$i=0;
        $expenses_data = $expense_data->result_array();
        foreach ($expenses_data as $value) 
		{
			$expen_data[] = $this->xss_clean(array(
				'exp_id' => $value['exp_id'],
				'exp_name' => $value['exp_name'],
				'exp_details' => $value['exp_details']
							
				));
		}
		$this->db->select('exp_details.*,expenses.exp_name,people.first_name,people.last_name');	
		$this->db->from('exp_details');	
		$this->db->join('expenses', 'expenses.exp_id = exp_details.exp_de_type');
		$this->db->join('people', 'people.person_id = exp_details.exp_de_add_by');
		$this->db->where('exp_details.exp_de_deleted', 0);
		
		$test=$this->db->get();

        $exp_data = $test->result_array();
    
		$summary_data = array();

		foreach ($exp_data as $value) 
		{
			$summary_data[] = $this->xss_clean(array(
				'id' => $value['exp_de_id'],
				'exp_name' => $value['exp_name'],
				'exp_details' => $value['exp_de_info'],
				'exp_by' => $value['first_name'].' '.$value['last_name'],
				'exp_date' => $value['exp_de_add_date'],
				'exp_ammount' => $value['exp_de_cost'],
				'edit' => anchor('expenses/expenses_edit/'.$value['exp_de_id'], '<span class="glyphicon glyphicon-edit"></span>',array('class'=>'modal-dlg print_hide', 'data-btn-submit' => $this->lang->line('common_submit'),  'title' => $this->lang->line('receivings_update')))				
				));
		}

		$data = array(
			'headers' => $this->xss_clean(get_expenses_manage_table_headers()),
			'exp_data' => $summary_data,
			'expen_data' => $expen_data
		);

		//$data['payment_options'] = $this->xss_clean($this->Sale->get_payment_options(FALSE));


		$this->load->view('expenses/form', $data);
	}

	
}
?>