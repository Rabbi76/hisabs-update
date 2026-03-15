<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once("Persons.php");


class Customers extends Persons
{
	public function __construct()
	{
		parent::__construct('customers');

		$this->load->helper('report');
		$this->load->library('sale_lib');
		$this->load->library('barcode_lib');
		$this->load->library('email_lib');
	}
	
	public function index()
	{
		$data['table_headers'] = $this->xss_clean(get_customer_manage_table_headers());

		$start_date=date("2017-6-1 0:0:0");
		$end_date=date("Y-m-d 23:59:59");
		$sale_type = 'all';
		$location_id = 'all';

		$inputs = array('start_date' => $start_date, 'end_date' => $end_date, 'sale_type' => $sale_type, 'location_id' => $location_id);
		
		$this->load->model('reports/Detailed_sales');
		$model = $this->Detailed_sales;
		
		$model->create($inputs);

		$headers = $this->xss_clean($model->getDataColumnsForCastomers());
		$report_data = $model->getData($inputs);

		$show_locations = $this->xss_clean($this->Stock_location->multiple_locations());
		$totalDue=0;
		$arrDue = array();
		//$arrDue[0][0]=0;
		//$arrDue[0][1]=0;
		foreach($report_data['summary'] as $key => $row)
		{
			 $arr= preg_split( '/(\s|,)/', $row['payment_type'] );
			//$arr2=$this->get_numerics($arr);
			$pay_ammount = 0;
			foreach ($arr as $element) 
			{
				if (is_numeric($element)) 
				{
       				 $pay_ammount += (float)$element;
       			 
  			  	} 
			}
			$due=$row['total']-$pay_ammount;
		
			if($due>0)
			{
				$check=0;
				for($i=0; $i<sizeof($arrDue); $i++) 
				{
					if($row['person_id']==$arrDue[$i][0])
					{
						$arrDue[$i][1] +=$due;
						$check=1;
					}
				}
				if($check==0)
				{
					$arrDue[$i][0]=$row['person_id'];
					$arrDue[$i][1] =$due;
				}
			}
		}
		$data['dueInfo']=$arrDue;
		$this->load->view('people/manage', $data);
	}
	public function customer_sell($cust_id)
	{
		//$data['table_headers'] = $this->xss_clean(get_people_manage_table_headers());

		
		$ArrData=explode("_", $cust_id);
		$customer_id=$ArrData[0];
		
		$info = $this->Customer->get_info($customer_id);
		foreach(get_object_vars($info) as $property => $value)
		{
			$info->$property = $this->xss_clean($value);
		}
		$initial_balance = isset($info->initial_balance) ? $info->initial_balance : 0;

		$start_date=date("2017-6-1 0:0:0");
		$end_date=date("Y-m-d 23:59:59");
		$sale_type = 'all';
		$location_id = 'all';

		$inputs = array('start_date' => $start_date, 'end_date' => $end_date, 'sale_type' => $sale_type, 'location_id' => $location_id);
		
		$this->load->model('reports/Detailed_sales');
		$model = $this->Detailed_sales;
		
		$model->create($inputs);

		$headers = $this->xss_clean($model->getDataColumnsForCastomers());
		$report_data = $model->getData($inputs);

		$summary_data = array();
		$details_data = array();

		$show_locations = $this->xss_clean($this->Stock_location->multiple_locations());
		$total_Due = 0;
		$total_Due += $initial_balance;
		foreach($report_data['summary'] as $key => $row)
		{

		if($row['person_id']==$customer_id)	
		{
			//$arr=$this->get_numerics($row['payment_type']);
			//$arr=explode(" ", $row['payment_type']);
			 $arr= preg_split( '/(\s|,)/', $row['payment_type'] );
			//$arr2=$this->get_numerics($arr);
			$pay_ammount = 0;
			foreach ($arr as $element) 
			{
				if (is_numeric($element)) 
				{
       				 $pay_ammount += (float)$element;
       			 
  			  	} 
			}
			$due=$row['total']+$row['transport_cost']-$pay_ammount;
			
			if($due>0)
			{
				$total_Due +=$due;
				$summary_data[] = $this->xss_clean(array(
				'id' => $row['sale_id'],
				'sale_date' => $row['sale_date'],
				'quantity' => to_quantity_decimals($row['items_purchased']),
				//'employee_name' => $row['employee_name'],
				//'customer_name' => $row['customer_name'],
				'subtotal' => to_currency($row['subtotal']),
				'tax' => to_currency($row['tax']),
				'transport_cost' => to_currency($row['transport_cost']),
				'total' => to_currency($row['total']+$row['transport_cost']),
				//'cost' => to_currency($row['cost']),
				//'profit' => to_currency($row['profit']),
				'payment_type' => $row['payment_type'],
				'due' => to_currency($due),
				//'comment' => $row['comment'],
				'paid' => anchor('customers/payDue/'.$row['sale_id'], '<span class="glyphicon glyphicon-ok"> Received Due</span>',
					array('class' => 'modal-dlg print_hide btn btn-sm btn-warning',  'data-btn-submit' => $this->lang->line('common_submit'), 'title' => $this->lang->line('sales_update'))
				),
				'edit' => anchor('sales/receipt/'.$row['sale_id'], 'POS-'. $row['sale_id'], array('target'=>'_blank', 'class'=>'btn btn-info btn-sm col-xs-12', "style"=>"text-align:left"))
				
				));
			}
			else
			{
				$total_Due +=$due;
				$summary_data[] = $this->xss_clean(array(
				'id' => $row['sale_id'],
				'sale_date' => $row['sale_date'],
				'quantity' => to_quantity_decimals($row['items_purchased']),
				//'employee_name' => $row['employee_name'],
				//'customer_name' => $row['customer_name'],
				'subtotal' => to_currency($row['subtotal']),
				'tax' => to_currency($row['tax']),
				'transport_cost' => to_currency($row['transport_cost']),
				'total' => to_currency($row['total']+$row['transport_cost']),
				//'cost' => to_currency($row['cost']),
				//'profit' => to_currency($row['profit']),
				'payment_type' => $row['payment_type'],
				'due' => 'No DUE',
				//'comment' => $row['comment'],
				'paid' => '',
				//'paid' => anchor('customers/payDue/'.$row['sale_id'], '<span class="glyphicon glyphicon-ok"> Received Due</span>',array('class' => 'modal-dlg print_hide btn btn-sm btn-warning',  'data-btn-submit' => $this->lang->line('common_submit'), 'title' => $this->lang->line('sales_update'))),
				'edit' => anchor('sales/receipt/'.$row['sale_id'], 'POS-'. $row['sale_id'], array('target'=>'_blank', 'class'=>'btn btn-info btn-sm col-xs-12', "style"=>"text-align:left"))
				));
			}
			

			foreach($report_data['details'][$key] as $drow)
			{
				$quantity_purchased = to_quantity_decimals($drow['quantity_purchased']);
				if($show_locations)
				{
					$quantity_purchased .= ' [' . $this->Stock_location->get_location_name($drow['item_location']) . ']';
				}
				$details_data[$row['sale_id']][] = $this->xss_clean(array($drow['name'], $drow['category'], $drow['serialnumber'],  $quantity_purchased, to_currency($drow['subtotal']), to_currency($drow['tax']), to_currency($drow['total']),  $drow['discount_percent'].'%'));
				//$details_data[$row['sale_id']][] = $this->xss_clean(array($drow['name'], $drow['category'], $drow['serialnumber'], $drow['description'], $quantity_purchased, to_currency($drow['subtotal']), to_currency($drow['tax']), to_currency($drow['total']), to_currency($drow['cost']), to_currency($drow['profit']), $drow['discount_percent'].'%'));
			}
			
		}
		}
		if(sizeof($ArrData)>1)
		{
			$print=1;
			$sale_id=$ArrData[2];
		}
		else
		{
			$print=0;
			$sale_id=0;

		}
		$castomer_name=$info->first_name.' '.$info->last_name;
		$data = array(
			'title' => $this->lang->line('reports_detailed_sales_report').' For : <b>'.$castomer_name.'</b>',
			'subtitle' => date($this->config->item('dateformat'), strtotime($start_date)) . '-' . date($this->config->item('dateformat'), strtotime($end_date)),
			'headers' => $headers,
			'editable' => 'sales',
			'summary_data' => $summary_data,
			'details_data' => $details_data,
			'load_print' => $print,
			'sale_id' => $sale_id,
			'totalDue' => to_currency($total_Due),
			'initial_balance' => to_currency($initial_balance),
			'person_info' => $info,
			'overall_summary_data' => $this->xss_clean($model->getSummaryDataForCustomer($inputs))
		);

		//$this->load->view('reports/tabular_details', $data);
		$this->load->view("customers/customer_sell", $data);
		if(sizeof($ArrData)>1)
		{
			//echo '<script type="text/javascript">if(confirm("Do you want to print the receipt?")){'.$this->load->view('customers/printDueBill').'}</script>' ;
	
			//$this->load->view('customers/printDueBill');
		}
	}
	public function payDue($sale_id)
	{
		$data = array();

		$data['employees'] = array();
		foreach($this->Employee->get_all()->result() as $employee)
		{
			foreach(get_object_vars($employee) as $property => $value)
			{
				$employee->$property = $this->xss_clean($value);
			}
			
			$data['employees'][$employee->person_id] = $employee->first_name . ' ' . $employee->last_name;
		}

		$sale_info = $this->xss_clean($this->Sale->get_info($sale_id)->row_array());	
		$data['selected_customer_name'] = $sale_info['customer_name'];
		$data['selected_customer_id'] = $sale_info['customer_id'];
		$data['sale_info'] = $sale_info;

		$data['payments'] = array();
		foreach($this->Sale->get_sale_payments($sale_id)->result() as $payment)
		{
			foreach(get_object_vars($payment) as $property => $value)
			{
				$payment->$property = $this->xss_clean($value);
			}
			
			$data['payments'][] = $payment;
		}
		
		// don't allow gift card to be a payment option in a sale transaction edit because it's a complex change
		$data['payment_options'] = $this->xss_clean($this->Sale->get_payment_options(FALSE));
		
		$this->load->view('customers/payDue', $data);
	}
	public function closeDue($sale_id)
	{
		$sale_id=$this->input->post('sale_id');
		$payment_amount=$this->input->post('payment_amount');
		$payment_type=$this->input->post('payment_type');

		$this->Sale->duePayment($sale_id,$payment_amount,$payment_type);
			$start_date=date("2017-6-1 0:0:0");
		$end_date=date("Y-m-d 23:59:59");
		$sale_type = 'all';
		$location_id = 'all';

		$inputs = array('start_date' => $start_date, 'end_date' => $end_date, 'sale_type' => $sale_type, 'location_id' => $location_id);
		
		$this->load->model('reports/Detailed_sales');
		$model = $this->Detailed_sales;
		
		$model->create($inputs);

		$headers = $this->xss_clean($model->getDataColumnsForDeus());
		$report_data = $model->getData($inputs);

		$summary_data = array();
		$details_data = array();

		$show_locations = $this->xss_clean($this->Stock_location->multiple_locations());
		$total_Due=0;
		foreach($report_data['summary'] as $key => $row)
		{

		
			//$arr=$this->get_numerics($row['payment_type']);
			//$arr=explode(" ", $row['payment_type']);
			 $arr= preg_split( '/(\s|,)/', $row['payment_type'] );
			//$arr2=$this->get_numerics($arr);
			$pay_ammount = 0;
			foreach ($arr as $element) 
			{
				if (is_numeric($element)) 
				{
       				 $pay_ammount += (float)$element;
       			 
  			  	} 
			}
			$due=$row['total']+$row['transport_cost']-$pay_ammount;
			
			if($due>0)
			{
				$total_Due +=$due;
				$summary_data[] = $this->xss_clean(array(
				'id' => $row['sale_id'],
				'sale_date' => $row['sale_date'],
				'quantity' => to_quantity_decimals($row['items_purchased']),
				'employee_name' => $row['employee_name'],
				'customer_name' => $row['customer_name'],
				'subtotal' => to_currency($row['subtotal']),
				'tax' => to_currency($row['tax']),
				'transport_cost' => to_currency($row['transport_cost']),
				'total' => to_currency($row['total']+$row['transport_cost']),
				'cost' => to_currency($row['cost']),
				'profit' => to_currency($row['profit']),
				'payment_type' => $row['payment_type'],
				'due' => to_currency($due),
				//'comment' => $row['comment'],
				'paid' => anchor('dues/payDue/'.$row['sale_id'], '<span class="glyphicon glyphicon-ok"> Received Due</span>',
					array('class' => 'modal-dlg print_hide btn btn-sm btn-warning',  'data-btn-submit' => $this->lang->line('common_submit'), 'title' => $this->lang->line('sales_update'))
				),
				'edit' => anchor('sales/dueReceipt/'.$row['sale_id'], 'POS-'. $row['sale_id'], array('target'=>'_blank', 'class'=>'btn btn-info btn-sm col-xs-12', "style"=>"text-align:left"))
				
				));
			}
		
			

			foreach($report_data['details'][$key] as $drow)
			{
				$quantity_purchased = to_quantity_decimals($drow['quantity_purchased']);
				if($show_locations)
				{
					$quantity_purchased .= ' [' . $this->Stock_location->get_location_name($drow['item_location']) . ']';
				}
				$details_data[$row['sale_id']][] = $this->xss_clean(array($drow['name'], $drow['category'], $drow['serialnumber'],  $quantity_purchased, to_currency($drow['subtotal']), to_currency($drow['tax']), to_currency($drow['total']),  $drow['discount_percent'].'%'));
				//$details_data[$row['sale_id']][] = $this->xss_clean(array($drow['name'], $drow['category'], $drow['serialnumber'], $drow['description'], $quantity_purchased, to_currency($drow['subtotal']), to_currency($drow['tax']), to_currency($drow['total']), to_currency($drow['cost']), to_currency($drow['profit']), $drow['discount_percent'].'%'));
			}
			
		}	
        if(!empty($sale_id))
    {
    $print=1;
    }
    else{
    $print=0;
    }
 		

		$castomer_name=$info->first_name.' '.$info->last_name;
		$data = array(
			'title' => 'Detailed Report Of Due Sales',
			'subtitle' => date($this->config->item('dateformat'), strtotime($start_date)) . '-' . date($this->config->item('dateformat'), strtotime($end_date)),
			'headers' => $headers,
			'editable' => 'sales',
			'summary_data' => $summary_data,
			'details_data' => $details_data,
			'load_print' => $print,
			'sale_id' => $sale_id,
			'totalDue' => to_currency($total_Due),
			'initial_balance' => to_currency($initial_balance),
			'person_info' => $info,
			'overall_summary_data' => $this->xss_clean($model->getSummaryDataForCustomer($inputs))
		);

		//$this->load->view('reports/tabular_details', $data);
		$this->load->view("dues/customer_sell", $data);
        //header('Location: http://www.demo.baanik.com/dues/index/'.$sale_id);
		//redirect('/dues/index/'.$sale_id, 'refresh');
	}

	
	/*
	Returns customer table data rows. This will be called with AJAX.
	*/
	public function search()
	{
		$search = $this->input->get('search');
		$limit  = $this->input->get('limit');
		$offset = $this->input->get('offset');
		$sort   = $this->input->get('sort');
		$order  = $this->input->get('order');

		$customers = $this->Customer->search($search, $limit, $offset, $sort, $order);
		$total_rows = $this->Customer->get_found_rows($search);

		$data_rows = array();
		foreach($customers->result() as $person)
		{
			$data_rows[] = get_person_data_row($person, $this);
		}

		$data_rows = $this->xss_clean($data_rows);

		echo json_encode(array('total' => $total_rows, 'rows' => $data_rows));
	}
	
	/*
	Gives search suggestions based on what is being searched for
	*/
	public function suggest()
	{
		$this->output->set_content_type('application/json');
		$term = $this->input->get('term');
		if ($term === NULL || $term === '') {
			echo json_encode(array());
			return;
		}
		$suggestions = $this->xss_clean($this->Customer->get_search_suggestions($term, TRUE));
		echo json_encode($suggestions);
	}

	public function suggest_search()
	{
		$suggestions = $this->xss_clean($this->Customer->get_search_suggestions($this->input->post('term'), FALSE));

		echo json_encode($suggestions);
	}
	
	/*
	Loads the customer edit form
	*/
	public function view($customer_id = -1)
	{
		$info = $this->Customer->get_info($customer_id);
		foreach(get_object_vars($info) as $property => $value)
		{
			$info->$property = $this->xss_clean($value);
		}
		$data['person_info'] = $info;

		$data['total'] = $this->xss_clean($this->Customer->get_totals($customer_id)->total);

		$this->load->view("customers/form", $data);
	}
	
	/*
	Inserts/updates a customer
	*/
	public function save($customer_id = -1)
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
		$customer_data = array(
			'initial_balance' => $this->input->post('initial_balance'),
			'account_number' => $this->input->post('account_number') == '' ? NULL : $this->input->post('account_number'),
			'company_name' => $this->input->post('company_name') == '' ? NULL : $this->input->post('company_name'),
			'discount_percent' => $this->input->post('discount_percent') == '' ? 0.00 : $this->input->post('discount_percent')
			//,'taxable' => $this->input->post('taxable') != NULL
		);

		if($this->Customer->save_customer($person_data, $customer_data, $customer_id))
		{
			$person_data = $this->xss_clean($person_data);
			$customer_data = $this->xss_clean($customer_data);
			
			//New customer
			if($customer_id == -1)
			{
				echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('customers_successful_adding').' '.
								$person_data['first_name'].' '.$person_data['last_name'], 'id' => $customer_data['person_id']));
			}
			else //Existing customer
			{
				echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('customers_successful_updating').' '.
								$person_data['first_name'].' '.$person_data['last_name'], 'id' => $customer_id));
			}
		}
		else//failure
		{
			$person_data = $this->xss_clean($person_data);

			echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('customers_error_adding_updating').' '.
							$person_data['first_name'].' '.$person_data['last_name'], 'id' => -1));
		}
	}
	
	public function check_account_number()
	{
		$exists = $this->Customer->account_number_exists($this->input->post('account_number'), $this->input->post('person_id'));

		echo !$exists ? 'true' : 'false';
	}
	
	/*
	This deletes customers from the customers table
	*/
	public function delete()
	{
		$customers_to_delete = $this->xss_clean($this->input->post('ids'));

		if($this->Customer->delete_list($customers_to_delete))
		{
			echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('customers_successful_deleted').' '.
							count($customers_to_delete).' '.$this->lang->line('customers_one_or_multiple')));
		}
		else
		{
			echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('customers_cannot_be_deleted')));
		}
	}

	/*
	Customers import from excel spreadsheet
	*/
	public function excel()
	{
		$name = 'import_customers.csv';
		$data = file_get_contents('../' . $name);
		force_download($name, $data);
	}
	
	public function excel_import()
	{
		$this->load->view('customers/form_excel_import', NULL);
	}

	public function do_excel_import()
	{
		if($_FILES['file_path']['error'] != UPLOAD_ERR_OK)
		{
			echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('customers_excel_import_failed')));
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

					if(sizeof($data) >= 15)
					{
						$person_data = array(
							'first_name'	=> $data[0],
							'last_name'		=> $data[1],
							'gender'		=> $data[2],
							'email'			=> $data[3],
							'phone_number'	=> $data[4],
							'address_1'		=> $data[5],
							'address_2'		=> $data[6],
							'city'			=> $data[7],
							'state'			=> $data[8],
							'zip'			=> $data[9],
							'country'		=> $data[10],
							'comments'		=> $data[11]
						);
						
						$customer_data = array(
							'company_name'		=> $data[12],
							'discount_percent'	=> $data[14],
							'taxable'			=> $data[15] == '' ? 0 : 1
						);
						
						$account_number = $data[13];
						$invalidated = FALSE;
						if($account_number != '') 
						{
							$customer_data['account_number'] = $account_number;
							$invalidated = $this->Customer->account_number_exists($account_number);
						}
					}
					else 
					{
						$invalidated = TRUE;
					}

					if($invalidated || !$this->Customer->save_customer($person_data, $customer_data))
					{	
						$failCodes[] = $i;
					}
					
					++$i;
				}
				
				if(count($failCodes) > 0)
				{
					$message = $this->lang->line('customers_excel_import_partially_failed') . ' (' . count($failCodes) . '): ' . implode(', ', $failCodes);
					
					echo json_encode(array('success' => FALSE, 'message' => $message));
				}
				else
				{
					echo json_encode(array('success' => TRUE, 'message' => $this->lang->line('customers_excel_import_success')));
				}
			}
			else 
			{
                echo json_encode(array('success' => FALSE, 'message' => $this->lang->line('customers_excel_import_nodata_wrongformat')));
			}
		}
	}
}
?>