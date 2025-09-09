<?PHP
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers:Content-Type,Authorization,x-Requested-With');
require_once "selectq.php";
require_once "insertq.php";
if(isset($_SERVER['REQUEST_METHOD'])){
    $req_method=$_SERVER['REQUEST_METHOD'];
}
//200 ok
//201 created
//400 bad request
//401 unauth
//404 not found
//500 internal server error
function sendresponse($code,$response){
    http_response_code($code);
    echo json_encode($response);
}
switch($req_method){
    case 'GET':
        if(isset($_GET['id'])){
            //get spec emp
            $res = getemp($_GET['id']);
            sendresponse($res['satuscode'],$res);
        }else{
            //get all emp
            $res = getallemp();
            sendresponse($res['satuscode'],$res);
        }
        break;
    case 'POST':
        $data = json_decode(file_get_contents("php://input"),true);
        if(!empty($data) && json_last_error() == JSON_ERROR_NONE){
           $res = addnewemp($data['fname'],$data['lname'],$data['depid'],$data['jobid'],$data['salary'],$data['hdate']);
           sendresponse($res['satuscode'],$res);
        }else{
            sendresponse(400,["satuscode"=>400,"status"=>"error","message"=>"invalid json data or empty"]);
        }
        break;
    case 'PUT':
        
        break;
    case 'DELETE':
       
        break;
    default:
        echo json_encode("allowed methods: get,post,put,delte");
}
?>