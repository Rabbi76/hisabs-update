<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once("Persons.php");

class Banks extends Persons
{
	public function __construct()
	{
		parent::__construct('banks');
	}
	
	public function index()
	{

		$banks_data = array();

		$this->db->select('*');	
		$this->db->from('banks');	
		$bank_data=$this->db->get();

		$i=0;
        $bk_data = $bank_data->result_array();
        foreach ($bk_data as $value) 
		{
			$banks_data[] = $this->xss_clean(array(
				'bank_id' => $value['bank_id'],
				'bank_name' => $value['bank_name'],
				'account_number' => $value['account_number'],
				'branch_name' => $value['branch_name'],
				'other_info' => $value['bank_details'],
				'current_balance' => $value['current_balance'],	
				'view' => anchor('banks/view_transaction/'.$value['bank_id'], '<span class="glyphicon glyphicon-edit"> View</span>',array('class'=>'btn btn-sm btn-primary print_hide', 'data-btn-submit' => $this->lang->line('common_submit'),  'title' => $this->lang->line('receivings_update'))),		
				'edit' => anchor('banks/edit_bank_info/'.$value['bank_id'], '<span class="glyphicon glyphicon-edit"></span>',array('class'=>'modal-dlg print_hide', 'data-btn-submit' => $this->lang->line('common_submit'),  'title' => $this->lang->line('receivings_update')))		
				));
		}

	

		$data = array(
			'headers' => $this->xss_clean(get_bank_manage_table_headers()),
			'banks_data' => $banks_data
		);

		//$data['payment_options'] = $this->xss_clean($this->Sale->get_payment_options(FALSE));


		$this->load->view('banks/manage', $data);
	}

	public function edit_bank_info($bank_id)
	{
		$data = array();

		$this->db->select('*');	
		$this->db->from('banks');	
		$this->db->where('banks.bank_id', $bank_id);
		$test=$this->db->get();

        $ba_data = $test->result_array();
    
		$bank_data = array();

		foreach ($ba_data as $value) 
		{
			$bank_data= $this->xss_clean(array(
				'bank_id' => $value['bank_id'],
				'bank_name' => $value['bank_name'],
				'account_number' => $value['account_number'],
				'branch_name' => $value['branch_name'],
				'bank_details' => $value['bank_details'],
				'initial_balanch' => $value['initial_balanch'],
				'current_balance' => $value['current_balance']
				));
		}	

		
		 $data['bank_data'] = $bank_data;
		// $data['expen_data'] = $expen_data;
	
		$this->load->view('banks/form', $data);
	}
	
	public function transaction()
	{
		$b_id=$this->input->post('bank_id');
		$ArrData=explode("_", $b_id);
		$ammount=$this->input->post('trans_amount');
		$tra_type=$this->input->post('trans_type');

		$transaction_data = array(
			'bank_id' => $ArrData[0],
			'trans_amount' => $ammount,
			'trans_type' => $tra_type,
			'trans_comment' => $this->input->post('trans_comment'),
			'trans_add_date' => date('Y-m-d H:i:s'),
			'trans_add_by' =>  $this->Employee->get_logged_in_employee_info()->person_id
		);
		$this->db->insert('bank_transaction', $transaction_data);
		//echo "<script type='text/javascript'>alert('".json_encode($transaction_data)."');</script>";
		if($tra_type==0)
		{
			$current_bal=$ArrData[1]-$ammount;
		}
		else
		{
			$current_bal=$ammount+$ArrData[1];
		}
		
		$bank_data = array(
			'current_balance' => $current_bal
		);

		$this->db->where('bank_id', $ArrData[0]);
		$this->db->update('banks', $bank_data);

		redirect('/banks', 'refresh');
	}

	public function edit_bank_data()
	{
		$ban_id = $this->input->post('bank_id');
		$p_init_bal = $this->input->post('p_init_bal');
		$initial_balanch = $this->input->post('initial_balanch');
		$current_balance = $this->input->post('current_balance');

		if($p_init_bal==$initial_balanch)
		{
			$curr_bal =$current_balance ;
		}
		else
		{
			$curr_bal=	$current_balance-$p_init_bal+$initial_balanch;
			
		}

		$bank_data = array(
			'bank_name' => $this->input->post('bank_name'),
			'account_number' => $this->input->post('account_number'),
			'branch_name' => $this->input->post('branch_name'),
			'bank_details' => $this->input->post('bank_details'),
			'initial_balanch' => $initial_balanch,
			'current_balance' => $curr_bal
		);

		$this->db->where('bank_id', $ban_id);
		if($this->db->update('banks', $bank_data))
		{

			echo json_encode(array('success' => TRUE, 'message' => 'Bank Info Edit successfully'));
		}
		else
		{
		 	echo json_encode(array('success' => FALSE, 'message' => 'Bank Info Not update.'));
		}

		//print "<script type=\"text/javascript\">alert('Expenses Edit successfully');</script>";
		//redirect('/expenses', 'refresh');
	}

	public function addbank()
	{
		
		$addbank_data = array(
			'bank_name' => $this->input->post('bank_name'),
			'account_number' => $this->input->post('account_number'),
			'branch_name' => $this->input->post('branch_name'),
			'bank_details' => $this->input->post('bank_details'),
			'initial_balanch' => $this->input->post('initial_balanch'),
			'current_balance' => $this->input->post('initial_balanch'),
			'bank_add_date' => date('Y-m-d H:i:s'),
			'bank_add_by' =>  $this->Employee->get_logged_in_employee_info()->person_id
		);
		$this->db->insert('banks', $addbank_data);

		//print "<script type=\"text/javascript\">alert('Payment given successfully!!');</script>";
		redirect('/banks', 'refresh');
		//echo "<script type='text/javascript'>alert('".json_encode($supplier_acc_data)."');</script>";
	}
	public function view_transaction($bank_id)
	{

		$this->db->select('*');	
		$this->db->from('banks');	
		$this->db->where('banks.bank_id', $bank_id);
		$test=$this->db->get();

        $ba_data = $test->result_array();
    
		$bank_data = array();

		foreach ($ba_data as $value) 
		{
			$bank_data= $this->xss_clean(array(
				'bank_id' => $value['bank_id'],
				'bank_name' => $value['bank_name'],
				'account_number' => $value['account_number'],
				'branch_name' => $value['branch_name'],
				'bank_details' => $value['bank_details'],
				'initial_balanch' => $value['initial_balanch'],
				'bank_add_date' => $value['bank_add_date'],
				));
		}	


		$this->db->select('*');	
		$this->db->from('bank_transaction');	
		$this->db->join('banks', 'banks.bank_id = bank_transaction.bank_id');
		$this->db->join('people', 'people.person_id = bank_transaction.trans_add_by');
		$this->db->where('banks.bank_id', $bank_id);
		
		$test=$this->db->get();

        $transaction_data = $test->result_array();
    
		$summary_data = array();
		$balance=$bank_data['initial_balanch'];

		if($bank_data['initial_balanch']>=0)
		{
			$summary_data[] = $this->xss_clean(array(
				'transaction_id' => '',
				'trans_comment' => 'Initial Balanch',
				'trans_date' => $bank_data['bank_add_date'],
				'credit' => $bank_data['initial_balanch'],
				'balance' => $balance,
				'edit' => ''			
				));
		}
		else
		{
			$summary_data[] = $this->xss_clean(array(
				'transaction_id' => '',
				'trans_comment' => 'Initial Balanch',
				'trans_date' => $bank_data['bank_add_date'],
				'debit' => $bank_data['initial_balanch'],
				'balance' => $balance,
				'edit' => ''			
				));
		}
		


		foreach ($transaction_data as $value) 
		{
			if( $value['trans_type']==0)
			{
			$balance-=$value['trans_amount'];
			$summary_data[] = $this->xss_clean(array(
				'transaction_id' => $value['transaction_id'],
				
				'trans_comment' => $value['trans_comment'],
				'trans_by' => $value['first_name'].' '.$value['last_name'],
				'trans_date' => $value['trans_add_date'],
				'debit' => $value['trans_amount'],
				'balance' => $balance,
				'edit' => anchor('banks/expenses_edit/'.$value['transaction_id'], '<span class="glyphicon glyphicon-edit"></span>',array('class'=>'modal-dlg print_hide', 'data-btn-submit' => $this->lang->line('common_submit'),  'title' => $this->lang->line('receivings_update')))				
				));
			}
			else
			{
				$balance+=$value['trans_amount'];
				$summary_data[] = $this->xss_clean(array(
				'transaction_id' => $value['transaction_id'],
				
				'trans_comment' => $value['trans_comment'],
				'trans_by' => $value['first_name'].' '.$value['last_name'],
				'trans_date' => $value['trans_add_date'],
				'credit' => $value['trans_amount'],
				'balance' => $balance,
				'edit' => anchor('banks/expenses_edit/'.$value['transaction_id'], '<span class="glyphicon glyphicon-edit"></span>',array('class'=>'modal-dlg print_hide', 'data-btn-submit' => $this->lang->line('common_submit'),  'title' => $this->lang->line('receivings_update')))				
				));
			}
		}

		$data = array(
			'headers' => $this->xss_clean(get_transaction_table_headers()),
			'banks_data' => $summary_data,
			'bank_info' => $bank_data,
			'balance' => $balance,

		);

		$this->load->view('banks/report', $data);
	}


	// public function specific_expenses_details($start_date, $end_date, $exp_type)
	// {

	// 	$start=$start_date;
	// 	$end=$end_date.'23:59:59';
		
	// 	$expen_data = array();
	// 	$Exp_type =0;
	// 	$this->db->select('*');	
	// 	$this->db->from('expenses');	
	// 	$expense_data=$this->db->get();

	// 	$i=0;
 //        $expenses_data = $expense_data->result_array();
 //        foreach ($expenses_data as $value) 
	// 	{
	// 		$expen_data[] = $this->xss_clean(array(
	// 			'exp_id' => $value['exp_id'],
	// 			'exp_name' => $value['exp_name'],
	// 			'exp_details' => $value['exp_details']
							
	// 			));
	// 		if($value['exp_id']==$exp_type)
	// 		{
	// 			$Exp_type=$value['exp_name'];
	// 		}
	// 	}

	// 	$this->db->select('exp_details.*,expenses.exp_name,people.first_name,people.last_name');	
	// 	$this->db->from('exp_details');	
	// 	$this->db->join('expenses', 'expenses.exp_id = exp_details.exp_de_type');
	// 	$this->db->join('people', 'people.person_id = exp_details.exp_de_add_by');
	// 	$this->db->where('exp_details.exp_de_deleted', 0);
	// 	if($exp_type!=0)
	// 	{
	// 		$this->db->where('exp_details.exp_de_type', $exp_type);
	// 	}
		
	// 	$this->db->where('exp_details.exp_de_add_date >=', $start);
	// 	$this->db->where('exp_details.exp_de_add_date <', $end);
	// 	//$this->db->where_between('exp_details.exp_de_add_date',$start_date, $end_date);

	// 	$test=$this->db->get();

 //        $exp_data = $test->result_array();
    
 //    	$total_exp=0;
	// 	$summary_data = array();

	// 	foreach ($exp_data as $value) 
	// 	{
	// 		$total_exp +=$value['exp_de_cost'];
	// 		$summary_data[] = $this->xss_clean(array(
	// 			'id' => $value['exp_de_id'],
	// 			'exp_name' => $value['exp_name'],
	// 			'exp_details' => $value['exp_de_info'],
	// 			'exp_by' => $value['first_name'].' '.$value['last_name'],
	// 			'exp_date' => $value['exp_de_add_date'],
	// 			'exp_ammount' => $value['exp_de_cost'],
	// 			'edit' => anchor('expenses/expenses_edit/'.$value['exp_de_id'], '<span class="glyphicon glyphicon-edit"></span>',array('class'=>'modal-dlg print_hide', 'data-btn-submit' => $this->lang->line('common_submit'),  'title' => $this->lang->line('receivings_update')))				
	// 			));
	// 	}

	// 	$data = array(
	// 		'headers' => $this->xss_clean(get_expenses_manage_table_headers_all()),
	// 		'exp_data' => $summary_data,
	// 		'expen_data' => $expen_data,
	// 		'Exp_type' => $Exp_type,
	// 		'date' => $start_date.' To '.$end_date,
	// 		'total_exp' => $total_exp
	// 	);

	// 	//$data['payment_options'] = $this->xss_clean($this->Sale->get_payment_options(FALSE));


	// 	$this->load->view('expenses/report', $data);
	// }

	// public function expenses_details($exp_type)
	// {

		
	// 	$expen_data = array();
	// 	$Exp_type =0;
	// 	$this->db->select('*');	
	// 	$this->db->from('expenses');	
	// 	$expense_data=$this->db->get();

	// 	$i=0;
 //        $expenses_data = $expense_data->result_array();
 //        foreach ($expenses_data as $value) 
	// 	{
	// 		$expen_data[] = $this->xss_clean(array(
	// 			'exp_id' => $value['exp_id'],
	// 			'exp_name' => $value['exp_name'],
	// 			'exp_details' => $value['exp_details']
							
	// 			));
	// 		if($value['exp_id']==$exp_type)
	// 		{
	// 			$Exp_type=$value['exp_name'];
	// 		}
	// 	}

	// 	$this->db->select('exp_details.*,expenses.exp_name,people.first_name,people.last_name');	
	// 	$this->db->from('exp_details');	
	// 	$this->db->join('expenses', 'expenses.exp_id = exp_details.exp_de_type');
	// 	$this->db->join('people', 'people.person_id = exp_details.exp_de_add_by');
	// 	$this->db->where('exp_details.exp_de_deleted', 0);
	// 	if($exp_type!=0)
	// 	{
	// 		$this->db->where('exp_details.exp_de_type', $exp_type);
	// 	}
		
	// 	//$this->db->where_between('exp_details.exp_de_add_date',$start_date, $end_date);

	// 	$test=$this->db->get();

 //        $exp_data = $test->result_array();
    
 //    	$total_exp=0;
	// 	$summary_data = array();

	// 	foreach ($exp_data as $value) 
	// 	{
	// 		$total_exp +=$value['exp_de_cost'];
	// 		$summary_data[] = $this->xss_clean(array(
	// 			'id' => $value['exp_de_id'],
	// 			'exp_name' => $value['exp_name'],
	// 			'exp_details' => $value['exp_de_info'],
	// 			'exp_by' => $value['first_name'].' '.$value['last_name'],
	// 			'exp_date' => $value['exp_de_add_date'],
	// 			'exp_ammount' => $value['exp_de_cost'],
	// 			'edit' => anchor('expenses/expenses_edit/'.$value['exp_de_id'], '<span class="glyphicon glyphicon-edit"></span>',array('class'=>'modal-dlg print_hide', 'data-btn-submit' => $this->lang->line('common_submit'),  'title' => $this->lang->line('receivings_update')))				
	// 			));
	// 	}

	// 	$data = array(
	// 		'headers' => $this->xss_clean(get_expenses_manage_table_headers_all()),
	// 		'exp_data' => $summary_data,
	// 		'expen_data' => $expen_data,
	// 		'Exp_type' => $Exp_type,
	// 		'date' => $start_date.' To '.$end_date,
	// 		'total_exp' => $total_exp
	// 	);

	// 	//$data['payment_options'] = $this->xss_clean($this->Sale->get_payment_options(FALSE));


	// 	$this->load->view('expenses/report', $data);
	// }


	
}
?>