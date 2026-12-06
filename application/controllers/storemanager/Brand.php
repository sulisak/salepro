<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Brand extends MY_Controller {


public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('storemanager/store_brand_model');

 if(!isset($_SESSION['owner_id'])){
            header( "location: ".$this->base_url."/storemanager/login" );
        }

    }


	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */
	public function index()
	{
         $this->load->helper('url');
		$data['tab'] = 'brand';
		$data['title'] = 'Store Manager Brand';
		$this->deshboardlayout('storemanager/brand',$data);
	}


  

	function Add()
    {

$data = json_decode(file_get_contents("php://input"),true);
if(!isset($data)){
exit();
}

$success = $this->store_brand_model->Add($data);

}





	function Addbranch()
    {

$data = json_decode(file_get_contents("php://input"),true);
if(!isset($data)){
exit();
}

$success = $this->store_brand_model->Addbranch($data);

}



	function Editebranch()
    {

$data = json_decode(file_get_contents("php://input"),true);
if(!isset($data)){
exit();
}

$success = $this->store_brand_model->Editebranch($data);

}





	function Getbranch()
    {

echo $this->store_brand_model->Getbranch();

}





	function Logoonslip()
    {

$data = json_decode(file_get_contents("php://input"),true);
if(!isset($data)){
exit();
}

$success = $this->store_brand_model->Logoonslip($data);

}






	function Fontc2m()
    {

$data = json_decode(file_get_contents("php://input"),true);
if(!isset($data)){
exit();
}

$success = $this->store_brand_model->Fontc2m($data);

}



	function Fontslip()
    {

$data = json_decode(file_get_contents("php://input"),true);
if(!isset($data)){
exit();
}

$success = $this->store_brand_model->Fontslip($data);

}










	function Addimg()
    {

if(isset($_FILES["owner_logo"]["name"]) && $_FILES["owner_logo"]["name"] != ''){

if(!file_exists("pic/logo/".$_SESSION['store_id'])){
	mkdir("pic/logo/".$_SESSION['store_id'],0777,true);
}

    $upload = move_uploaded_file($_FILES["owner_logo"]["tmp_name"],"pic/logo/".$_SESSION['store_id']."/".time().md5($_FILES["owner_logo"]["name"]).'.jpg');

    $data['owner_logo'] = 'pic/logo/'.$_SESSION['store_id'].'/'.time().md5($_FILES["owner_logo"]["name"]).'.jpg';

}else{
$data['owner_logo'] = '';
}


$data['owner_id'] = $_POST['owner_id'];


$success = $this->store_brand_model->Addimg($data);

}

// add new for owner QR -----------------
// 	function Addqr()
//     {

// if(isset($_FILES["owner_qr"]["name"]) && $_FILES["owner_qr"]["name"] != ''){

// if(!file_exists("pic/owner_qr/".$_SESSION['store_id'])){
// 	mkdir("pic/owner_qr/".$_SESSION['store_id'],0777,true);
// }

//     $upload = move_uploaded_file($_FILES["owner_qr"]["tmp_name"],"pic/owner_qr/".$_SESSION['store_id']."/".time().md5($_FILES["owner_qr"]["name"]).'.jpg');

//     $data['owner_qr'] = 'pic/owner_qr/'.$_SESSION['store_id'].'/'.time().md5($_FILES["owner_qr"]["name"]).'.jpg';

// }else{
// $data['owner_qr'] = '';
// }


// $data['owner_id'] = $_POST['owner_id'];


// $success = $this->store_brand_model->Addimg($data);

// }

function Addqr()
{
    $data = array();
    
    $owner_id = isset($_POST['owner_id']) ? $_POST['owner_id'] : 0;
    $data['owner_id'] = $owner_id;

    if(isset($_FILES["owner_qr"]["name"]) && $_FILES["owner_qr"]["name"] != '') {

        $dir = "pic/owner_qr/".$_SESSION['store_id'];
        if(!file_exists($dir)){
            mkdir($dir, 0777, true);
        }

        $filename = $dir.'/'.time().md5($_FILES["owner_qr"]["name"]).'.jpg';

        if(move_uploaded_file($_FILES["owner_qr"]["tmp_name"], $filename)){
            $data['owner_qr'] = $filename;
        }
    }

    // Call model function to update only the fields present
    $success = $this->store_brand_model->Addimg($data);

    if($success){
        echo json_encode(['status' => 'success', 'path' => isset($data['owner_qr']) ? $data['owner_qr'] : '']);
    } else {
        echo json_encode(['status' => 'error']);
    }
}




// update 06-12-2026 ==================
public function Addqr_with_emvco()
{
    header('Content-Type: application/json; charset=utf-8');

    try {
        $owner_id = isset($_POST['owner_id']) ? (int) $_POST['owner_id'] : 0;
        if ($owner_id <= 0) {
            echo json_encode([
                'status'       => 'error',
                'message'      => 'Invalid owner_id',
                'path'         => '',
                'emvco_string' => '',
                'qr_decoded'   => false
            ]);
            return;
        }

        $data = array('owner_id' => $owner_id);
        $emvco_string = '';
        $qr_decoded = false;

        $image_path = $this->_handle_qr_upload();
        if (!$image_path) {
            echo json_encode([
                'status'       => 'error',
                'message'      => 'Failed to upload QR image',
                'path'         => '',
                'emvco_string' => '',
                'qr_decoded'   => false
            ]);
            return;
        }

        $data['owner_qr'] = $image_path;

        // 1. Try automatic extraction from the uploaded QR image
        $extracted = trim((string) $this->_extract_emvco_string($image_path));
        if ($extracted !== '' && $this->_is_valid_emvco($extracted)) {
            $emvco_string = $extracted;
            $data['owner_emvco_string'] = $emvco_string;
            $qr_decoded = true;
        } else {
            // 2. Fallback to manual/client-supplied EMVCo string if valid
            $manual_emvco = isset($_POST['owner_emvco_string']) ? trim((string) $_POST['owner_emvco_string']) : '';
            if ($manual_emvco !== '' && $this->_is_valid_emvco($manual_emvco)) {
                $emvco_string = $manual_emvco;
                $data['owner_emvco_string'] = $emvco_string;
                $qr_decoded = true;
            }
        }

        $success = $this->store_brand_model->Addimg($data);

        if ($success) {
            echo json_encode([
                'status'       => 'success',
                'path'         => $data['owner_qr'],
                'emvco_string' => $emvco_string,
                'qr_decoded'   => $qr_decoded,
                'message'      => $qr_decoded
                    ? 'ບັນທຶກຮູບ QR ແລະ QR EMVCo ສຳເລັດ'
                    : 'ບັນທຶກຮູບ QR ສຳເລັດ, ແຕ່ QR EMVCo ບໍ່ສາມາດ decoded ຈາກຮູບໄດ້'
            ]);
        } else {
            echo json_encode([
                'status'       => 'error',
                'message'      => 'Failed to save data',
                'path'         => $data['owner_qr'],
                'emvco_string' => '',
                'qr_decoded'   => false
            ]);
        }
    } catch (\Throwable $e) {
        http_response_code(500);
        echo json_encode([
            'status'       => 'error',
            'message'      => $e->getMessage(),
            'path'         => '',
            'emvco_string' => '',
            'qr_decoded'   => false
        ]);
    }
}

private function _handle_qr_upload()
{
    if (!isset($_FILES['owner_qr']) || !is_array($_FILES['owner_qr'])) {
        return false;
    }

    if (empty($_FILES['owner_qr']['name']) || $_FILES['owner_qr']['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $store_id = isset($_SESSION['store_id'])
        ? preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $_SESSION['store_id'])
        : 'default';
    if ($store_id === '') {
        $store_id = 'default';
    }

    $relative_dir = 'pic/owner_qr/' . $store_id;
    $absolute_dir = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative_dir);

    if (!is_dir($absolute_dir) && !@mkdir($absolute_dir, 0777, true) && !is_dir($absolute_dir)) {
        return false;
    }

    $safe_name = time() . md5($_FILES['owner_qr']['name'] . microtime(true)) . '.jpg';
    $relative_path = $relative_dir . '/' . $safe_name;
    $absolute_path = $absolute_dir . DIRECTORY_SEPARATOR . $safe_name;

    if (move_uploaded_file($_FILES['owner_qr']['tmp_name'], $absolute_path)) {
        return $relative_path;
    }

    return false;
}

private function _extract_emvco_string($filename)
{
    $autoload = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';
    if (file_exists($autoload)) {
        require_once $autoload;
    }

    $absolute_path = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . ltrim(str_replace('/', DIRECTORY_SEPARATOR, $filename), '/\\');
    if (!file_exists($absolute_path)) {
        return '';
    }

    $tmp_resized = null;

    try {
        $target_path = $absolute_path;

        // Resize large screenshots to max 800px so decoding stays fast within max_execution_time
        if (function_exists('getimagesize') && function_exists('imagecreatefromstring')) {
            $img_info = @getimagesize($absolute_path);
            if ($img_info !== false && isset($img_info[0], $img_info[1])) {
                $w = (int) $img_info[0];
                $h = (int) $img_info[1];
                $max_dim = 800;

                if ($w > $max_dim || $h > $max_dim) {
                    $raw_content = @file_get_contents($absolute_path);
                    $src = ($raw_content !== false) ? @imagecreatefromstring($raw_content) : false;

                    if ($src !== false) {
                        $scale = min($max_dim / $w, $max_dim / $h);
                        $rw = max(1, (int) round($w * $scale));
                        $rh = max(1, (int) round($h * $scale));

                        $resized = imagecreatetruecolor($rw, $rh);
                        imagecopyresampled($resized, $src, 0, 0, 0, 0, $rw, $rh, $w, $h);

                        $tmp_resized = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'qr_800_' . uniqid() . '.jpg';
                        if (@imagejpeg($resized, $tmp_resized, 85)) {
                            $target_path = $tmp_resized;
                        } else {
                            $tmp_resized = null;
                        }

                        imagedestroy($resized);
                        imagedestroy($src);
                    }
                }
            }
        }

        // Single decode pass per upload
        $decoded = $this->_decode_qr_file($target_path);

        if ($tmp_resized && file_exists($tmp_resized)) {
            @unlink($tmp_resized);
        }

        return $decoded;
    } catch (\Throwable $e) {
        if ($tmp_resized && file_exists($tmp_resized)) {
            @unlink($tmp_resized);
        }
        return '';
    }
}

private function _decode_qr_file($file_path)
{
    if (!is_string($file_path) || $file_path === '' || !file_exists($file_path)) {
        return '';
    }

    try {
        if (class_exists('\Zxing\QrReader')) {
            $qrcode = new \Zxing\QrReader($file_path);
        } elseif (class_exists('QrReader')) {
            $qrcode = new QrReader($file_path);
        } else {
            return '';
        }

        $text = $qrcode->text();
        if (!is_string($text)) {
            return '';
        }

        return trim($text);
    } catch (\Throwable $e) {
        return '';
    }
}

private function _is_valid_emvco($payload)
{
    $payload = trim((string) $payload);
    if (strlen($payload) < 10 || strpos($payload, '000201') !== 0) {
        return false;
    }

    // Verify CRC16-CCITT (0xFFFF, poly 0x1021) when Tag 63 (CRC16, 4 hex chars) is present
    $crc_pos = strrpos($payload, '6304');
    if ($crc_pos !== false && strlen($payload) === $crc_pos + 8) {
        $data_for_crc = substr($payload, 0, $crc_pos + 4);
        $expected_crc = strtoupper(substr($payload, $crc_pos + 4, 4));
        $calculated_crc = strtoupper($this->_crc16_ccitt($data_for_crc));
        return $expected_crc === $calculated_crc;
    }

    return true;
}

private function _crc16_ccitt($str)
{
    $crc = 0xFFFF;
    $len = strlen($str);

    for ($i = 0; $i < $len; $i++) {
        $crc ^= (ord($str[$i]) << 8);
        for ($j = 0; $j < 8; $j++) {
            if (($crc & 0x8000) !== 0) {
                $crc = (($crc << 1) ^ 0x1021) & 0xFFFF;
            } else {
                $crc = ($crc << 1) & 0xFFFF;
            }
        }
    }

    return sprintf('%04X', $crc);
}

// update 06-12-2026 ===================


function Addbgimg()
    {

if(isset($_FILES["owner_bgimg"]["name"]) && $_FILES["owner_bgimg"]["name"] != ''){

if(!file_exists("pic/bg/".$_SESSION['store_id'])){
	mkdir("pic/bg/".$_SESSION['store_id'],0777,true);
}

    $upload = move_uploaded_file($_FILES["owner_bgimg"]["tmp_name"],"pic/bg/".$_SESSION['store_id']."/".time().md5($_FILES["owner_bgimg"]["name"]).'.jpg');

    $data['owner_bgimg'] = 'pic/bg/'.$_SESSION['store_id'].'/'.time().md5($_FILES["owner_bgimg"]["name"]).'.jpg';

}else{
$data['owner_bgimg'] = '';
}


$data['owner_id'] = $_POST['owner_id'];


$success = $this->store_brand_model->Addbgimg($data);

}




	function Edit()
    {

$data = json_decode(file_get_contents("php://input"),true);
if(!isset($data)){
exit();
}

$success = $this->store_brand_model->Edit($data);

}



function Updatefooter_slip()
  {

$data = json_decode(file_get_contents("php://input"),true);
if(!isset($data)){
exit();
}

$success = $this->store_brand_model->Updatefooter_slip($data);

}



function Get()
    {

echo $this->store_brand_model->Get();

}



function Savecolortheme()
    {
$this->store_brand_model->Savecolortheme($_POST['color_theme']);
//echo $_POST['color_theme'];
header( "location: ".$_SERVER["HTTP_REFERER"]);
}






}