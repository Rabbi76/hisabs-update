<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');


require_once("Persons.php");

class Dues extends Persons
{
	public function __construct()
	{
		parent::__construct('dues');
	}
	
	public function index($sale_id="")
	{
		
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

		$info = $this->Employee->get_logged_in_employee_info();
		$initial_balance = 0;
		$castomer_name=$info->first_name.' '.$info->last_name;
		$data = array(
			'title' => 'Detailed Report Of Due Sales',
			'subtitle' => date($this->config->item('dateformat'), strtotime($start_date)) . '-' . date($this->config->item('dateformat'), strtotime($end_date)),
			'headers' => $headers,
			'editable' => 'sales',
			'summary_data' => $summary_data,
			'details_data' => $details_data,
			'summary' => $report_data['summary'],
			'load_print' => $print,
			'sale_id' => $sale_id,
			'totalDue' => to_currency($total_Due),
			'initial_balance' => to_currency($initial_balance),
			'person_info' => $info,
			'overall_summary_data' => $this->xss_clean($model->getSummaryDataForCustomer($inputs))
		);

		//$this->load->view('reports/tabular_details', $data);
		$this->load->view("dues/customer_sell", $data);
	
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
		
		$this->load->view('dues/payDue', $data);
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
 		
		$info = $this->Employee->get_logged_in_employee_info();
		$initial_balance = 0;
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
	
	public function totalDue()
	{
		$start_date=date("2018-6-1 0:0:0");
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
			$arr= preg_split( '/(\s|,)/', $row['payment_type'] );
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
			}
		}
    
    	$start_date=date("2018-6-1 0:0:0");
		$end_date=date("Y-m-d 23:59:59");
		$sale_type = 'all';
		$location_id = 'all';
		
		$inputs = array('start_date' => $start_date, 'end_date' => $end_date, 'sale_type' => $sale_type, 'location_id' => $location_id);

		$this->load->model('reports/Summary_customers');
		$model = $this->Summary_customers;
		$report_data = $model->getData($inputs);
    
		$tabular_data = array();
		foreach($report_data as $row)
		{
	        $customer_id=$row['cus_id'];
         	$cust_totals = $this->Customer->get_totals($customer_id);
         	
         	$this->db->select('transport_cost');	
		$this->db->from('sales');	
		$this->db->where('sales.customer_id', $customer_id);
		$test=$this->db->get();

        $ta_data = $test->result_array();
        $transport_cost=0;
        foreach($ta_data as $row2)
		{
		    $transport_cost +=$row2['transport_cost'];
		}
        
 				$customer_total= $cust_totals->total;
			$tabular_data[] = $this->xss_clean(array(
            	'id' => $row['cus_id'],
				'customer_name' => $row['customer'],
				'quantity' => to_quantity_decimals($row['quantity_purchased']),
				'subtotal' => to_currency($row['subtotal']),
				'tax' => to_currency($row['tax']),
				'transport_cost' => to_currency($transport_cost),
				'total' => to_currency($row['total']+$transport_cost),
				'cost' => to_currency($row['cost']),
				'profit' => to_currency($row['profit']),
            	 'payment' => to_currency($customer_total),
            	 'due' => '<b>'.to_currency($row['total']+$transport_cost-$customer_total).'</b>',
            	 'edit' => anchor('customers/customer_sell/'.$customer_id, 'Details', array('class'=>'btn btn-info btn-sm col-xs-12', "style"=>"text-align:left"))
			));
		}

	

		$data = array(
			'headers' => $this->xss_clean(get_data_columns_for_due_customer()),
			'banks_data' => $tabular_data,
			'totalDue' => to_currency($total_Due),
        	'report_data' => $tabular_data
		);

		$this->load->view("dues/totalDue", $data);
	}


	
}
?>