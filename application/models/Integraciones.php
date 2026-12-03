<?php

class Integraciones extends CI_Model
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('classreserva');
		$this->load->model('classlineareserva');
		$this->load->model('classreserva');
	}

	public function createUpdateFile($idReserva)
	{
		$result = $this->classreserva->verUnico((int) ($idReserva));
		$result = count($result) ? $result[0] : null;
		if (!$result) {
			return;
		}

		if (!$result['programa_id']) {
			return;
		}

		$data['booking_id'] =  $result['id_reserva'];
		$data['operator'] = strtoupper($result['iniciales_usuario']);
		$data['company'] =  strtoupper($result['nombre_cliente']);
		$data['contact'] =  strtoupper($result['nombre_contacto']) . ' ' . strtoupper($result['apellido_contacto']);
		$data['type'] =  strtoupper($result['tipo_reserva']);
		$data['pax_number'] =  $result['pax'];
		$data['status_booking'] =  strtoupper($result['nombre_estatus']);
		$data['check_in'] =  $result['fecha_inicio'];
		$data['date'] =  $result['fecha_reserva'];

		$url = $this->config->item('pathCms') . '/programs/' . $result['programa_id'];
		$curl = curl_init();
		curl_setopt_array($curl, [
			CURLOPT_URL => $url,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_SSL_VERIFYPEER => false,
			CURLOPT_SSL_VERIFYHOST => false,
			CURLOPT_HTTPHEADER => [
				'Content-Type: application/json',
				'Authorization: Bearer ' . $this->config->item('tokenCms')
			],
		]);

		$result = curl_exec($curl);

		curl_close($curl);
		$result = json_decode($result);


		if (!$result || !$result->success || !$result->data) {
			return;
		}

		if ($result->data->record == 0) {
			return;
		}


		$data['product_id'] =  $result->data->id;
		$data['name'] =  $result->data->name;
		$data['code'] =  $result->data->code;


		$result = $this->classlineareserva->totalBooking($idReserva);
		$result = count($result) ? $result[0] : null;
		if (!$result) {
			return;
		}

		$data['net_agency'] =  $result['net_agency'] ? $result['net_agency'] : 0;
		$data['commissionable_value'] =  $result['commissionable_value'] ? $result['commissionable_value'] : 0;
		$data['total_commission'] =  $result['total_commission'] ? $result['total_commission'] : 0;
		$data['total_gifcard'] =  $result['total_gifcard'] ? $result['total_gifcard'] : 0;
		$data['profit'] =  $result['profit'] ? $result['profit'] : 0;
		$data['percentage_profit'] =  $result['percentage_profit'] ? $result['percentage_profit'] : 0;

		$data = json_encode($data);
		$url = $this->config->item('pathFile') . "/files";
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			'Content-Type: application/json',
			'Authorization: Bearer 1|W5mb4WbGsas37HPsmQylYPmR5aDKTasMCC9sWOkk52a7c373'
		]);

		$result = curl_exec($ch);

		curl_close($ch);
	}

	public function login($user, $password)
	{
		$user = trim(strtolower($user));
		$data = [
			'email' => $user,
			'password' => $password,
			'application' => 'eurosystem'
		];

		$data = json_encode($data);
		$url = 'https://supabase.eurolatina.travel/api/login';
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			'Content-Type: application/json',
		]);
		$result = curl_exec($ch);
		curl_close($ch);
		$result = json_decode($result);
		return $result;
	}

	public function deleteFile($idBooking)
	{
		$result = $this->classreserva->verUnico((int) ($idBooking));
		$result = count($result) ? $result[0] : null;
		if (!$result) {
			return;
		}

		if (!$result['programa_id']) {
			return;
		}

		$query = $result['programa_id'] . '|' . $idBooking;

		$url = $this->config->item('pathFile') . "/files/" . $query;
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			'Content-Type: application/json',
			'Authorization: Bearer 1|W5mb4WbGsas37HPsmQylYPmR5aDKTasMCC9sWOkk52a7c373'
		]);

		$result = curl_exec($ch);

		curl_close($ch);
	}
}
