<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once("Persons.php");

class Suppliers extends Persons
{
	public function __construct()
	{
		parent::__construct('suppliers');
	}
	
	public function index()
	{
		$data['table_headers'] = $this->xss_clean(get_suppliers_manage_table_headers());

		$this->load->view('people/manage', $data);
	}
	
	public function supplier_info($supplier_id)
	{
		$info = $this->Supplier->get_info($supplier_id);
		foreach(get_object_vars($info) as $property => $value)
		{
			$info->$property = $this->xss_clean($value);
		}

		$this->db->select('supplier_account.*,people.first_name,people.last_name');	
		$this->db->from('supplier_account');	
		$this->db->join('people', 'people.person_id = supplier_account.emp_id' , 'left');
		$this->db->where('supplier_account.person_id', $supplier_id);
		//$this->db->order_by("supplier_account.sup_acc", "DESC");
		$test=$this->db->get();

        $sup_data = $test->result_array();
      
		//$sup_data = $this->Supplier->get_supplier_account($supplier_id);

		$i=0;
		$balance=0;
		$mainArray = array();

		foreach ($sup_data as $value) 
		{
			$mainArray[$i]['id']= $value['sup_acc'];

			if($value['receiving_id']>0)
			{
				$mainArray[$i]['rec_id']= anchor('receivings/receipt/'.$value['receiving_id'], 'RECV - '. $value['receiving_id'], array('target'=>'_blank', 'class'=>'btn btn-info btn-sm col-xs-6', "style"=>"text-align:left"));
			}
			else
			{

			}
			
			$mainArray[$i]['emp']= $value['first_name'].' '.$value['last_name'];
			$mainArray[$i]['date']=date($this->config->item('dateformat') . '--' . $this->config->item('timeformat'), strtotime($value['sup_acc_date']));

			if($value['sup_acc_vs']==0)
			{
				$mainArray[$i]['debit']= number_format( $value['sup_acc_balance'],"2" ) ;
				$mainArray[$i]['credit']= 0;
				$balance-=$value['sup_acc_balance'];
				$mainArray[$i]['balance']= number_format( $balance,"2" );
			}
			else
			{
				$mainArray[$i]['debit']= 0;
				$mainArray[$i]['credit']= number_format( $value['sup_acc_balance'],"2" );
				$balance+=$value['sup_acc_balance'];
				$mainArray[$i]['balance']= number_format( $balance,"2" );
			}
			

			$mainArray[$i]['comment']= $value['comment'];
			$i++;
		}
		$data = array(
			'headers' => $this->xss_clean(get_suppliers_details_table_headers()),
			'person_info' => $info,
			'sup_data' => $mainArray,
			'balance' => number_format( $balance,"2" )
		);
		$data['payment_options'] = $this->xss_clean($this->Sale->get_payment_options(FALSE));

		//$data['person_info'] = $info;


		$this->load->view("suppliers/supplier_info", $data);
	}
	public function addPayment()
	{
		$supplier_id=$this->input->post('person_id');
		$supplier_acc_data = array(
			'person_id' => $supplier_id,
			'sup_acc_date' => date('Y-m-d H:i:s'),
			'sup_acc_balance' => $this->input->post('sup_acc_balance'),
			'sup_acc_vs' => 1,
			'comment' => $this->input->post('comment'),
			'emp_id' =>  $this->Employee->get_logged_in_employee_info()->person_id
		);
		$this->db->insert('supplier_account', $supplier_acc_data);

		print "<script type=\"text/javascript\">alert('Payment given successfully!!');</script>";
		redirect('/suppliers/supplier_info/'. $supplier_id, 'refresh');
		//echo "<script type='text/javascript'>alert('".json_encode($supplier_acc_data)."');</script>";
	}
	/*
	Gets one row for a supplier manage table. This is called using AJAX to update one row.
	*/
	public function get_row($row_id)
	{
		$data_row = $this->xss_clean(get_supplier_data_row($this->Supplier->get_info($row_id), $this));

		echo json_encode($data_row);
	}
	
	/*
	Returns Supplier table data rows. This will be called with AJAX.
	*/
	public function search()
	{
		$search = $this->input->get('search');
		$limit  = $this->input->get('limit');
		$offset = $this->input->get('offset');
		$sort   = $this->input->get('sort');
		$order  = $this->input->get('order');

		$suppliers = $this->Supplier->search($search, $limit, $offset, $sort, $order);
		$total_rows = $this->Supplier->get_found_rows($search);

		$data_rows = array();
		foreach($suppliers->result() as $supplier)
		{
			$data_rows[] = get_supplier_data_row($supplier, $this);
		}

		$data_rows = $this->xss_clean($data_rows);

		echo json_encode(array('total' => $total_rows, 'rows' => $data_rows));
	}
	
	/*
	Gives search suggestions based on what is being searched for
	*/
	public function suggest()
	{
		$suggestions = $this->xss_clean($this->Supplier->get_search_suggestions($this->input->get('term'), TRUE));

		echo json_encode($suggestions);
	}

	public function suggest_search()
	{
		$suggestions = $this->xss_clean($this->Supplier->get_search_suggestions($this->input->post('term'), FALSE));

		echo json_encode($suggestions);
	}
	
	/*
	Loads the supplier edit form
	*/
	public function view($supplier_id = -1)
	{
		$info = $this->Supplier->get_info($supplier_id);
		foreach(get_object_vars($info) as $property => $value)
		{
			$info->$property = $this->xss_clean($value);
		}
		$data['person_info'] = $info;

		$this->load->view("suppliers/form", $data);
	}
	
	/*
	Inserts/updates a supplier
	*/
	public function save($supplier_id = -1)
	{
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
			'comments' => $this->input->post('comments')
		);
		$supplier_data = array(
			'company_name' => $this->input->post('company_name'),
			'agency_name' => $this->input->post('agency_name'),
			'bank_name' => $this->input->post('bank_name') == '' ? NULL : $this->input->post('bank_name'),
			'account_number' => $this->input->post('account_number') == '' ? NULL : $this->input->post('account_number')
		);
		//echo "<script>alert('".json_encode($person_data)."');</script>";
		//echo "<script >alert('".json_encode($supplier_data)."');</script>";

		if($this->Supplier->save_supplier($person_data, $supplier_data, $supplier_id))
		{
			$supplier_data = $this->xss_clean($supplier_data);

			//New supplier
			if($supplier_id == -1)
			{
				echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('suppliers_successful_adding').' '.
								$supplier_data['company_name'], 'id' => $supplier_data['person_id']));
			}
			else //Existing supplier
			{
				echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('suppliers_successful_updating').' '.
								$supplier_data['company_name'], 'id' => $supplier_id));
			}
		}
		else//failure
		{
			$supplier_data = $this->xss_clean($supplier_data);

			echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('suppliers_error_adding_updating').' '.
							$person_data['person_id'], 'id' => -1));
		}
	}
	
	/*
	This deletes suppliers from the suppliers table
	*/
	public function delete()
	{
		$suppliers_to_delete = $this->xss_clean($this->input->post('ids'));

		if($this->Supplier->delete_list($suppliers_to_delete))
		{
			echo json_encode(array('success' => TRUE,'message' => $this->lang->line('suppliers_successful_deleted').' '.
							count($suppliers_to_delete).' '.$this->lang->line('suppliers_one_or_multiple')));
		}
		else
		{
			echo json_encode(array('success' => FALSE,'message' => $this->lang->line('suppliers_cannot_be_deleted')));
		}
	}

	public function excel()
	{
		$name = 'import_supplier.csv';
		$data = file_get_contents('../' . $name);
		force_download($name, $data);
	}

	public function excel_import_form()
	{
		$this->load->view('suppliers/form_excel_import', NULL);
	}

	public function excel_import()
	{
		$supplier_id=$this->input->post('person_id');
		$emp_id=$this->Employee->get_logged_in_employee_info()->person_id;

		if($_FILES['file_path']['error'] != UPLOAD_ERR_OK)
		{
			echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('items_excel_import_failed')));
		}
		else
		{
			if(($handle = fopen($_FILES['file_path']['tmp_name'], 'r')) !== FALSE)
			{
				// Skip the first row as it's the table description
				fgetcsv($handle);
				$i = 1;
				
				$failCodes = array();
		
				while(($data = fgetcsv($handle)) !== FALSE)
				{
					// XSS file data sanity check
					$data = $this->xss_clean($data);

					$time = strtotime($data[0]);
					$date = date('Y-m-d',$time);

					$supplier_data = array(
							'person_id'		=> $supplier_id,
							'sup_acc_date'	=> $date,							
							'emp_id'		=> $emp_id,
							'comment'		=> "Excel Import"
						);

							if(!empty($data[6]))
							{
								$supplier_data['sup_acc_balance']	= $data[6];
								$supplier_data['sup_acc_vs']		= "1";
							}
							else
							{
								$supplier_data['sup_acc_balance']	= $data[5];
								$supplier_data['sup_acc_vs']		= "0";
							}
						echo "<script>alert('".json_encode($supplier_data)."');</script>";
						/* we could do something like this, however, the effectiveness of
						  this is rather limited, since for now, you have to upload files manually
						  into that directory, so you really can do whatever you want, this probably
						  needs further discussion  */

						
					if($this->db->insert('supplier_account', $supplier_data))
					//if(true)
					{
						
					}
					else //insert or update item failure
					{
						$failCodes[] = $i;
					}

					++$i;
				}

				if(count($failCodes) > 0)
				{
					$message = $this->lang->line('items_excel_import_partially_failed') . ' (' . count($failCodes) . '): ' . implode(', ', $failCodes);
					
					echo json_encode(array('success' => FALSE, 'message' => $message));
				}
				
			}
			else 
			{
				echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('items_excel_import_nodata_wrongformat')));
			}
		}
		print "<script type=\"text/javascript\">alert('DATA added successfully!!');</script>";
		redirect('/suppliers/supplier_info/'. $supplier_id, 'refresh');
	

	}
	
}
?>