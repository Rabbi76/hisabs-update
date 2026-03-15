<?php
class Expense 
{
	public function expenses_type()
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
				'exp_name' => $value['exp_name']			
				));
		}
		return $expen_data;
	}
}
?>
